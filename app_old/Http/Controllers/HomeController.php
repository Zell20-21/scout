<?php

namespace App\Http\Controllers;

use App\Models\Kwarran;
use App\Models\Leader;
use Illuminate\Http\Request;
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

        $stats = [
            'total_kwarran' => $totalKwarran,
            'total_gudep' => $totalGudep,
            'total_siaga' => $totalSiaga,
            'total_penggalang' => $totalPenggalang,
            'total_penegak' => $totalPenegak,
            'total_pandega' => $totalPandega,
            'grand_total' => $grandTotal,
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
            $topKwarran = $group->sortByDesc('jumlah_gudep')->first();

            return [
                'key' => $wilayah,
                'code' => strtoupper($wilayah),
                'swatch' => $wilayahPalette[$wilayah] ?? '#6E451F',
                'kwarran_count' => $group->count(),
                'gudep_total' => $gudep,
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
