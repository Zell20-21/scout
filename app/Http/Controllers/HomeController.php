<?php

namespace App\Http\Controllers;

use App\Models\Kwarran;
use App\Models\Leader;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class HomeController extends Controller
{
    /**
     * Tampilkan landing page utama Smart Scout
     */
    public function index()
    {
        // 1. Data Pimpinan Kwarcab
        $leaders = Leader::orderBy('urutan')->get();

        // 2. Data 40 Kwarran
        $kwarrans = Kwarran::orderBy('nama')->get();

        // 3. Agregasi Statistik Real-time
        $stats = [
            'total_kwarran' => Kwarran::count(),
            'total_gudep' => Kwarran::sum('jumlah_gudep'),
            'total_siaga' => Kwarran::sum('siaga'),
            'total_penggalang' => Kwarran::sum('penggalang'),
            'total_penegak' => Kwarran::sum('penegak'),
            'total_pandega' => Kwarran::sum('pandega'),
            'grand_total' => Kwarran::sum('total_anggota'),
            'persen_siaga' => round((Kwarran::sum('siaga') / max(1, Kwarran::sum('total_anggota'))) * 100, 1),
            'persen_penggalang' => round((Kwarran::sum('penggalang') / max(1, Kwarran::sum('total_anggota'))) * 100, 1),
            'persen_penegak' => round((Kwarran::sum('penegak') / max(1, Kwarran::sum('total_anggota'))) * 100, 1),
            'persen_pandega' => round((Kwarran::sum('pandega') / max(1, Kwarran::sum('total_anggota'))) * 100, 1),
        ];

        // 4. Generate CAPTCHA sederhana & aman untuk form login e-Pusda
        if (! session()->has('scout_captcha')) {
            session(['scout_captcha' => strval(rand(1000, 9999))]);
        }
        $captchaCode = session('scout_captcha');

        return view('home', compact('leaders', 'kwarrans', 'stats', 'captchaCode'));
    }

    /**
     * API data Kwarran untuk Peta Interaktif & Filter Tabel
     * Aman dari SQL Injection melalui Eloquent Query Builder & Parameter Binding
     */
    public function getKwarrans(Request $request)
    {
        $query = Kwarran::query();

        // Filter Wilayah
        if ($request->filled('wilayah') && $request->wilayah !== 'all') {
            $query->where('wilayah', $request->wilayah);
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
