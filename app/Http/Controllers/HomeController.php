<?php

namespace App\Http\Controllers;

use App\Models\Kwarran;
use App\Models\Leader;
use Illuminate\Http\Request;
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
        // 1. Data Pimpinan Kwarcab
        $leaders = Leader::orderBy('urutan')->get();

        // 2. Data 40 Kwarran
        $kwarrans = Kwarran::orderBy('nama')->get();

        // 3. Agregasi Statistik Real-time dari koleksi $kwarrans (hindari query berulang)
        $totalKwarran = $kwarrans->count();
        $totalGudep = (int) $kwarrans->sum('jumlah_gudep');
        $totalSiaga = (int) $kwarrans->sum('siaga');
        $totalPenggalang = (int) $kwarrans->sum('penggalang');
        $totalPenegak = (int) $kwarrans->sum('penegak');
        $totalPandega = (int) $kwarrans->sum('pandega');
        $grandTotal = (int) $kwarrans->sum('total_anggota');
        $memberDivisor = max(1, $grandTotal);

        $totalAnggotaDb = Schema::hasTable('app_md_anggota')
            ? (int) DB::table('app_md_anggota')->where('flag_del', 0)->count()
            : $grandTotal;

        $totalGudepAktif = $totalGudep;
        $totalGudepTidakAktif = 0;

        if (Schema::hasTable('app_md_gudep')) {
            $gudepAgg = DB::table('app_md_gudep')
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

        if (Schema::hasTable('app_md_instansi')) {
            $instansiMap = DB::table('app_md_instansi')
                ->where('flag_del', 0)
                ->where('cat_instansi', 'KWARRAN')
                ->get()
                ->keyBy(fn (object $item): string => strtoupper(trim((string) preg_replace('/^KWARRAN\s+/i', '', (string) $item->name_instansi))));

            $gudepStatsMap = Schema::hasTable('app_md_gudep')
                ? DB::table('app_md_gudep')
                    ->where('flag_del', 0)
                    ->groupBy('id_instansi')
                    ->selectRaw("id_instansi, COUNT(*) as total, SUM(CASE WHEN UPPER(st_aktif) = 'AKTIF' THEN 1 ELSE 0 END) as aktif, SUM(CASE WHEN UPPER(st_aktif) != 'AKTIF' THEN 1 ELSE 0 END) as tidak_aktif")
                    ->get()
                    ->keyBy('id_instansi')
                : collect();

            $sdmRows = (Schema::hasTable('app_md_kwartirsdm') && Schema::hasTable('app_md_pandujab'))
                ? DB::table('app_md_kwartirsdm as s')
                    ->join('app_md_pandujab as p', 's.id_pandujab', '=', 'p.id_pandujab')
                    ->where('s.flag_del', 0)
                    ->where(function ($q): void {
                        $q->where('p.name_pandujab', 'like', '%KETUA MABIRAN%')
                            ->orWhere('p.name_pandujab', 'like', '%KETUA KWARRAN%');
                    })
                    ->orderBy('s.order_kwartirsdm')
                    ->get(['s.id_instansi', 's.name_kwartirsdm', 'p.name_pandujab'])
                : collect();

            $mabiranByInstansi = [];
            $ketuaByInstansi = [];
            foreach ($sdmRows as $sdm) {
                $jabUpper = strtoupper((string) $sdm->name_pandujab);
                if (str_contains($jabUpper, 'KETUA MABIRAN') && ! isset($mabiranByInstansi[$sdm->id_instansi])) {
                    $mabiranByInstansi[$sdm->id_instansi] = $sdm->name_kwartirsdm;
                }
                if (str_contains($jabUpper, 'KETUA KWARRAN') && ! isset($ketuaByInstansi[$sdm->id_instansi])) {
                    $ketuaByInstansi[$sdm->id_instansi] = $sdm->name_kwartirsdm;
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
                $kwarran->setAttribute('ketua_kwarran', $ketuaByInstansi[$inst->id_instansi] ?? ($kwarran->ketua ?: '-'));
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
            'grand_total' => $grandTotal,
            'total_anggota_db' => $totalAnggotaDb,
            'persen_siaga' => round(($totalSiaga / $memberDivisor) * 100, 1),
            'persen_penggalang' => round(($totalPenggalang / $memberDivisor) * 100, 1),
            'persen_penegak' => round(($totalPenegak / $memberDivisor) * 100, 1),
            'persen_pandega' => round(($totalPandega / $memberDivisor) * 100, 1),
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
            $topKwarran = $group->sortByDesc('jumlah_gudep')->first();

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
                'top_gudep' => (int) ($topKwarran?->jumlah_gudep ?? 0),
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

            $kwarrans = Kwarran::orderBy('nama')->get();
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
}
