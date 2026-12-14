<?php

namespace App\Http\Controllers;

use App\Models\Kwarran;
use App\Models\Leader;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\StreamedResponse;

class HomeController extends Controller
{
    /**
     * Daftar resmi pembagian wilayah Kwarcab Kabupaten Bogor (Romawi I-IV).
     *
     * @var list<string>
     */
    private const VALID_WILAYAH = [
        'Wilayah I',
        'Wilayah II',
        'Wilayah III',
        'Wilayah IV',
    ];

    /**
     * Tampilkan landing page utama Smart Scout
     */
    public function index()
    {
        $connection = $this->resolveConnection();

        // 1. Data Pimpinan Kwarcab (prioritaskan dari app_md_kwartirsdm id_instansi = 2 agar sinkron dengan CRUD Admin)
        $leaders = collect();
        if (Schema::connection($connection)->hasTable('app_md_kwartirsdm') && Schema::connection($connection)->hasTable('app_md_pandujab')) {
            $hasFoto = Schema::connection($connection)->hasColumn('app_md_kwartirsdm', 'foto');
            $cols = [
                's.id_kwartirsdm as id',
                's.name_kwartirsdm as nama',
                'p.name_pandujab as jabatan',
                's.order_kwartirsdm as urutan',
            ];
            if ($hasFoto) {
                $cols[] = 's.foto';
            }

            $leaders = DB::connection($connection)->table('app_md_kwartirsdm as s')
                ->leftJoin('app_md_pandujab as p', 's.id_pandujab', '=', 'p.id_pandujab')
                ->where('s.flag_del', 0)
                ->where('s.id_instansi', 2)
                ->orderBy('s.order_kwartirsdm')
                ->get($cols)
                ->map(function (object $row): object {
                    $foto = $this->resolveKwartirSdmFotoPath($row) ?? '';

                    return (object) [
                        'id' => $row->id,
                        'nama' => (string) $row->nama,
                        'jabatan' => ucwords(strtolower((string) ($row->jabatan ?? 'Pengurus'))),
                        'tag' => ucwords(strtolower((string) ($row->jabatan ?? 'Pengurus'))),
                        'periode' => '2025 - 2030',
                        'bio' => '',
                        'urutan' => (int) ($row->urutan ?? 1),
                        'foto' => $foto !== '' ? $foto : null,
                    ];
                });
        }

        if ($leaders->isEmpty()) {
            $leaders = Leader::orderBy('urutan')->get();
        }

        // 2. Data 40 Kwarran (fallback ke app_md_instansi bila tabel kwarrans kosong)
        $kwarrans = Schema::hasTable('kwarrans') ? Kwarran::orderBy('nama')->get() : collect();

        if ($kwarrans->isEmpty() && Schema::connection($connection)->hasTable('app_md_instansi')) {
            $kwarrans = $this->buildKwarransFromInstansi($connection);
        }

        // 3. Agregasi Statistik Real-time dari koleksi $kwarrans (hindari query berulang)
        $totalKwarran = $kwarrans->count();
        $totalGudep = (int) $kwarrans->sum('jumlah_gudep');
        $totalSiaga = (int) $kwarrans->sum('siaga');
        $totalPenggalang = (int) $kwarrans->sum('penggalang');
        $totalPenegak = (int) $kwarrans->sum('penegak');
        $totalPandega = (int) $kwarrans->sum('pandega');
        $grandTotal = (int) $kwarrans->sum('total_anggota');
        $totalAnggotaDb = $grandTotal;

        $totalAndalan = 0;
        $totalPembina = 0;
        $totalPelatih = 0;
        $totalMabi = 0;

        if (Schema::connection($connection)->hasTable('app_md_anggota')) {
            $anggotaCounts = DB::connection($connection)->table('app_md_anggota')
                ->where('flag_del', 0)
                ->selectRaw('id_pandulevel, COUNT(*) as total')
                ->groupBy('id_pandulevel')
                ->pluck('total', 'id_pandulevel');

            $totalSiaga = (int) ($anggotaCounts[1] ?? 0);
            $totalPenggalang = (int) ($anggotaCounts[2] ?? 0);
            $totalPenegak = (int) ($anggotaCounts[3] ?? 0);
            $totalPandega = (int) ($anggotaCounts[4] ?? 0);
            $totalAndalan = (int) ($anggotaCounts[5] ?? 0);
            $totalPembina = (int) ($anggotaCounts[6] ?? 0);
            $totalPelatih = (int) ($anggotaCounts[7] ?? 0);
            $totalMabi = (int) ($anggotaCounts[8] ?? 0);
            $totalAnggotaDb = (int) $anggotaCounts->sum();
            $grandTotal = $totalSiaga + $totalPenggalang + $totalPenegak + $totalPandega;
        }

        $memberDivisor = max(1, $grandTotal);
        $dewasaTotal = $totalAndalan + $totalPembina + $totalPelatih + $totalMabi;
        $dewasaDivisor = max(1, $dewasaTotal);

        $totalGudepAktif = $totalGudep;
        $totalGudepTidakAktif = 0;

        if (Schema::connection($connection)->hasTable('app_md_gudep')) {
            $gudepAgg = DB::connection($connection)->table('app_md_gudep')
                ->where('flag_del', 0)
                ->selectRaw("SUM(CASE WHEN UPPER(st_aktif) = 'AKTIF' THEN 1 ELSE 0 END) as aktif, SUM(CASE WHEN UPPER(st_aktif) != 'AKTIF' THEN 1 ELSE 0 END) as tidak_aktif")
                ->first();

            if ($gudepAgg) {
                $totalGudepAktif = (int) ($gudepAgg->aktif ?? 0);
                $totalGudepTidakAktif = (int) ($gudepAgg->tidak_aktif ?? 0);
            }
        }

        $totalGudepForPct = max(1, $totalGudepAktif + $totalGudepTidakAktif);
        $persenGudepAktif = ($totalGudepAktif + $totalGudepTidakAktif) > 0
            ? round(($totalGudepAktif / $totalGudepForPct) * 100, 1)
            : 0.0;
        $persenGudepTidakAktif = ($totalGudepAktif + $totalGudepTidakAktif) > 0
            ? round(100 - $persenGudepAktif, 1)
            : 0.0;

        if (Schema::connection($connection)->hasTable('app_md_instansi')) {
            $instansiMap = DB::connection($connection)->table('app_md_instansi')
                ->where('flag_del', 0)
                ->where('cat_instansi', 'KWARRAN')
                ->get()
                ->keyBy(fn (object $item): string => strtoupper(trim((string) preg_replace('/^KWARRAN\s+/i', '', (string) $item->name_instansi))));

            $gudepStatsMap = Schema::connection($connection)->hasTable('app_md_gudep')
                ? DB::connection($connection)->table('app_md_gudep')
                    ->where('flag_del', 0)
                    ->groupBy('id_instansi')
                    ->selectRaw("id_instansi, COUNT(*) as total, SUM(CASE WHEN UPPER(st_aktif) = 'AKTIF' THEN 1 ELSE 0 END) as aktif, SUM(CASE WHEN UPPER(st_aktif) != 'AKTIF' THEN 1 ELSE 0 END) as tidak_aktif")
                    ->get()
                    ->keyBy('id_instansi')
                : collect();

            $hasSdmFoto = Schema::connection($connection)->hasColumn('app_md_kwartirsdm', 'foto');
            $sdmCols = ['s.id_kwartirsdm', 's.id_instansi', 's.name_kwartirsdm', 'p.name_pandujab'];
            if ($hasSdmFoto) {
                $sdmCols[] = 's.foto';
            }

            $sdmRows = (Schema::connection($connection)->hasTable('app_md_kwartirsdm') && Schema::connection($connection)->hasTable('app_md_pandujab'))
                ? DB::connection($connection)->table('app_md_kwartirsdm as s')
                    ->join('app_md_pandujab as p', 's.id_pandujab', '=', 'p.id_pandujab')
                    ->where('s.flag_del', 0)
                    ->where(function ($q): void {
                        $q->where('p.name_pandujab', 'like', '%KETUA MABIRAN%')
                            ->orWhere('p.name_pandujab', 'like', '%KETUA KWARRAN%');
                    })
                    ->orderBy('s.order_kwartirsdm')
                    ->get($sdmCols)
                : collect();

            $mabiranByInstansi = [];
            $mabiranFotoByInstansi = [];
            $ketuaByInstansi = [];
            $ketuaFotoByInstansi = [];
            foreach ($sdmRows as $sdm) {
                $jabUpper = strtoupper((string) $sdm->name_pandujab);
                if (str_contains($jabUpper, 'KETUA MABIRAN') && ! isset($mabiranByInstansi[$sdm->id_instansi])) {
                    $mabiranByInstansi[$sdm->id_instansi] = $sdm->name_kwartirsdm;
                    $mabiranFotoByInstansi[$sdm->id_instansi] = $this->resolveKwartirSdmFotoPath($sdm);
                }
                if (str_contains($jabUpper, 'KETUA KWARRAN') && ! isset($ketuaByInstansi[$sdm->id_instansi])) {
                    $ketuaByInstansi[$sdm->id_instansi] = $sdm->name_kwartirsdm;
                    $ketuaFotoByInstansi[$sdm->id_instansi] = $this->resolveKwartirSdmFotoPath($sdm);
                }
            }

            foreach ($kwarrans as $kwarran) {
                $key = strtoupper(trim((string) $kwarran->nama));
                $inst = $instansiMap->get($key);
                if (! $inst) {
                    continue;
                }

                $gStat = $gudepStatsMap->get($inst->id_instansi);
                $kwarran->setAttribute('ketua_mabiran', $mabiranByInstansi[$inst->id_instansi] ?? '-');
                $kwarran->setAttribute('ketua_mabiran_foto', $mabiranFotoByInstansi[$inst->id_instansi] ?? null);
                $kwarran->setAttribute('ketua_kwarran', $ketuaByInstansi[$inst->id_instansi] ?? ($kwarran->ketua ?: '-'));
                $kwarran->setAttribute('ketua_kwarran_foto', $ketuaFotoByInstansi[$inst->id_instansi] ?? null);
                $kwarran->setAttribute('gudep_aktif', (int) ($gStat->aktif ?? 0));
                $kwarran->setAttribute('gudep_tidak_aktif', (int) ($gStat->tidak_aktif ?? 0));

                if (! empty($inst->addr_instansi) && $inst->addr_instansi !== '-') {
                    $kwarran->setAttribute('alamat_kantor', $inst->addr_instansi);
                }
                if (! empty($inst->telp_instansi) && $inst->telp_instansi !== '-') {
                    $kwarran->setAttribute('telepon', $inst->telp_instansi);
                }
                if (! empty($inst->status_aktif)) {
                    $kwarran->setAttribute('status', ucfirst(strtolower((string) $inst->status_aktif)));
                }
            }
        }

        $stats = [
            'total_kwarran' => $totalKwarran,
            'total_gudep' => $totalGudep,
            'gudep_aktif' => $totalGudepAktif,
            'gudep_tidak_aktif' => $totalGudepTidakAktif,
            'persen_gudep_aktif' => $persenGudepAktif,
            'persen_gudep_tidak_aktif' => $persenGudepTidakAktif,
            'total_siaga' => $totalSiaga,
            'total_penggalang' => $totalPenggalang,
            'total_penegak' => $totalPenegak,
            'total_pandega' => $totalPandega,
            'total_andalan' => $totalAndalan,
            'total_pembina' => $totalPembina,
            'total_pelatih' => $totalPelatih,
            'total_mabi' => $totalMabi,
            'dewasa_total' => $dewasaTotal,
            'grand_total' => $grandTotal,
            'total_anggota_db' => $totalAnggotaDb,
            'persen_siaga' => round(($totalSiaga / $memberDivisor) * 100, 1),
            'persen_penggalang' => round(($totalPenggalang / $memberDivisor) * 100, 1),
            'persen_penegak' => round(($totalPenegak / $memberDivisor) * 100, 1),
            'persen_pandega' => round(($totalPandega / $memberDivisor) * 100, 1),
            'persen_andalan' => round(($totalAndalan / $dewasaDivisor) * 100, 1),
            'persen_pembina' => round(($totalPembina / $dewasaDivisor) * 100, 1),
            'persen_pelatih' => round(($totalPelatih / $dewasaDivisor) * 100, 1),
            'persen_mabi' => round(($totalMabi / $dewasaDivisor) * 100, 1),
            'max_gudep' => max(1, (int) $kwarrans->max('jumlah_gudep')),
        ];

        // 4. Ringkasan dinamis per Wilayah I-IV untuk Peta Atlas & Satu Data
        $wilayahPalette = [
            'Wilayah I' => '#1E3A8A',
            'Wilayah II' => '#7C2D12',
            'Wilayah III' => '#14532D',
            'Wilayah IV' => '#4C1D95',
        ];
        $gudepDivisor = max(1, $totalGudep);

        $wilayahSummary = collect(self::VALID_WILAYAH)->map(function (string $wilayah) use ($kwarrans, $wilayahPalette, $gudepDivisor): array {
            $group = $kwarrans->where('wilayah', $wilayah);
            $gudep = (int) $group->sum('jumlah_gudep');
            $gudepAktif = (int) $group->sum('gudep_aktif');
            $gudepTidakAktif = (int) $group->sum('gudep_tidak_aktif');

            if ($gudepAktif === 0 && $gudepTidakAktif === 0 && $gudep > 0) {
                $gudepAktif = $gudep;
            }

            $regionDivisor = max(1, $gudepAktif + $gudepTidakAktif);
            $aktifPct = ($gudepAktif + $gudepTidakAktif) > 0 ? round(($gudepAktif / $regionDivisor) * 100, 1) : 0.0;
            $tidakAktifPct = ($gudepAktif + $gudepTidakAktif) > 0 ? round(100 - $aktifPct, 1) : 0.0;
            $topKwarran = $group->sortByDesc(fn ($item): array => [
                (int) ($item->gudep_aktif ?? 0),
                (int) ($item->jumlah_gudep ?? 0),
            ])->first();

            return [
                'key' => $wilayah,
                'code' => strtoupper($wilayah),
                'swatch' => $wilayahPalette[$wilayah] ?? '#6E451F',
                'kwarran_count' => $group->count(),
                'gudep_total' => $gudep,
                'gudep_aktif' => $gudepAktif,
                'gudep_tidak_aktif' => $gudepTidakAktif,
                'gudep_aktif_pct' => $aktifPct,
                'gudep_tidak_aktif_pct' => $tidakAktifPct,
                'gudep_share' => round(($gudep / $gudepDivisor) * 100, 1),
                'top_kwarran' => $topKwarran?->nama ?? '-',
                'top_gudep' => (int) ($topKwarran?->gudep_aktif ?? 0),
            ];
        })->values()->all();

        // 5. Generate CAPTCHA sederhana & aman untuk sesi portal e-Pusda
        if (! session()->has('scout_captcha')) {
            session(['scout_captcha' => strval(rand(1000, 9999))]);
        }
        $captchaCode = (string) session('scout_captcha');

        return view('home', compact('leaders', 'kwarrans', 'stats', 'wilayahSummary', 'captchaCode'));
    }

    /**
     * Bangun koleksi Kwarran dari tabel legacy app_md_instansi + app_md_gudep + app_md_anggota
     * saat tabel kwarrans masih kosong.
     *
     * @return Collection<int, Kwarran>
     */
    private function buildKwarransFromInstansi(?string $connection = null): Collection
    {
        $conn = $connection ?? $this->resolveConnection();
        $instansiRows = DB::connection($conn)->table('app_md_instansi as i')
            ->leftJoin('app_md_panduwil as w', 'i.id_panduwil', '=', 'w.id_panduwil')
            ->where('i.flag_del', 0)
            ->where('i.cat_instansi', 'KWARRAN')
            ->orderBy('i.name_instansi')
            ->get([
                'i.id_instansi',
                'i.name_instansi',
                'i.code_instansi',
                'i.addr_instansi',
                'i.telp_instansi',
                'i.status_aktif',
                'i.gps_lat',
                'i.gps_long',
                'w.name_panduwil as wilayah',
            ]);

        $gudepAgg = Schema::connection($conn)->hasTable('app_md_gudep')
            ? DB::connection($conn)->table('app_md_gudep')
                ->where('flag_del', 0)
                ->groupBy('id_instansi')
                ->selectRaw("id_instansi, COUNT(*) as total, SUM(CASE WHEN UPPER(st_aktif) = 'AKTIF' THEN 1 ELSE 0 END) as aktif, SUM(CASE WHEN UPPER(st_aktif) != 'AKTIF' THEN 1 ELSE 0 END) as tidak_aktif")
                ->get()
                ->keyBy('id_instansi')
            : collect();

        $anggotaAgg = Schema::connection($conn)->hasTable('app_md_anggota')
            ? DB::connection($conn)->table('app_md_anggota')
                ->where('flag_del', 0)
                ->groupBy('id_instansi')
                ->selectRaw('id_instansi, COUNT(*) as total, SUM(CASE WHEN id_pandulevel = 1 THEN 1 ELSE 0 END) as siaga, SUM(CASE WHEN id_pandulevel = 2 THEN 1 ELSE 0 END) as penggalang, SUM(CASE WHEN id_pandulevel = 3 THEN 1 ELSE 0 END) as penegak, SUM(CASE WHEN id_pandulevel = 4 THEN 1 ELSE 0 END) as pandega')
                ->get()
                ->keyBy('id_instansi')
            : collect();

        return $instansiRows->map(static function (object $row) use ($gudepAgg, $anggotaAgg): Kwarran {
            $g = $gudepAgg->get($row->id_instansi);
            $a = $anggotaAgg->get($row->id_instansi);
            $cleanName = trim((string) preg_replace('/^KWARRAN\s+/i', '', (string) $row->name_instansi));

            $model = new Kwarran;
            $model->forceFill([
                'id' => (int) $row->id_instansi,
                'nama' => $cleanName !== '' ? $cleanName : (string) $row->name_instansi,
                'kode_kwarran' => $row->code_instansi ?: (string) $row->id_instansi,
                'wilayah' => $row->wilayah ?: 'Wilayah I',
                'ketua' => '-',
                'jumlah_gudep' => (int) ($g->total ?? 0),
                'gudep_aktif' => (int) ($g->aktif ?? 0),
                'gudep_tidak_aktif' => (int) ($g->tidak_aktif ?? 0),
                'siaga' => (int) ($a->siaga ?? 0),
                'penggalang' => (int) ($a->penggalang ?? 0),
                'penegak' => (int) ($a->penegak ?? 0),
                'pandega' => (int) ($a->pandega ?? 0),
                'total_anggota' => (int) ($a->total ?? 0),
                'latitude' => is_numeric($row->gps_lat) ? (float) $row->gps_lat : -6.48,
                'longitude' => is_numeric($row->gps_long) ? (float) $row->gps_long : 106.84,
                'alamat_kantor' => $row->addr_instansi ?: '-',
                'telepon' => $row->telp_instansi ?: '-',
                'status' => ucfirst(strtolower((string) ($row->status_aktif ?: 'AKTIF'))),
            ]);

            return $model;
        });
    }

    /**
     * API data Kwarran untuk Peta Interaktif & Filter Tabel
     * Aman dari SQL Injection melalui Eloquent Query Builder & Parameter Binding
     */
    public function getKwarrans(Request $request)
    {
        $query = Kwarran::query();

        // Filter Wilayah (4 Wilayah Romawi I-IV)
        if ($request->filled('wilayah') && $request->wilayah !== 'all') {
            $wilayah = trim((string) $request->wilayah);
            if (! in_array($wilayah, self::VALID_WILAYAH, true)) {
                return response()->json([
                    'status' => 'success',
                    'count' => 0,
                    'data' => [],
                ]);
            }

            $query->where('wilayah', $wilayah);
        }

        // Pencarian aman dengan prepared statement parameter binding
        if ($request->filled('search')) {
            $searchTerm = '%'.trim($request->search).'%';
            $query->where(function ($q) use ($searchTerm) {
                $q->where('nama', 'LIKE', $searchTerm)
                    ->orWhere('ketua', 'LIKE', $searchTerm)
                    ->orWhere('kode_kwarran', 'LIKE', $searchTerm)
                    ->orWhere('wilayah', 'LIKE', $searchTerm);
            });
        }

        $results = $query->orderBy('nama')->get();

        return response()->json([
            'status' => 'success',
            'count' => $results->count(),
            'data' => $results,
        ]);
    }

    /**
     * Refresh CAPTCHA code via AJAX
     */
    public function refreshCaptcha()
    {
        $newCode = strval(rand(1000, 9999));
        session(['scout_captcha' => $newCode]);

        return response()->json([
            'status' => 'success',
            'code' => $newCode,
        ]);
    }

    /**
     * Unduh Rekap Data 40 Kwarran dalam format CSV
     */
    public function exportCsv(): StreamedResponse
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="rekap_40_kwarran_bogor_'.date('Ymd_His').'.csv"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () {
            $file = fopen('php://output', 'w');
            // Menulis BOM untuk UTF-8 compatibility di Excel
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // Header kolom
            fputcsv($file, [
                'No',
                'Kode Kwarran',
                'Nama Kwarran',
                'Wilayah',
                'Ketua Kwarran',
                'Jumlah Gudep',
                'Siaga',
                'Penggalang',
                'Penegak',
                'Pandega',
                'Total Anggota',
                'No. Telepon',
                'Alamat Kantor',
                'Latitude',
                'Longitude',
            ]);

            $kwarrans = Schema::hasTable('kwarrans') ? Kwarran::orderBy('nama')->get() : collect();
            if ($kwarrans->isEmpty() && Schema::connection($this->resolveConnection())->hasTable('app_md_instansi')) {
                $kwarrans = $this->buildKwarransFromInstansi();
            }
            $index = 1;

            foreach ($kwarrans as $item) {
                fputcsv($file, [
                    $index++,
                    $item->kode_kwarran,
                    $item->nama,
                    $item->wilayah,
                    $item->ketua,
                    $item->jumlah_gudep,
                    $item->siaga,
                    $item->penggalang,
                    $item->penegak,
                    $item->pandega,
                    $item->total_anggota,
                    $item->telepon,
                    $item->alamat_kantor,
                    $item->latitude,
                    $item->longitude,
                ]);
            }

            // Baris Total
            fputcsv($file, [
                '',
                '',
                'TOTAL KABUPATEN BOGOR',
                '',
                '',
                Kwarran::sum('jumlah_gudep'),
                Kwarran::sum('siaga'),
                Kwarran::sum('penggalang'),
                Kwarran::sum('penegak'),
                Kwarran::sum('pandega'),
                Kwarran::sum('total_anggota'),
                '',
                '',
                '',
                '',
            ]);

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function resolveKwartirSdmFotoPath(object $sdm): ?string
    {
        $foto = trim((string) ($sdm->foto ?? ''));
        if ($foto !== '' && $foto !== '-') {
            if (str_starts_with($foto, 'http') || str_starts_with($foto, 'images/') || str_starts_with($foto, 'storage/') || str_starts_with($foto, 'index.php/media/')) {
                return $foto;
            }

            $rel = ltrim($foto, '/');
            if (is_file(public_path($rel))) {
                return $rel;
            }

            $storageTarget = storage_path('app/public/'.$rel);
            $uplSource = base_path($rel);
            if (! is_file($storageTarget) && is_file($uplSource)) {
                $targetDir = dirname($storageTarget);
                if (! is_dir($targetDir)) {
                    @mkdir($targetDir, 0755, true);
                }
                @copy($uplSource, $storageTarget);
            }

            return 'storage/'.$rel;
        }

        $sdmId = (int) ($sdm->id_kwartirsdm ?? ($sdm->id ?? 0));
        if ($sdmId <= 0) {
            return null;
        }

        foreach ([public_path('upl/kwartirsdm_foto'), storage_path('app/public/upl/kwartirsdm_foto'), base_path('upl/kwartirsdm_foto')] as $dir) {
            if (! is_dir($dir)) {
                continue;
            }
            $matches = glob($dir.DIRECTORY_SEPARATOR.'kwartirsdm_'.$sdmId.'.*');
            if (is_array($matches) && count($matches) > 0) {
                $file = $matches[0];
                $filename = basename($file);

                if ($dir === public_path('upl/kwartirsdm_foto')) {
                    return 'upl/kwartirsdm_foto/'.$filename;
                }

                $storageTarget = storage_path('app/public/upl/kwartirsdm_foto/'.$filename);
                if (! is_file($storageTarget) && is_file($file)) {
                    $targetDir = dirname($storageTarget);
                    if (! is_dir($targetDir)) {
                        @mkdir($targetDir, 0755, true);
                    }
                    @copy($file, $storageTarget);
                }

                return 'storage/upl/kwartirsdm_foto/'.$filename;
            }
        }

        return null;
    }

    private function resolveConnection(): string
    {
        foreach ([config('database.default'), 'legacy'] as $conn) {
            if (is_string($conn) && $conn !== '') {
                try {
                    if (Schema::connection($conn)->hasTable('app_md_instansi')) {
                        return $conn;
                    }
                } catch (\Throwable) {
                    continue;
                }
            }
        }

        return (string) config('database.default');
    }
}
