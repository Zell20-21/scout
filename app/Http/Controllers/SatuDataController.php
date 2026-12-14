<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class SatuDataController extends Controller
{
    /**
     * Tampilkan halaman Portal Satu Data (Profil Kwarcab, 40 Kwarran, dan Profil Gudep).
     */
    public function index(User $user): View
    {
        $scopedInstansiId = $this->resolveScopedInstansiId($user);
        $initialInstansiId = $scopedInstansiId ?? 2;

        return $this->renderDashboardView($user, $initialInstansiId);
    }

    /**
     * Tampilkan halaman Profil Kwartir (Kwarcab/Kwarran) gaya Satu Data untuk id instansi tertentu.
     */
    public function showInstansi(int $instansiId): View
    {
        $this->authorizeSatuData();
        /** @var User $user */
        $user = Auth::user();

        $scopedInstansiId = $this->resolveScopedInstansiId($user);
        if ($scopedInstansiId !== null && $instansiId !== $scopedInstansiId) {
            abort(403, 'Akses Satu Data dibatasi hanya untuk kwartir akun Anda.');
        }

        return $this->renderDashboardView($user, $scopedInstansiId ?? $instansiId);
    }

    private function renderDashboardView(User $user, int $initialInstansiId): View
    {
        $connection = $this->resolveConnection();
        $scopedInstansiId = $this->resolveScopedInstansiId($user);
        if ($scopedInstansiId !== null) {
            $initialInstansiId = $scopedInstansiId;
        }

        $sidebarInstansi = Schema::connection($connection)->hasTable('app_md_instansi')
            ? DB::connection($connection)
                ->table('app_md_instansi')
                ->where('flag_del', 0)
                ->when(
                    $scopedInstansiId !== null,
                    fn ($q) => $q->where('id_instansi', $scopedInstansiId),
                    fn ($q) => $q->whereIn('cat_instansi', ['KWARCAB', 'KWARRAN'])
                        ->where('id_instansi', '!=', 1)
                        ->where('id_instansi', '!=', 3)
                )
                ->orderByRaw("CASE WHEN cat_instansi = 'KWARCAB' THEN 0 ELSE 1 END, name_instansi ASC")
                ->get(['id_instansi', 'name_instansi', 'cat_instansi'])
            : collect();

        $initialProfile = $this->buildInstansiProfile($connection, $initialInstansiId);

        return view('satudata.dashboard', [
            'user' => $user,
            'sidebarInstansi' => $sidebarInstansi,
            'initialInstansiId' => $initialInstansiId,
            'initialProfile' => $initialProfile,
            'isScopedKwarran' => $scopedInstansiId !== null,
        ]);
    }

    /**
     * API JSON: Ambil profil lengkap Kwarcab (id=2) atau Kwarran (id>3).
     */
    public function getInstansiProfile(int $id): JsonResponse
    {
        $this->authorizeSatuData();
        /** @var User $user */
        $user = Auth::user();
        $scopedInstansiId = $this->resolveScopedInstansiId($user);
        if ($scopedInstansiId !== null && $id !== $scopedInstansiId) {
            return response()->json(['status' => 'error', 'message' => 'Akses Satu Data dibatasi hanya untuk kwartir akun Anda.'], 403);
        }

        $connection = $this->resolveConnection();

        return response()->json([
            'status' => 'success',
            'data' => $this->buildInstansiProfile($connection, $id),
        ]);
    }

    /**
     * API JSON: Ambil profil lengkap 1 Gudep (Identitas, Lokasi, Pengurus, Anggota).
     */
    public function getGudepProfile(int $id): JsonResponse
    {
        $this->authorizeSatuData();
        $connection = $this->resolveConnection();

        $gudep = DB::connection($connection)
            ->table('app_md_gudep as g')
            ->leftJoin('app_md_instansi as i', 'g.id_instansi', '=', 'i.id_instansi')
            ->leftJoin('app_md_gudepjenjang as j', 'g.id_gudepjenjang', '=', 'j.id_gudepjenjang')
            ->where('g.flag_del', 0)
            ->where('g.id_gudep', $id)
            ->select([
                'g.*',
                'i.name_instansi as kwartir',
                'j.name_gudepjenjang as jenjang',
            ])
            ->first();

        if (! $gudep) {
            return response()->json(['status' => 'error', 'message' => 'Data Gudep tidak ditemukan.'], 404);
        }

        /** @var User $user */
        $user = Auth::user();
        $scopedInstansiId = $this->resolveScopedInstansiId($user);
        if ($scopedInstansiId !== null && (int) $gudep->id_instansi !== $scopedInstansiId) {
            return response()->json(['status' => 'error', 'message' => 'Akses Gudep dibatasi hanya untuk kwartir akun Anda.'], 403);
        }

        $pengurusGudepCols = ['s.id_gudepsdm', 's.name_gudepsdm as nama', 's.no_nia as nia', 'p.name_pandujab as jabatan'];
        if (Schema::connection($connection)->hasColumn('app_md_gudepsdm', 'foto')) {
            $pengurusGudepCols[] = 's.foto';
        }
        $pengurus = Schema::connection($connection)->hasTable('app_md_gudepsdm')
            ? DB::connection($connection)
                ->table('app_md_gudepsdm as s')
                ->leftJoin('app_md_pandujab as p', 's.id_pandujab', '=', 'p.id_pandujab')
                ->where('s.flag_del', 0)
                ->where('s.id_gudep', $id)
                ->orderBy('s.order_gudepsdm')
                ->get($pengurusGudepCols)
            : collect();

        $anggota = Schema::connection($connection)->hasTable('app_md_anggota')
            ? DB::connection($connection)
                ->table('app_md_anggota as a')
                ->leftJoin('app_md_pandulevel as l', 'a.id_pandulevel', '=', 'l.id_pandulevel')
                ->where('a.flag_del', 0)
                ->where('a.id_gudep', $id)
                ->orderBy('a.name_anggota')
                ->get([
                    'a.id_anggota',
                    'a.no_nia',
                    'a.name_anggota',
                    'a.jenis_kel',
                    'a.jenis_anggota',
                    'a.id_pandulevel',
                    'l.name_pandulevel as jenjang',
                ])
            : collect();

        $mudaLevels = [
            ['label' => 'Siaga', 'count' => $anggota->where('id_pandulevel', 1)->count()],
            ['label' => 'Penggalang', 'count' => $anggota->where('id_pandulevel', 2)->count()],
            ['label' => 'Penegak', 'count' => $anggota->where('id_pandulevel', 3)->count()],
            ['label' => 'Pandega', 'count' => $anggota->where('id_pandulevel', 4)->count()],
        ];
        $dewasaLevels = [
            ['label' => 'Andalan', 'count' => $anggota->where('id_pandulevel', 5)->count()],
            ['label' => 'Pembina', 'count' => $anggota->where('id_pandulevel', 6)->count()],
            ['label' => 'Pelatih', 'count' => $anggota->where('id_pandulevel', 7)->count()],
            ['label' => 'Mabi', 'count' => $anggota->where('id_pandulevel', 8)->count()],
        ];

        return response()->json([
            'status' => 'success',
            'data' => [
                'gudep' => $gudep,
                'pengurus' => $pengurus,
                'anggota' => $anggota,
                'muda_levels' => $mudaLevels,
                'dewasa_levels' => $dewasaLevels,
                'muda_total' => array_sum(array_column($mudaLevels, 'count')),
                'dewasa_total' => array_sum(array_column($dewasaLevels, 'count')),
            ],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function buildInstansiProfile(string $connection, int $instansiId): array
    {
        $instansi = DB::connection($connection)
            ->table('app_md_instansi as i')
            ->leftJoin('app_md_kec as k', 'i.id_kec', '=', 'k.id_kec')
            ->leftJoin('app_md_panduwil as w', 'i.id_panduwil', '=', 'w.id_panduwil')
            ->where('i.flag_del', 0)
            ->where('i.id_instansi', $instansiId)
            ->select(['i.*', 'k.name_kec as kecamatan', 'w.name_panduwil as wilayah'])
            ->first();

        $isKwarcab = ! $instansi || strtoupper((string) $instansi->cat_instansi) === 'KWARCAB';

        // 1. Pimpinan / Pengurus
        $pengurusKwartirCols = ['s.id_kwartirsdm', 's.name_kwartirsdm as nama', 's.no_nia as nia', 'p.name_pandujab as jabatan', 's.order_kwartirsdm as urutan'];
        if (Schema::connection($connection)->hasColumn('app_md_kwartirsdm', 'foto')) {
            $pengurusKwartirCols[] = 's.foto';
        }
        $pengurus = Schema::connection($connection)->hasTable('app_md_kwartirsdm')
            ? DB::connection($connection)
                ->table('app_md_kwartirsdm as s')
                ->leftJoin('app_md_pandujab as p', 's.id_pandujab', '=', 'p.id_pandujab')
                ->where('s.flag_del', 0)
                ->where('s.id_instansi', $instansiId)
                ->orderBy('s.order_kwartirsdm')
                ->get($pengurusKwartirCols)
                ->map(function (object $sdm): object {
                    $sdm->foto = $this->resolveMediaPath($sdm->foto ?? null, 'upl/kwartirsdm_foto', 'kwartirsdm_'.(int) $sdm->id_kwartirsdm);

                    return $sdm;
                })
            : collect();

        if ($instansi && property_exists($instansi, 'foto')) {
            $instansi->foto = $this->resolveMediaPath($instansi->foto ?? null);
        }

        // 2. Rekap Gudep + Kelompok Gudep Aktif per Jenjang (SQL aggregate agar ringan)
        $gudepAgg = DB::connection($connection)
            ->table('app_md_gudep')
            ->where('flag_del', 0)
            ->when(! $isKwarcab, fn ($q) => $q->where('id_instansi', $instansiId))
            ->selectRaw('id_gudepjenjang, UPPER(COALESCE(st_aktif, \'\')) as status_key, COUNT(*) as total')
            ->groupBy('id_gudepjenjang', 'status_key')
            ->get();

        $totalGudep = (int) $gudepAgg->sum('total');
        $gudepAktif = (int) $gudepAgg->where('status_key', 'AKTIF')->sum('total');
        $gudepTidakAktif = max(0, $totalGudep - $gudepAktif);
        $pct = fn (int $part, int $whole): float => $whole > 0 ? round(($part / $whole) * 100, 2) : 0.0;

        $jenjangGroups = [
            ['label' => 'SD / Sederajat', 'ids' => [1]],
            ['label' => 'SMP / Sederajat', 'ids' => [2]],
            ['label' => 'SMA / Sederajat', 'ids' => [3]],
            ['label' => 'PT / Lainnya', 'ids' => [4, 5]],
        ];

        $kelompokGudep = [];
        foreach ($jenjangGroups as $jg) {
            $subset = $gudepAgg->whereIn('id_gudepjenjang', $jg['ids']);
            $tot = (int) $subset->sum('total');
            $akt = (int) $subset->where('status_key', 'AKTIF')->sum('total');
            $kelompokGudep[] = [
                'label' => $jg['label'],
                'total' => $tot,
                'aktif' => $akt,
                'pct' => $pct($akt, $tot),
            ];
        }

        $hasAnggotaTable = Schema::connection($connection)->hasTable('app_md_anggota');
        $gudeps = ! $isKwarcab
            ? DB::connection($connection)
                ->table('app_md_gudep as g')
                ->leftJoin('app_md_gudepjenjang as j', 'g.id_gudepjenjang', '=', 'j.id_gudepjenjang')
                ->when($hasAnggotaTable, function ($q) use ($connection): void {
                    $anggotaCountSub = DB::connection($connection)
                        ->table('app_md_anggota')
                        ->where('flag_del', 0)
                        ->where('id_gudep', '>', 0)
                        ->groupBy('id_gudep')
                        ->selectRaw('id_gudep, COUNT(id_anggota) as jumlah_anggota');

                    $q->leftJoinSub($anggotaCountSub, 'ac', 'g.id_gudep', '=', 'ac.id_gudep');
                })
                ->where('g.flag_del', 0)
                ->where('g.id_instansi', $instansiId)
                ->select([
                    'g.id_gudep',
                    'g.name_gudep',
                    'g.no_gudep_pa',
                    'g.no_gudep_pi',
                    'g.st_pangkalan',
                    'g.id_gudepjenjang',
                    'j.name_gudepjenjang as jenjang',
                    'g.thn_berdiri',
                    'g.st_aktif',
                    'g.gps_lat',
                    'g.gps_long',
                    'g.str_desa',
                    'g.str_kec',
                    DB::raw($hasAnggotaTable ? 'COALESCE(ac.jumlah_anggota, 0) as jumlah_anggota' : '0 as jumlah_anggota'),
                ])
                ->orderByDesc('jumlah_anggota')
                ->orderByRaw("CASE WHEN UPPER(COALESCE(g.st_aktif, '')) = 'AKTIF' THEN 0 ELSE 1 END ASC")
                ->orderBy('g.name_gudep')
                ->get()
            : collect();

        // 3. Rekap Anggota Muda & Dewasa (SQL aggregate agar tidak memuat ribuan baris ke PHP)
        $anggotaAgg = Schema::connection($connection)->hasTable('app_md_anggota')
            ? DB::connection($connection)
                ->table('app_md_anggota as a')
                ->leftJoin('app_md_gudep as g', 'a.id_gudep', '=', 'g.id_gudep')
                ->where('a.flag_del', 0)
                ->when(! $isKwarcab, function ($q) use ($instansiId): void {
                    $q->where(function ($sub) use ($instansiId): void {
                        $sub->where('a.id_instansi', $instansiId)
                            ->orWhere('g.id_instansi', $instansiId);
                    });
                })
                ->selectRaw('UPPER(COALESCE(a.jenis_anggota, \'\')) as jenis_key, a.id_pandulevel, UPPER(COALESCE(a.jenis_kel, \'\')) as jk_key, UPPER(COALESCE(a.status_aktif, \'\')) as status_key, COUNT(*) as total')
                ->groupBy('jenis_key', 'a.id_pandulevel', 'jk_key', 'status_key')
                ->get()
            : collect();

        $totalAnggota = (int) $anggotaAgg->sum('total');
        $anggotaAktif = (int) $anggotaAgg->where('status_key', 'AKTIF')->sum('total');
        $anggotaTidakAktif = max(0, $totalAnggota - $anggotaAktif);

        $buildBreakdown = function (Collection $col, array $levels) use ($pct): array {
            $tot = (int) $col->sum('total');
            $rows = [];
            foreach ($levels as $lv) {
                $sub = $col->where('id_pandulevel', $lv['id']);
                $putra = (int) $sub->filter(fn (object $a): bool => str_starts_with((string) $a->jk_key, 'L'))->sum('total');
                $putri = (int) $sub->filter(fn (object $a): bool => str_starts_with((string) $a->jk_key, 'P'))->sum('total');
                $rows[] = [
                    'label' => $lv['label'],
                    'putra' => $putra,
                    'putra_pct' => $pct($putra, $tot),
                    'putri' => $putri,
                    'putri_pct' => $pct($putri, $tot),
                ];
            }

            return [
                'total' => $tot,
                'putra_total' => (int) $col->filter(fn (object $a): bool => str_starts_with((string) $a->jk_key, 'L'))->sum('total'),
                'putri_total' => (int) $col->filter(fn (object $a): bool => str_starts_with((string) $a->jk_key, 'P'))->sum('total'),
                'rows' => $rows,
            ];
        };

        $mudaCol = $anggotaAgg->where('jenis_key', 'MUDA');
        $dewasaCol = $anggotaAgg->where('jenis_key', 'DEWASA');

        $mudaBreakdown = $buildBreakdown($mudaCol, [
            ['id' => 1, 'label' => 'Siaga'],
            ['id' => 2, 'label' => 'Penggalang'],
            ['id' => 3, 'label' => 'Penegak'],
            ['id' => 4, 'label' => 'Pandega'],
        ]);
        $dewasaBreakdown = $buildBreakdown($dewasaCol, [
            ['id' => 5, 'label' => 'Andalan'],
            ['id' => 6, 'label' => 'Pembina'],
            ['id' => 7, 'label' => 'Pelatih'],
            ['id' => 8, 'label' => 'Mabi'],
        ]);

        // 4. Data Kwarran (jika Profil Kwarcab) atau Data Gudep (jika Profil Kwarran)
        $kwarranList = collect();
        if ($isKwarcab) {
            $gudepAktifByInstansi = DB::connection($connection)
                ->table('app_md_gudep')
                ->where('flag_del', 0)
                ->whereRaw("UPPER(COALESCE(st_aktif, '')) = 'AKTIF'")
                ->selectRaw('id_instansi, COUNT(*) as total')
                ->groupBy('id_instansi')
                ->pluck('total', 'id_instansi');

            $anggotaByInstansi = $hasAnggotaTable
                ? DB::connection($connection)
                    ->table('app_md_anggota as a')
                    ->leftJoin('app_md_gudep as g', 'a.id_gudep', '=', 'g.id_gudep')
                    ->where('a.flag_del', 0)
                    ->selectRaw('COALESCE(NULLIF(a.id_instansi, 0), g.id_instansi, 0) as instansi_key, COUNT(*) as total')
                    ->groupBy('instansi_key')
                    ->pluck('total', 'instansi_key')
                : collect();

            $kwarranList = DB::connection($connection)
                ->table('app_md_instansi as i')
                ->leftJoin('app_md_panduwil as w', 'i.id_panduwil', '=', 'w.id_panduwil')
                ->leftJoin('app_md_kec as k', 'i.id_kec', '=', 'k.id_kec')
                ->where('i.flag_del', 0)
                ->where('i.cat_instansi', 'KWARRAN')
                ->orderBy('i.id_panduwil')
                ->orderBy('i.name_instansi')
                ->get([
                    'i.id_instansi',
                    'i.name_instansi',
                    'i.id_panduwil',
                    'w.name_panduwil as wilayah',
                    'i.addr_instansi',
                    'k.name_kec as kecamatan',
                    'i.telp_instansi',
                    'i.status_aktif',
                    'i.gps_lat',
                    'i.gps_long',
                ])
                ->map(function (object $item) use ($anggotaByInstansi, $gudepAktifByInstansi): object {
                    $item->jumlah_anggota = (int) ($anggotaByInstansi[$item->id_instansi] ?? 0);
                    $item->jumlah_gudep_aktif = (int) ($gudepAktifByInstansi[$item->id_instansi] ?? 0);

                    return $item;
                });
        }

        return [
            'is_kwarcab' => $isKwarcab,
            'instansi' => $instansi,
            'pengurus' => $pengurus,
            'gudep_stats' => [
                'total' => $totalGudep,
                'aktif' => $gudepAktif,
                'aktif_pct' => $pct($gudepAktif, $totalGudep),
                'tidak_aktif' => $gudepTidakAktif,
                'tidak_aktif_pct' => $pct($gudepTidakAktif, $totalGudep),
                'kelompok' => $kelompokGudep,
            ],
            'anggota_stats' => [
                'total' => $totalAnggota,
                'aktif' => $anggotaAktif,
                'tidak_aktif' => $anggotaTidakAktif,
                'muda' => $mudaBreakdown,
                'dewasa' => $dewasaBreakdown,
            ],
            'kwarran_list' => $kwarranList,
            'gudep_list' => $isKwarcab ? collect() : $gudeps,
        ];
    }

    private function resolveScopedInstansiId(User $user): ?int
    {
        if ($user->role !== 'satudata') {
            return null;
        }

        if ($user->username && str_starts_with($user->username, 'satudata.')) {
            $parsedId = (int) str_replace('satudata.', '', $user->username);
            if ($parsedId > 2 && $parsedId !== 3) {
                return $parsedId;
            }
            if ($parsedId === 2) {
                return null;
            }
        }

        $instansiName = trim((string) ($user->instansi ?? ''));
        if ($instansiName !== '' && ! str_contains(strtoupper($instansiName), 'KWARCAB')) {
            $connection = $this->resolveConnection();
            if (Schema::connection($connection)->hasTable('app_md_instansi')) {
                $row = DB::connection($connection)
                    ->table('app_md_instansi')
                    ->where('flag_del', 0)
                    ->where('cat_instansi', 'KWARRAN')
                    ->where('name_instansi', $instansiName)
                    ->first(['id_instansi']);
                if ($row) {
                    return (int) $row->id_instansi;
                }
            }
        }

        return null;
    }

    private function resolveMediaPath(?string $raw, ?string $fallbackDir = null, ?string $fallbackPrefix = null): ?string
    {
        $foto = trim((string) ($raw ?? ''));
        if ($foto !== '' && $foto !== '-') {
            if (str_starts_with($foto, 'http') || str_starts_with($foto, 'images/') || str_starts_with($foto, 'storage/')) {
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

        if ($fallbackDir && $fallbackPrefix) {
            foreach ([public_path($fallbackDir), storage_path('app/public/'.$fallbackDir), base_path($fallbackDir)] as $dir) {
                if (! is_dir($dir)) {
                    continue;
                }
                $matches = glob($dir.DIRECTORY_SEPARATOR.$fallbackPrefix.'.*');
                if (is_array($matches) && count($matches) > 0) {
                    $file = $matches[0];
                    $filename = basename($file);
                    if ($dir === public_path($fallbackDir)) {
                        return $fallbackDir.'/'.$filename;
                    }

                    $storageTarget = storage_path('app/public/'.$fallbackDir.'/'.$filename);
                    if (! is_file($storageTarget) && is_file($file)) {
                        $targetDir = dirname($storageTarget);
                        if (! is_dir($targetDir)) {
                            @mkdir($targetDir, 0755, true);
                        }
                        @copy($file, $storageTarget);
                    }

                    return 'storage/'.$fallbackDir.'/'.$filename;
                }
            }
        }

        return null;
    }

    private function authorizeSatuData(): void
    {
        if (! Auth::check() || ! in_array(Auth::user()->role, ['satudata', 'kwarcab'], true)) {
            abort(403, 'Akses khusus Portal Satu Data.');
        }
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
