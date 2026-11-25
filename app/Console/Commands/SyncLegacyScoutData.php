<?php

namespace App\Console\Commands;

use App\Models\Kwarran;
use App\Models\Leader;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class SyncLegacyScoutData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'scout:sync-legacy
        {--dry-run : Preview sync plan and validations without writing to database}
        {--force : Execute atomic upsert into the scout database}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync real Kwarran (40) and Kwarcab Leader (6) data from read-only legacy database smartscout_dbpramuka into Laravel scout schema (Option A).';

    private const EXPECTED_KWARRAN_COUNT = 40;

    private const EXPECTED_LEADER_COUNT = 6;

    private const EXPECTED_TOTAL_GUDEP = 4440;

    private const MAX_INVALID_GPS_ALLOWED = 5;

    private const KETUA_KWARRAN_JABATAN_ID = '18';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $shouldWrite = (bool) $this->option('force') && ! (bool) $this->option('dry-run');

        $this->info($shouldWrite
            ? '[MODE] FORCE — Atomic write enabled into default Laravel DB'
            : '[MODE] DRY-RUN — Read-only verification, no database writes will occur');

        try {
            $plan = $this->buildSyncPlan();
        } catch (RuntimeException $e) {
            $this->error('[STOP CONDITION] '.$e->getMessage());

            return self::FAILURE;
        }

        $this->renderPlanSummary($plan);

        if (! $shouldWrite) {
            $this->info('[DRY-RUN COMPLETE] Zero errors. Re-run with --force to apply changes.');

            return self::SUCCESS;
        }

        try {
            $result = $this->applySyncPlan($plan);
        } catch (\Throwable $e) {
            $this->error('[ROLLBACK] Transaction failed: '.$e->getMessage());

            return self::FAILURE;
        }

        $this->info(sprintf(
            '[SYNC OK] kwarrans=%d (stale_removed=%d), leaders=%d (stale_removed=%d), total_gudep=%d',
            $result['kwarrans_total'],
            $result['kwarrans_removed'],
            $result['leaders_total'],
            $result['leaders_removed'],
            $result['total_gudep'],
        ));

        return self::SUCCESS;
    }

    /**
     * Extract, validate, and map legacy records without mutating any database.
     *
     * @return array{
     *     kwarrans: list<array<string, mixed>>,
     *     leaders: list<array<string, mixed>>,
     *     diagnostics: array{
     *         gudep_mismatches: list<string>,
     *         invalid_gps_codes: list<string>,
     *         missing_ketua_codes: list<string>,
     *         wilayah_counts: array<string, int>,
     *         total_gudep: int
     *     }
     * }
     */
    private function buildSyncPlan(): array
    {
        $legacy = DB::connection('legacy');

        $pandukecs = $legacy->table('app_md_pandukec as pk')
            ->join('app_md_panduwil as pw', 'pk.id_panduwil', '=', 'pw.id_panduwil')
            ->where('pk.flag_del', 0)
            ->select('pk.*', 'pw.name_panduwil')
            ->orderBy('pk.code_pandukec')
            ->get();

        if ($pandukecs->count() !== self::EXPECTED_KWARRAN_COUNT) {
            throw new RuntimeException(sprintf(
                'Expected %d rows in app_md_pandukec, found %d.',
                self::EXPECTED_KWARRAN_COUNT,
                $pandukecs->count(),
            ));
        }

        $instansis = $legacy->table('app_md_instansi')
            ->where('cat_instansi', 'KWARRAN')
            ->where('flag_del', 0)
            ->get();

        $instansiByStrict = [];
        $instansiByCompact = [];
        foreach ($instansis as $instansi) {
            $instansiByStrict[$this->normalizeRegionNameStrict((string) $instansi->name_instansi)] = $instansi;
            $instansiByCompact[$this->normalizeRegionNameCompact((string) $instansi->name_instansi)] = $instansi;
        }

        $actualGudepByInstansi = $legacy->table('app_md_gudep')
            ->where('flag_del', 0)
            ->select('id_instansi', DB::raw('COUNT(*) as total'))
            ->groupBy('id_instansi')
            ->pluck('total', 'id_instansi')
            ->all();

        $activeKetuaByInstansi = $legacy->table('app_md_kwartirsdm')
            ->where('id_pandujab', self::KETUA_KWARRAN_JABATAN_ID)
            ->where('flag_del', 0)
            ->orderBy('order_kwartirsdm')
            ->get()
            ->groupBy('id_instansi');

        $unmatchedCodes = [];
        $gudepMismatches = [];
        $invalidGpsCodes = [];
        $missingKetuaCodes = [];
        $wilayahCounts = [];
        $seenCodes = [];
        $seenNames = [];
        $kwarranPayload = [];
        $totalGudep = 0;

        foreach ($pandukecs as $pk) {
            $code = trim((string) $pk->code_pandukec);
            $strictKey = $this->normalizeRegionNameStrict((string) $pk->name_pandukec);
            $compactKey = $this->normalizeRegionNameCompact((string) $pk->name_pandukec);

            $instansi = $instansiByStrict[$strictKey] ?? $instansiByCompact[$compactKey] ?? null;
            if ($instansi === null) {
                $unmatchedCodes[] = $code;

                continue;
            }

            $formattedName = $this->formatTitleCase((string) $pk->name_pandukec);
            $normalizedNameKey = Str::upper($formattedName);

            if (isset($seenCodes[$code])) {
                throw new RuntimeException("Duplicate kode_kwarran detected: {$code}.");
            }
            if (isset($seenNames[$normalizedNameKey])) {
                throw new RuntimeException("Duplicate kwarran nama detected for code: {$code}.");
            }
            $seenCodes[$code] = true;
            $seenNames[$normalizedNameKey] = true;

            $actualGudep = (int) ($actualGudepByInstansi[$instansi->id_instansi] ?? 0);
            $pandukecGudep = (int) $pk->jum_gudep;
            if ($actualGudep !== $pandukecGudep) {
                $gudepMismatches[] = sprintf(
                    '%s (%s): pandukec=%d vs actual_gudep=%d',
                    $code,
                    (string) $instansi->code_instansi,
                    $pandukecGudep,
                    $actualGudep,
                );
            }
            $totalGudep += $actualGudep;

            [$latitude, $longitude, $gpsValid] = $this->parseCoordinates(
                (string) $instansi->gps_lat,
                (string) $instansi->gps_long,
            );
            if (! $gpsValid) {
                $invalidGpsCodes[] = sprintf('%s (%s)', $code, (string) $instansi->code_instansi);
            }

            $ketuaRows = $activeKetuaByInstansi->get($instansi->id_instansi);
            $ketuaName = null;
            if ($ketuaRows !== null && $ketuaRows->isNotEmpty()) {
                $ketuaName = $this->nullableText((string) $ketuaRows->first()->name_kwartirsdm);
            }
            if ($ketuaName === null) {
                $missingKetuaCodes[] = sprintf('%s (%s)', $code, (string) $instansi->code_instansi);
            }

            $wilayah = trim((string) $pk->name_panduwil);
            $wilayahCounts[$wilayah] = ($wilayahCounts[$wilayah] ?? 0) + 1;

            $kwarranPayload[] = [
                'kode_kwarran' => $code,
                'code_instansi' => (string) $instansi->code_instansi,
                'nama' => $formattedName,
                'wilayah' => $wilayah,
                'ketua' => $ketuaName,
                'alamat_kantor' => $this->nullableText((string) $instansi->addr_instansi),
                'telepon' => $this->nullableText((string) $instansi->telp_instansi),
                'jumlah_gudep' => $actualGudep,
                // GAP-1: Real member breakdown per golongan is unavailable in legacy DB.
                'siaga' => 0,
                'penggalang' => 0,
                'penegak' => 0,
                'pandega' => 0,
                'total_anggota' => 0,
                'latitude' => $latitude,
                'longitude' => $longitude,
                'status' => $this->formatStatus((string) $instansi->status_aktif),
            ];
        }

        if ($unmatchedCodes !== []) {
            throw new RuntimeException(sprintf(
                'Join app_md_pandukec <-> app_md_instansi unmatched (%d): %s',
                count($unmatchedCodes),
                implode(', ', $unmatchedCodes),
            ));
        }

        if (count($kwarranPayload) !== self::EXPECTED_KWARRAN_COUNT) {
            throw new RuntimeException(sprintf(
                'Mapped kwarrans count is %d, expected %d.',
                count($kwarranPayload),
                self::EXPECTED_KWARRAN_COUNT,
            ));
        }

        if ($totalGudep !== self::EXPECTED_TOTAL_GUDEP) {
            throw new RuntimeException(sprintf(
                'Total jumlah_gudep is %d, expected %d.',
                $totalGudep,
                self::EXPECTED_TOTAL_GUDEP,
            ));
        }

        if (count($invalidGpsCodes) > self::MAX_INVALID_GPS_ALLOWED) {
            throw new RuntimeException(sprintf(
                'Invalid GPS count (%d) exceeds threshold (%d): %s',
                count($invalidGpsCodes),
                self::MAX_INVALID_GPS_ALLOWED,
                implode(', ', $invalidGpsCodes),
            ));
        }

        $legacyLeaders = $legacy->table('app_md_kwartirsdm as s')
            ->join('app_md_pandujab as j', 's.id_pandujab', '=', 'j.id_pandujab')
            ->join('app_md_instansi as i', 's.id_instansi', '=', 'i.id_instansi')
            ->whereIn('s.id_instansi', [1, 2, 3])
            ->where('s.flag_del', 0)
            ->orderBy('s.order_kwartirsdm')
            ->select(
                's.id_kwartirsdm',
                's.name_kwartirsdm',
                's.order_kwartirsdm',
                's.comt_kwartirsdm',
                'j.id_pandujab',
                'j.name_pandujab',
                'i.code_instansi',
                'i.masabakti_start',
                'i.masabakti_end',
            )
            ->get();

        if ($legacyLeaders->count() !== self::EXPECTED_LEADER_COUNT) {
            throw new RuntimeException(sprintf(
                'Expected %d active Kwarcab leaders, found %d.',
                self::EXPECTED_LEADER_COUNT,
                $legacyLeaders->count(),
            ));
        }

        $leaderPayload = [];
        foreach ($legacyLeaders as $row) {
            $jabatan = $this->formatJabatan((string) $row->name_pandujab);
            $periode = sprintf('%d - %d', (int) $row->masabakti_start, (int) $row->masabakti_end);

            $leaderPayload[] = [
                'legacy_id' => (int) $row->id_kwartirsdm,
                'code_instansi' => (string) $row->code_instansi,
                'id_pandujab' => (int) $row->id_pandujab,
                'nama' => trim((string) $row->name_kwartirsdm),
                'jabatan' => $jabatan,
                'tag' => $this->deriveLeaderTag($jabatan),
                'periode' => $periode,
                'foto' => null,
                'bio' => $this->nullableText((string) ($row->comt_kwartirsdm ?? '')),
                'urutan' => (int) $row->order_kwartirsdm,
            ];
        }

        return [
            'kwarrans' => $kwarranPayload,
            'leaders' => $leaderPayload,
            'diagnostics' => [
                'gudep_mismatches' => $gudepMismatches,
                'invalid_gps_codes' => $invalidGpsCodes,
                'missing_ketua_codes' => $missingKetuaCodes,
                'wilayah_counts' => $wilayahCounts,
                'total_gudep' => $totalGudep,
            ],
        ];
    }

    /**
     * Render non-PII plan details (codes, IDs, counts, and statuses only).
     *
     * @param  array<string, mixed>  $plan
     */
    private function renderPlanSummary(array $plan): void
    {
        $diag = $plan['diagnostics'];

        $this->line(sprintf(
            'Kwarrans mapped: %d/40 | Total Gudep: %d | Leaders mapped: %d/6',
            count($plan['kwarrans']),
            $diag['total_gudep'],
            count($plan['leaders']),
        ));

        ksort($diag['wilayah_counts']);
        $wilayahParts = [];
        foreach ($diag['wilayah_counts'] as $wil => $cnt) {
            $wilayahParts[] = "{$wil}={$cnt}";
        }
        $this->line('Wilayah distribution: '.implode(', ', $wilayahParts));
        $this->line('Gudep mismatches (pandukec vs actual): '.count($diag['gudep_mismatches']));
        foreach ($diag['gudep_mismatches'] as $m) {
            $this->warn('  [GUDEP DIFF] '.$m);
        }

        $this->line('Invalid GPS (-> NULL): '.count($diag['invalid_gps_codes']));
        foreach ($diag['invalid_gps_codes'] as $g) {
            $this->warn('  [GPS NULL] '.$g);
        }

        $this->line('Missing active ketua (-> NULL): '.count($diag['missing_ketua_codes']));
        foreach ($diag['missing_ketua_codes'] as $k) {
            $this->warn('  [KETUA NULL] '.$k);
        }

        $this->line('Kwarran codes planned:');
        foreach ($plan['kwarrans'] as $item) {
            $gpsStatus = ($item['latitude'] !== null && $item['longitude'] !== null) ? 'GPS_OK' : 'GPS_NULL';
            $ketuaStatus = $item['ketua'] !== null ? 'KETUA_OK' : 'KETUA_NULL';
            $this->line(sprintf(
                '  %s | %-24s | %-11s | gudep=%3d | %s | %s',
                $item['kode_kwarran'],
                $item['code_instansi'],
                $item['wilayah'],
                $item['jumlah_gudep'],
                $gpsStatus,
                $ketuaStatus,
            ));
        }

        $this->line('Leaders planned (IDs & roles only, no PII):');
        foreach ($plan['leaders'] as $leader) {
            $this->line(sprintf(
                '  legacy_id=%-3d | order=%d | %s | jab_id=%-2d | tag=%-20s | periode=%s | foto=NULL | bio=%s',
                $leader['legacy_id'],
                $leader['urutan'],
                $leader['code_instansi'],
                $leader['id_pandujab'],
                $leader['tag'],
                $leader['periode'],
                $leader['bio'] === null ? 'NULL' : 'SET',
            ));
        }
    }

    /**
     * Persist mapped rows atomically into the default Laravel database.
     *
     * @param  array<string, mixed>  $plan
     * @return array{kwarrans_total: int, kwarrans_removed: int, leaders_total: int, leaders_removed: int, total_gudep: int}
     */
    private function applySyncPlan(array $plan): array
    {
        return DB::transaction(function () use ($plan): array {
            $syncedCodes = [];
            foreach ($plan['kwarrans'] as $item) {
                $attributes = [
                    'kode_kwarran' => $item['kode_kwarran'],
                    'nama' => $item['nama'],
                    'wilayah' => $item['wilayah'],
                    'ketua' => $item['ketua'],
                    'alamat_kantor' => $item['alamat_kantor'],
                    'telepon' => $item['telepon'],
                    'jumlah_gudep' => $item['jumlah_gudep'],
                    'siaga' => $item['siaga'],
                    'penggalang' => $item['penggalang'],
                    'penegak' => $item['penegak'],
                    'pandega' => $item['pandega'],
                    'total_anggota' => $item['total_anggota'],
                    'latitude' => $item['latitude'],
                    'longitude' => $item['longitude'],
                    'status' => $item['status'],
                ];

                Kwarran::updateOrCreate(
                    ['kode_kwarran' => $item['kode_kwarran']],
                    $attributes,
                );
                $syncedCodes[] = $item['kode_kwarran'];
            }

            $kwarransRemoved = Kwarran::whereNotIn('kode_kwarran', $syncedCodes)->delete();

            $syncedLeaderIds = [];
            foreach ($plan['leaders'] as $item) {
                $attributes = [
                    'nama' => $item['nama'],
                    'jabatan' => $item['jabatan'],
                    'tag' => $item['tag'],
                    'periode' => $item['periode'],
                    'foto' => $item['foto'],
                    'bio' => $item['bio'],
                    'urutan' => $item['urutan'],
                ];

                $leader = Leader::updateOrCreate(
                    ['nama' => $item['nama'], 'jabatan' => $item['jabatan']],
                    $attributes,
                );
                $syncedLeaderIds[] = $leader->id;
            }

            $leadersRemoved = Leader::whereNotIn('id', $syncedLeaderIds)->delete();

            $kwarransTotal = Kwarran::count();
            $leadersTotal = Leader::count();
            $totalGudep = (int) Kwarran::sum('jumlah_gudep');

            if ($kwarransTotal !== self::EXPECTED_KWARRAN_COUNT) {
                throw new RuntimeException("Post-sync kwarrans count mismatch: {$kwarransTotal}.");
            }
            if ($leadersTotal !== self::EXPECTED_LEADER_COUNT) {
                throw new RuntimeException("Post-sync leaders count mismatch: {$leadersTotal}.");
            }
            if ($totalGudep !== self::EXPECTED_TOTAL_GUDEP) {
                throw new RuntimeException("Post-sync SUM(jumlah_gudep) mismatch: {$totalGudep}.");
            }

            return [
                'kwarrans_total' => $kwarransTotal,
                'kwarrans_removed' => $kwarransRemoved,
                'leaders_total' => $leadersTotal,
                'leaders_removed' => $leadersRemoved,
                'total_gudep' => $totalGudep,
            ];
        });
    }

    private function normalizeRegionNameStrict(string $value): string
    {
        $stripped = preg_replace('/^KWARR?AN\s+/i', '', trim(Str::upper($value)));

        return trim((string) preg_replace('/\s+/', ' ', (string) $stripped));
    }

    private function normalizeRegionNameCompact(string $value): string
    {
        return (string) preg_replace('/[^A-Z0-9]/', '', $this->normalizeRegionNameStrict($value));
    }

    private function formatTitleCase(string $value): string
    {
        return Str::title(Str::lower(trim((string) preg_replace('/\s+/', ' ', $value))));
    }

    private function formatJabatan(string $value): string
    {
        $titled = $this->formatTitleCase($value);

        return (string) preg_replace('/\bLpk\b/', 'LPK', $titled);
    }

    private function deriveLeaderTag(string $jabatan): string
    {
        return match ($jabatan) {
            'Ketua Harian Kwarcab' => 'Ketua Harian',
            default => $jabatan,
        };
    }

    private function formatStatus(string $value): string
    {
        $normalized = Str::upper(trim($value));

        return match ($normalized) {
            'AKTIF' => 'Aktif',
            'TIDAK AKTIF' => 'Tidak Aktif',
            default => $this->formatTitleCase($value),
        };
    }

    private function nullableText(string $value): ?string
    {
        $trimmed = trim($value);

        if ($trimmed === '' || $trimmed === '-' || $trimmed === '0') {
            return null;
        }

        return $trimmed;
    }

    /**
     * Validate a GPS coordinate pair strictly; reject partial or malformed coordinates as NULL.
     *
     * @return array{0: ?float, 1: ?float, 2: bool}
     */
    private function parseCoordinates(string $rawLat, string $rawLng): array
    {
        $latStr = trim($rawLat);
        $lngStr = trim($rawLng);

        $latOk = preg_match('/^-?\d+(?:\.\d+)?$/', $latStr) === 1;
        $lngOk = preg_match('/^-?\d+(?:\.\d+)?$/', $lngStr) === 1;

        if (! $latOk || ! $lngOk) {
            return [null, null, false];
        }

        $lat = (float) $latStr;
        $lng = (float) $lngStr;

        if ($lat < -90.0 || $lat > 90.0 || $lng < -180.0 || $lng > 180.0) {
            return [null, null, false];
        }

        if ($lat === 0.0 && $lng === 0.0) {
            return [null, null, false];
        }

        return [round($lat, 7), round($lng, 7), true];
    }
}
