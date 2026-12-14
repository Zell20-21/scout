<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AnggotaExcelService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AdminController extends Controller
{
    /**
     * Tampilkan halaman Admin Kwarcab (7 tab interaktif sesuai database db_scout).
     */
    public function index(User $user): View
    {
        $connection = $this->resolveConnection();
        $summary = $this->buildOverviewSummary($connection);

        $panduWilayah = Schema::connection($connection)->hasTable('app_md_panduwil')
            ? DB::connection($connection)->table('app_md_panduwil')->orderBy('id_panduwil')->get(['id_panduwil', 'name_panduwil'])
            : collect();

        $kwarranOptions = Schema::connection($connection)->hasTable('app_md_instansi')
            ? DB::connection($connection)
                ->table('app_md_instansi')
                ->where('flag_del', 0)
                ->orderByRaw("CASE WHEN cat_instansi = 'KWARCAB' THEN 0 ELSE 1 END, name_instansi ASC")
                ->get(['id_instansi', 'name_instansi', 'cat_instansi', 'id_panduwil', 'gps_lat', 'gps_long'])
            : collect();

        $jenjangOptions = Schema::connection($connection)->hasTable('app_md_gudepjenjang')
            ? DB::connection($connection)->table('app_md_gudepjenjang')->where('flag_del', 0)->orderBy('id_gudepjenjang')->get(['id_gudepjenjang', 'name_gudepjenjang'])
            : collect();

        $jabatanOptions = Schema::connection($connection)->hasTable('app_md_pandujab')
            ? DB::connection($connection)->table('app_md_pandujab')->where('flag_del', 0)->orderBy('id_pandujab')->get(['id_pandujab', 'name_pandujab'])
            : collect();

        $levelOptions = Schema::connection($connection)->hasTable('app_md_pandulevel')
            ? DB::connection($connection)->table('app_md_pandulevel')->where('flag_del', 0)->orderBy('id_pandulevel')->get(['id_pandulevel', 'name_pandulevel', 'comt_pandulevel'])
            : collect();

        $gudepOptions = Schema::connection($connection)->hasTable('app_md_gudep')
            ? DB::connection($connection)
                ->table('app_md_gudep')
                ->where('flag_del', 0)
                ->orderBy('name_gudep')
                ->get(['id_gudep', 'id_instansi', 'name_gudep'])
            : collect();

        $kecamatanOptions = (Schema::connection($connection)->hasTable('app_md_kec') && Schema::connection($connection)->hasTable('app_md_instansi'))
            ? DB::connection($connection)
                ->table('app_md_kec')
                ->where('flag_del', 0)
                ->whereIn('id_kec', function ($q): void {
                    $q->select('id_kec')
                        ->from('app_md_instansi')
                        ->where('flag_del', 0)
                        ->where('id_kec', '>', 0);
                })
                ->orderBy('name_kec')
                ->get(['id_kec', 'name_kec'])
            : collect();

        $skuOptions = Schema::connection($connection)->hasTable('app_md_pandusku')
            ? DB::connection($connection)->table('app_md_pandusku')->where('flag_del', 0)->orderBy('id_pandusku')->get(['id_pandusku', 'name_pandusku'])
            : collect();

        return view('admin.dashboard', [
            'user' => $user,
            'summary' => $summary,
            'panduWilayah' => $panduWilayah,
            'kwarranOptions' => $kwarranOptions,
            'jenjangOptions' => $jenjangOptions,
            'jabatanOptions' => $jabatanOptions,
            'levelOptions' => $levelOptions,
            'gudepOptions' => $gudepOptions,
            'kecamatanOptions' => $kecamatanOptions,
            'skuOptions' => $skuOptions,
        ]);
    }

    /**
     * Endpoint JSON daftar Desa/Kelurahan berdasarkan Kecamatan.
     */
    public function getKels(Request $request): JsonResponse
    {
        $this->authorizeKwarcab();
        $connection = $this->resolveConnection();
        $idKec = $request->integer('id_kec');

        $kels = (Schema::connection($connection)->hasTable('app_md_kel') && Schema::connection($connection)->hasTable('app_md_instansi'))
            ? DB::connection($connection)
                ->table('app_md_kel')
                ->where('flag_del', 0)
                ->when(
                    $idKec > 0,
                    fn ($q) => $q->where('id_kec', $idKec),
                    fn ($q) => $q->whereIn('id_kec', function ($sub): void {
                        $sub->select('id_kec')
                            ->from('app_md_instansi')
                            ->where('flag_del', 0)
                            ->where('id_kec', '>', 0);
                    })
                )
                ->orderBy('name_kel')
                ->get(['id_kel', 'name_kel'])
            : collect();

        return response()->json([
            'status' => 'success',
            'data' => $kels,
        ]);
    }

    /**
     * Endpoint JSON untuk ringkasan tab INFORMASI (bisa difilter per wilayah).
     */
    public function getOverview(Request $request): JsonResponse
    {
        $this->authorizeKwarcab();
        $wilayahId = $request->integer('wilayah_id');

        return response()->json([
            'status' => 'success',
            'data' => $this->buildOverviewSummary($this->resolveConnection(), $wilayahId > 0 ? $wilayahId : null),
        ]);
    }

    /**
     * Endpoint JSON untuk DATABASE KWARTIR.
     */
    public function getKwartirs(Request $request): JsonResponse
    {
        $this->authorizeKwarcab();
        $connection = $this->resolveConnection();

        $query = DB::connection($connection)
            ->table('app_md_instansi as i')
            ->leftJoin('app_md_panduwil as w', 'i.id_panduwil', '=', 'w.id_panduwil')
            ->leftJoin('app_md_kec as k', 'i.id_kec', '=', 'k.id_kec')
            ->where('i.flag_del', 0);

        if ($request->filled('wilayah_id') && $request->integer('wilayah_id') > 0) {
            $query->where('i.id_panduwil', $request->integer('wilayah_id'));
        }

        if ($request->filled('search')) {
            $term = '%'.trim((string) $request->search).'%';
            $query->where(function ($q) use ($term): void {
                $q->where('i.name_instansi', 'like', $term)
                    ->orWhere('i.addr_instansi', 'like', $term)
                    ->orWhere('i.telp_instansi', 'like', $term)
                    ->orWhere('k.name_kec', 'like', $term);
            });
        }

        $columns = Schema::connection($connection)->getColumnListing('app_md_instansi');
        $selects = [
            'i.id_instansi',
            'i.name_instansi',
            'i.cat_instansi',
            'i.id_panduwil',
            'w.name_panduwil as wilayah',
            'i.addr_instansi',
            'k.name_kec as kecamatan',
            'i.telp_instansi',
            'i.mail_instansi',
            'i.status_aktif',
            'i.gps_lat',
            'i.gps_long',
        ];
        foreach (['media_fb', 'media_ig', 'media_yt', 'media_x', 'media_tiktok', 'foto'] as $col) {
            if (in_array($col, $columns, true)) {
                $selects[] = "i.{$col}";
            }
        }

        $rows = $query
            ->orderByRaw("CASE WHEN i.cat_instansi = 'KWARCAB' THEN 0 ELSE 1 END, i.name_instansi ASC")
            ->select($selects)
            ->get();

        return response()->json([
            'status' => 'success',
            'total' => $rows->count(),
            'data' => $rows,
        ]);
    }

    public function storeKwartir(Request $request): JsonResponse
    {
        $this->authorizeKwarcab();
        $validated = $request->validate([
            'name_instansi' => ['required', 'string', 'max:255'],
            'cat_instansi' => ['required', 'string', 'in:KWARRAN,KWARCAB'],
            'id_panduwil' => ['required', 'integer', 'min:1', 'max:4'],
            'addr_instansi' => ['nullable', 'string', 'max:255'],
            'telp_instansi' => ['nullable', 'string', 'max:255'],
            'mail_instansi' => ['nullable', 'string', 'max:255'],
            'status_aktif' => ['required', 'string', 'in:AKTIF,TIDAK AKTIF'],
            'gps_lat' => ['nullable', 'string', 'max:64'],
            'gps_long' => ['nullable', 'string', 'max:64'],
            'media_fb' => ['nullable', 'string', 'max:255'],
            'media_ig' => ['nullable', 'string', 'max:255'],
            'media_yt' => ['nullable', 'string', 'max:255'],
            'media_x' => ['nullable', 'string', 'max:255'],
            'media_tiktok' => ['nullable', 'string', 'max:255'],
            'foto' => ['nullable', 'file', 'mimes:bmp,png,jpg,jpeg,webp', 'max:2048'],
        ]);

        $connection = $this->resolveConnection();
        $columns = Schema::connection($connection)->getColumnListing('app_md_instansi');
        $nextId = ((int) DB::connection($connection)->table('app_md_instansi')->max('id_instansi')) + 1;

        $insertData = array_merge([
            'id_instansi' => $nextId,
            'name_instansi' => strtoupper(trim($validated['name_instansi'])),
            'comt_instansi' => '-',
            'cat_instansi' => $validated['cat_instansi'],
            'id_panduwil' => $validated['id_panduwil'],
            'addr_instansi' => $validated['addr_instansi'] ?? '-',
            'id_kec' => 0,
            'telp_instansi' => $validated['telp_instansi'] ?? '-',
            'mail_instansi' => $validated['mail_instansi'] ?? '-',
            'masabakti_start' => 2025,
            'masabakti_end' => 2030,
            'no_sk' => '-',
            'tgl_sk' => now(),
            'status_aktif' => $validated['status_aktif'],
            'gps_lat' => $validated['gps_lat'] ?? '',
            'gps_long' => $validated['gps_long'] ?? '',
            'nama_oprdata' => '-',
            'telp_oprdata' => '-',
            'nama_oprsosmed' => '-',
            'telp_oprsosmed' => '-',
            'code_instansi' => null,
            'st_pswd' => '-',
            'id_user' => (string) Auth::id(),
            'tgl_data' => now(),
            'flag_del' => 0,
        ], $this->extractMediaAndFoto($request, $validated, $columns, 'kwartir', true));

        DB::connection($connection)->table('app_md_instansi')->insert($insertData);

        return response()->json(['status' => 'success', 'message' => 'Data Kwartir berhasil ditambahkan.']);
    }

    public function updateKwartir(Request $request, int $id): JsonResponse
    {
        $this->authorizeKwarcab();
        $validated = $request->validate([
            'name_instansi' => ['required', 'string', 'max:255'],
            'cat_instansi' => ['required', 'string', 'in:KWARRAN,KWARCAB'],
            'id_panduwil' => ['required', 'integer', 'min:1', 'max:4'],
            'addr_instansi' => ['nullable', 'string', 'max:255'],
            'telp_instansi' => ['nullable', 'string', 'max:255'],
            'mail_instansi' => ['nullable', 'string', 'max:255'],
            'status_aktif' => ['required', 'string', 'in:AKTIF,TIDAK AKTIF'],
            'gps_lat' => ['nullable', 'string', 'max:64'],
            'gps_long' => ['nullable', 'string', 'max:64'],
            'media_fb' => ['nullable', 'string', 'max:255'],
            'media_ig' => ['nullable', 'string', 'max:255'],
            'media_yt' => ['nullable', 'string', 'max:255'],
            'media_x' => ['nullable', 'string', 'max:255'],
            'media_tiktok' => ['nullable', 'string', 'max:255'],
            'foto' => ['nullable', 'file', 'mimes:bmp,png,jpg,jpeg,webp', 'max:2048'],
        ]);

        $connection = $this->resolveConnection();
        $columns = Schema::connection($connection)->getColumnListing('app_md_instansi');
        $updateData = array_merge([
            'name_instansi' => strtoupper(trim($validated['name_instansi'])),
            'cat_instansi' => $validated['cat_instansi'],
            'id_panduwil' => $validated['id_panduwil'],
            'addr_instansi' => $validated['addr_instansi'] ?? '-',
            'telp_instansi' => $validated['telp_instansi'] ?? '-',
            'mail_instansi' => $validated['mail_instansi'] ?? '-',
            'status_aktif' => $validated['status_aktif'],
            'gps_lat' => $validated['gps_lat'] ?? '',
            'gps_long' => $validated['gps_long'] ?? '',
            'tgl_data' => now(),
        ], $this->extractMediaAndFoto($request, $validated, $columns, 'kwartir'));

        DB::connection($connection)->table('app_md_instansi')
            ->where('id_instansi', $id)
            ->where('flag_del', 0)
            ->update($updateData);

        return response()->json(['status' => 'success', 'message' => 'Data Kwartir berhasil diperbarui.']);
    }

    public function deleteKwartir(int $id): JsonResponse
    {
        $this->authorizeKwarcab();
        $connection = $this->resolveConnection();

        DB::connection($connection)->table('app_md_instansi')
            ->where('id_instansi', $id)
            ->update(['flag_del' => 1, 'tgl_data' => now()]);

        return response()->json(['status' => 'success', 'message' => 'Data Kwartir berhasil dihapus.']);
    }

    /**
     * Endpoint JSON untuk PENGURUS KWARTIR (paginated).
     */
    public function getPengurusKwartir(Request $request): JsonResponse
    {
        $this->authorizeKwarcab();
        $connection = $this->resolveConnection();

        $query = DB::connection($connection)
            ->table('app_md_kwartirsdm as s')
            ->leftJoin('app_md_instansi as i', 's.id_instansi', '=', 'i.id_instansi')
            ->leftJoin('app_md_pandujab as p', 's.id_pandujab', '=', 'p.id_pandujab')
            ->where('s.flag_del', 0);

        if ($request->filled('instansi_id') && $request->integer('instansi_id') > 0) {
            $query->where('s.id_instansi', $request->integer('instansi_id'));
        }

        if ($request->filled('search')) {
            $term = '%'.trim((string) $request->search).'%';
            $query->where(function ($q) use ($term): void {
                $q->where('s.name_kwartirsdm', 'like', $term)
                    ->orWhere('s.no_nia', 'like', $term)
                    ->orWhere('i.name_instansi', 'like', $term)
                    ->orWhere('p.name_pandujab', 'like', $term);
            });
        }

        $columns = Schema::connection($connection)->getColumnListing('app_md_kwartirsdm');
        $selects = [
            's.id_kwartirsdm',
            's.id_instansi',
            's.id_pandujab',
            'i.name_instansi as kwartir',
            'p.name_pandujab as jabatan',
            's.no_nia',
            's.name_kwartirsdm as nama',
            's.order_kwartirsdm as urutan',
        ];
        if (in_array('id_anggota', $columns, true)) {
            $selects[] = 's.id_anggota';
        }
        if (in_array('foto', $columns, true)) {
            $selects[] = 's.foto';
        }

        $query = $query
            ->orderBy('i.name_instansi')
            ->orderBy('s.order_kwartirsdm')
            ->select($selects);

        if ($request->boolean('all')) {
            $items = $query->limit(5000)->get();

            return response()->json([
                'status' => 'success',
                'data' => $items,
                'meta' => [
                    'current_page' => 1,
                    'last_page' => 1,
                    'per_page' => $items->count(),
                    'total' => $items->count(),
                    'from' => $items->isNotEmpty() ? 1 : 0,
                    'to' => $items->count(),
                ],
            ]);
        }

        $perPage = min(100, max(10, $request->integer('per_page', 25)));
        $paginator = $query->paginate($perPage);

        return response()->json([
            'status' => 'success',
            'data' => $paginator->items(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'from' => $paginator->firstItem() ?? 0,
                'to' => $paginator->lastItem() ?? 0,
            ],
        ]);
    }

    public function storePengurusKwartir(Request $request): JsonResponse
    {
        $this->authorizeKwarcab();
        $validated = $request->validate([
            'id_instansi' => ['required', 'integer', 'min:1'],
            'id_anggota' => ['required', 'integer', 'min:1'],
            'id_pandujab' => ['required', 'string', 'max:255'],
            'order_kwartirsdm' => ['nullable', 'integer', 'min:0'],
            'foto' => ['nullable', 'file', 'mimes:bmp,png,jpg,jpeg,webp', 'max:2048'],
        ]);

        $connection = $this->resolveConnection();
        $anggota = $this->resolveAnggotaOrFail($connection, (int) $validated['id_anggota'], true, 'app_md_kwartirsdm', 'id_kwartirsdm');
        $columns = Schema::connection($connection)->getColumnListing('app_md_kwartirsdm');
        $nextId = ((int) DB::connection($connection)->table('app_md_kwartirsdm')->max('id_kwartirsdm')) + 1;
        $nia = trim((string) ($anggota->no_nia ?? ''));

        $insertData = [
            'id_kwartirsdm' => $nextId,
            'id_instansi' => $validated['id_instansi'],
            'id_pandujab' => $validated['id_pandujab'],
            'no_nia' => $nia !== '' ? $nia : '0',
            'name_kwartirsdm' => trim((string) $anggota->name_anggota),
            'order_kwartirsdm' => $validated['order_kwartirsdm'] ?? 0,
            'comt_kwartirsdm' => '-',
            'id_user' => Auth::id(),
            'tgl_data' => now(),
            'flag_del' => 0,
        ];

        if (in_array('id_anggota', $columns, true)) {
            $insertData['id_anggota'] = (int) $anggota->id_anggota;
        }

        if ($request->hasFile('foto') && in_array('foto', $columns, true)) {
            $insertData['foto'] = $request->file('foto')->store('pengurus-kwartir', 'public');
        }

        DB::connection($connection)->table('app_md_kwartirsdm')->insert($insertData);

        return response()->json(['status' => 'success', 'message' => 'Pengurus Kwartir berhasil ditambahkan.']);
    }

    public function updatePengurusKwartir(Request $request, int $id): JsonResponse
    {
        $this->authorizeKwarcab();
        $validated = $request->validate([
            'id_instansi' => ['required', 'integer', 'min:1'],
            'id_anggota' => ['nullable', 'integer', 'min:1'],
            'name_kwartirsdm' => ['nullable', 'string', 'max:255'],
            'id_pandujab' => ['required', 'string', 'max:255'],
            'order_kwartirsdm' => ['nullable', 'integer', 'min:0'],
            'foto' => ['nullable', 'file', 'mimes:bmp,png,jpg,jpeg,webp', 'max:2048'],
        ]);

        $connection = $this->resolveConnection();
        $existing = DB::connection($connection)->table('app_md_kwartirsdm')
            ->where('id_kwartirsdm', $id)
            ->where('flag_del', 0)
            ->first(['id_kwartirsdm', 'name_kwartirsdm']);
        if (! $existing) {
            abort(404, 'Data Pengurus Kwartir tidak ditemukan.');
        }

        $columns = Schema::connection($connection)->getColumnListing('app_md_kwartirsdm');
        $updateData = [
            'id_instansi' => $validated['id_instansi'],
            'id_pandujab' => $validated['id_pandujab'],
            'order_kwartirsdm' => $validated['order_kwartirsdm'] ?? 0,
            'tgl_data' => now(),
        ];

        if (! empty($validated['id_anggota'])) {
            $anggota = $this->resolveAnggotaOrFail($connection, (int) $validated['id_anggota'], true, 'app_md_kwartirsdm', 'id_kwartirsdm', $id);
            $nia = trim((string) ($anggota->no_nia ?? ''));
            $updateData['no_nia'] = $nia !== '' ? $nia : '0';
            $updateData['name_kwartirsdm'] = trim((string) $anggota->name_anggota);
            if (in_array('id_anggota', $columns, true)) {
                $updateData['id_anggota'] = (int) $anggota->id_anggota;
            }
        } else {
            $submittedName = trim((string) ($validated['name_kwartirsdm'] ?? ''));
            $existingName = trim((string) ($existing->name_kwartirsdm ?? ''));
            if ($submittedName !== '' && $submittedName !== $existingName) {
                throw ValidationException::withMessages([
                    'id_anggota' => 'Pilih nama pengurus dari dropdown Anggota terdaftar.',
                ]);
            }
        }

        if ($request->hasFile('foto') && in_array('foto', $columns, true)) {
            $updateData['foto'] = $request->file('foto')->store('pengurus-kwartir', 'public');
        }

        DB::connection($connection)->table('app_md_kwartirsdm')
            ->where('id_kwartirsdm', $id)
            ->where('flag_del', 0)
            ->update($updateData);

        return response()->json(['status' => 'success', 'message' => 'Pengurus Kwartir berhasil diperbarui.']);
    }

    public function deletePengurusKwartir(int $id): JsonResponse
    {
        $this->authorizeKwarcab();
        $connection = $this->resolveConnection();

        DB::connection($connection)->table('app_md_kwartirsdm')
            ->where('id_kwartirsdm', $id)
            ->update(['flag_del' => 1, 'tgl_data' => now()]);

        return response()->json(['status' => 'success', 'message' => 'Pengurus Kwartir berhasil dihapus.']);
    }

    /**
     * Endpoint JSON untuk DATABASE GUDEP:
     * - `map_mode=clusters` mengembalikan ringkasan jumlah Gudep per Kecamatan/Kwarran (ringan, tidak menumpuk).
     * - `map_mode=pins` mengembalikan sebaran titik Gudep untuk Kecamatan terpilih (saat di-klik/zoom-in).
     * - default mengembalikan tabel paginated (25/50/100 baris).
     */
    public function getGudeps(Request $request): JsonResponse
    {
        $this->authorizeKwarcab();
        $connection = $this->resolveConnection();

        if ($request->input('map_mode') === 'clusters') {
            $clustersQuery = DB::connection($connection)
                ->table('app_md_gudep as g')
                ->join('app_md_instansi as i', 'g.id_instansi', '=', 'i.id_instansi')
                ->leftJoin('app_md_panduwil as w', 'i.id_panduwil', '=', 'w.id_panduwil')
                ->where('g.flag_del', 0)
                ->where('i.flag_del', 0);

            if ($request->filled('wilayah_id') && $request->integer('wilayah_id') > 0) {
                $clustersQuery->where('i.id_panduwil', $request->integer('wilayah_id'));
            }

            if ($request->filled('status') && in_array($request->status, ['AKTIF', 'TIDAK AKTIF'], true)) {
                $clustersQuery->where('g.st_aktif', $request->status);
            }

            $clusters = $clustersQuery
                ->groupBy('i.id_instansi', 'i.name_instansi', 'i.id_panduwil', 'w.name_panduwil', 'i.gps_lat', 'i.gps_long')
                ->selectRaw("
                    i.id_instansi,
                    i.name_instansi,
                    i.id_panduwil,
                    w.name_panduwil as wilayah,
                    i.gps_lat,
                    i.gps_long,
                    COUNT(*) as total_gudep,
                    SUM(CASE WHEN g.st_aktif = 'AKTIF' THEN 1 ELSE 0 END) as aktif_gudep
                ")
                ->orderBy('i.name_instansi')
                ->get();

            return response()->json([
                'status' => 'success',
                'clusters' => $clusters,
            ]);
        }

        $baseQuery = DB::connection($connection)
            ->table('app_md_gudep as g')
            ->leftJoin('app_md_instansi as i', 'g.id_instansi', '=', 'i.id_instansi')
            ->leftJoin('app_md_gudepjenjang as j', 'g.id_gudepjenjang', '=', 'j.id_gudepjenjang')
            ->where('g.flag_del', 0);

        if ($request->filled('wilayah_id') && $request->integer('wilayah_id') > 0) {
            $baseQuery->where('i.id_panduwil', $request->integer('wilayah_id'));
        }

        if ($request->filled('instansi_id') && $request->integer('instansi_id') > 0) {
            $baseQuery->where('g.id_instansi', $request->integer('instansi_id'));
        }

        if ($request->filled('desa') && $request->desa !== 'all') {
            $baseQuery->where('g.str_desa', trim((string) $request->desa));
        }

        if ($request->filled('status') && in_array($request->status, ['AKTIF', 'TIDAK AKTIF'], true)) {
            $baseQuery->where('g.st_aktif', $request->status);
        }

        if ($request->filled('search')) {
            $term = '%'.trim((string) $request->search).'%';
            $baseQuery->where(function ($q) use ($term): void {
                $q->where('g.name_gudep', 'like', $term)
                    ->orWhere('g.st_pangkalan', 'like', $term)
                    ->orWhere('g.no_gudep_pa', 'like', $term)
                    ->orWhere('g.no_gudep_pi', 'like', $term)
                    ->orWhere('g.str_desa', 'like', $term)
                    ->orWhere('g.str_kec', 'like', $term);
            });
        }

        if ($request->input('map_mode') === 'pins') {
            $pins = (clone $baseQuery)
                ->whereNotNull('g.gps_lat')
                ->where('g.gps_lat', '!=', '')
                ->where('g.gps_lat', '!=', '0')
                ->whereNotNull('g.gps_long')
                ->where('g.gps_long', '!=', '')
                ->where('g.gps_long', '!=', '0')
                ->limit(400)
                ->select([
                    'g.id_gudep',
                    'g.name_gudep',
                    'g.no_gudep_pa',
                    'g.no_gudep_pi',
                    'g.st_pangkalan',
                    'g.st_aktif',
                    'g.str_desa',
                    'g.str_kec',
                    'g.gps_lat',
                    'g.gps_long',
                    'g.jum_pembina',
                    'g.jum_pelatih',
                    'g.jum_siswa',
                    'j.name_gudepjenjang as jenjang',
                    'i.name_instansi as kwartir',
                ])
                ->get();

            $pins = $this->attachGudepPembinaPelatihCounts($connection, $pins);

            return response()->json([
                'status' => 'success',
                'pins' => $pins,
            ]);
        }

        $desaOptions = [];
        if ($request->filled('instansi_id') && $request->integer('instansi_id') > 0) {
            $desaOptions = DB::connection($connection)
                ->table('app_md_gudep')
                ->where('flag_del', 0)
                ->where('id_instansi', $request->integer('instansi_id'))
                ->whereNotNull('str_desa')
                ->where('str_desa', '!=', '')
                ->where('str_desa', '!=', '-')
                ->distinct()
                ->orderBy('str_desa')
                ->pluck('str_desa')
                ->all();
        }

        $query = $baseQuery
            ->orderBy('g.str_kec')
            ->orderBy('g.name_gudep');
        $columns = Schema::connection($connection)->getColumnListing('app_md_gudep');
        $selects = [
            'g.id_gudep',
            'g.id_instansi',
            'g.id_gudepjenjang',
            'g.name_gudep',
            'g.no_gudep_pa',
            'g.no_gudep_pi',
            'g.st_pangkalan',
            'g.st_aktif',
            'g.str_desa',
            'g.str_kec',
            'g.gudep_addr',
            'g.gps_lat',
            'g.gps_long',
            'g.jum_pembina',
            'g.jum_pelatih',
            'g.jum_siswa',
            'j.name_gudepjenjang as jenjang',
            'i.name_instansi as kwartir',
        ];
        foreach (['media_fb', 'media_ig', 'media_yt', 'media_x', 'media_tiktok', 'foto'] as $col) {
            if (in_array($col, $columns, true)) {
                $selects[] = "g.{$col}";
            }
        }

        $query->select($selects);

        if ($request->boolean('all')) {
            $items = $this->attachGudepPembinaPelatihCounts($connection, $query->limit(5000)->get());

            return response()->json([
                'status' => 'success',
                'data' => $items,
                'desa_options' => $desaOptions,
                'meta' => [
                    'current_page' => 1,
                    'last_page' => 1,
                    'per_page' => $items->count(),
                    'total' => $items->count(),
                    'from' => $items->isNotEmpty() ? 1 : 0,
                    'to' => $items->count(),
                ],
            ]);
        }

        $perPage = min(100, max(10, $request->integer('per_page', 25)));
        $paginator = $query->paginate($perPage);
        $paginator->setCollection($this->attachGudepPembinaPelatihCounts($connection, $paginator->getCollection()));

        return response()->json([
            'status' => 'success',
            'data' => $paginator->items(),
            'desa_options' => $desaOptions,
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'from' => $paginator->firstItem() ?? 0,
                'to' => $paginator->lastItem() ?? 0,
            ],
        ]);
    }

    public function storeGudep(Request $request): JsonResponse
    {
        $this->authorizeKwarcab();
        $validated = $request->validate([
            'id_instansi' => ['required', 'integer', 'min:1'],
            'name_gudep' => ['required', 'string', 'max:255'],
            'no_gudep_pa' => ['nullable', 'string', 'max:255'],
            'no_gudep_pi' => ['nullable', 'string', 'max:255'],
            'id_gudepjenjang' => ['required', 'integer', 'min:1'],
            'st_pangkalan' => ['required', 'string', 'max:255'],
            'st_aktif' => ['required', 'string', 'in:AKTIF,TIDAK AKTIF'],
            'str_kec' => ['nullable', 'string', 'max:255'],
            'str_desa' => ['nullable', 'string', 'max:255'],
            'gudep_addr' => ['nullable', 'string', 'max:255'],
            'gps_lat' => ['nullable', 'string', 'max:64'],
            'gps_long' => ['nullable', 'string', 'max:64'],
            'jum_pembina' => ['nullable', 'integer', 'min:0'],
            'jum_pelatih' => ['nullable', 'integer', 'min:0'],
            'media_fb' => ['nullable', 'string', 'max:255'],
            'media_ig' => ['nullable', 'string', 'max:255'],
            'media_yt' => ['nullable', 'string', 'max:255'],
            'media_x' => ['nullable', 'string', 'max:255'],
            'media_tiktok' => ['nullable', 'string', 'max:255'],
            'foto' => ['nullable', 'file', 'mimes:bmp,png,jpg,jpeg,webp', 'max:2048'],
        ]);

        $connection = $this->resolveConnection();
        $columns = Schema::connection($connection)->getColumnListing('app_md_gudep');
        $nextId = ((int) DB::connection($connection)->table('app_md_gudep')->max('id_gudep')) + 1;

        $insertData = array_merge([
            'id_gudep' => $nextId,
            'id_instansi' => $validated['id_instansi'],
            'name_gudep' => strtoupper(trim($validated['name_gudep'])),
            'no_gudep_pa' => $validated['no_gudep_pa'] ?? '0',
            'no_gudep_pi' => $validated['no_gudep_pi'] ?? '0',
            'id_gudepjenjang' => $validated['id_gudepjenjang'],
            'thn_berdiri' => 0,
            'st_pangkalan' => strtoupper(trim($validated['st_pangkalan'])),
            'st_aktif' => $validated['st_aktif'],
            'id_kec' => 0,
            'id_kel' => 0,
            'gudep_addr' => $validated['gudep_addr'] ?? '-',
            'gudep_web' => '-',
            'gudep_mail' => '-',
            'gudep_telp' => '-',
            'gps_lat' => $validated['gps_lat'] ?? '',
            'gps_long' => $validated['gps_long'] ?? '',
            'jum_pembina' => $validated['jum_pembina'] ?? 0,
            'jum_pelatih' => $validated['jum_pelatih'] ?? 0,
            'id_user' => Auth::id(),
            'tgl_data' => now(),
            'flag_del' => 0,
            'npsn_pangkalan' => '-',
            'jum_siswa' => 0,
            'str_kec' => strtoupper(trim((string) ($validated['str_kec'] ?? '-'))),
            'str_desa' => strtoupper(trim((string) ($validated['str_desa'] ?? '-'))),
            'st_spstatus' => '-',
        ], $this->extractMediaAndFoto($request, $validated, $columns, 'gudep', true));

        DB::connection($connection)->table('app_md_gudep')->insert($insertData);

        return response()->json(['status' => 'success', 'message' => 'Data Gudep berhasil ditambahkan.']);
    }

    public function updateGudep(Request $request, int $id): JsonResponse
    {
        $this->authorizeKwarcab();
        $validated = $request->validate([
            'id_instansi' => ['required', 'integer', 'min:1'],
            'name_gudep' => ['required', 'string', 'max:255'],
            'no_gudep_pa' => ['nullable', 'string', 'max:255'],
            'no_gudep_pi' => ['nullable', 'string', 'max:255'],
            'id_gudepjenjang' => ['required', 'integer', 'min:1'],
            'st_pangkalan' => ['required', 'string', 'max:255'],
            'st_aktif' => ['required', 'string', 'in:AKTIF,TIDAK AKTIF'],
            'str_kec' => ['nullable', 'string', 'max:255'],
            'str_desa' => ['nullable', 'string', 'max:255'],
            'gudep_addr' => ['nullable', 'string', 'max:255'],
            'gps_lat' => ['nullable', 'string', 'max:64'],
            'gps_long' => ['nullable', 'string', 'max:64'],
            'jum_pembina' => ['nullable', 'integer', 'min:0'],
            'jum_pelatih' => ['nullable', 'integer', 'min:0'],
            'media_fb' => ['nullable', 'string', 'max:255'],
            'media_ig' => ['nullable', 'string', 'max:255'],
            'media_yt' => ['nullable', 'string', 'max:255'],
            'media_x' => ['nullable', 'string', 'max:255'],
            'media_tiktok' => ['nullable', 'string', 'max:255'],
            'foto' => ['nullable', 'file', 'mimes:bmp,png,jpg,jpeg,webp', 'max:2048'],
        ]);

        $connection = $this->resolveConnection();
        $columns = Schema::connection($connection)->getColumnListing('app_md_gudep');
        $updateData = array_merge([
            'id_instansi' => $validated['id_instansi'],
            'name_gudep' => strtoupper(trim($validated['name_gudep'])),
            'no_gudep_pa' => $validated['no_gudep_pa'] ?? '0',
            'no_gudep_pi' => $validated['no_gudep_pi'] ?? '0',
            'id_gudepjenjang' => $validated['id_gudepjenjang'],
            'st_pangkalan' => strtoupper(trim($validated['st_pangkalan'])),
            'st_aktif' => $validated['st_aktif'],
            'str_kec' => strtoupper(trim((string) ($validated['str_kec'] ?? '-'))),
            'str_desa' => strtoupper(trim((string) ($validated['str_desa'] ?? '-'))),
            'gudep_addr' => $validated['gudep_addr'] ?? '-',
            'gps_lat' => $validated['gps_lat'] ?? '',
            'gps_long' => $validated['gps_long'] ?? '',
            'jum_pembina' => $validated['jum_pembina'] ?? 0,
            'jum_pelatih' => $validated['jum_pelatih'] ?? 0,
            'tgl_data' => now(),
        ], $this->extractMediaAndFoto($request, $validated, $columns, 'gudep'));

        DB::connection($connection)->table('app_md_gudep')
            ->where('id_gudep', $id)
            ->where('flag_del', 0)
            ->update($updateData);

        return response()->json(['status' => 'success', 'message' => 'Data Gudep berhasil diperbarui.']);
    }

    public function deleteGudep(int $id): JsonResponse
    {
        $this->authorizeKwarcab();
        $connection = $this->resolveConnection();

        DB::connection($connection)->table('app_md_gudep')
            ->where('id_gudep', $id)
            ->update(['flag_del' => 1, 'tgl_data' => now()]);

        return response()->json(['status' => 'success', 'message' => 'Data Gudep berhasil dihapus.']);
    }

    /**
     * Endpoint JSON untuk PENGURUS GUDEP (paginated).
     */
    public function getPengurusGudep(Request $request): JsonResponse
    {
        $this->authorizeKwarcab();
        $connection = $this->resolveConnection();

        $query = DB::connection($connection)
            ->table('app_md_gudepsdm as s')
            ->leftJoin('app_md_gudep as g', 's.id_gudep', '=', 'g.id_gudep')
            ->leftJoin('app_md_instansi as i', 'g.id_instansi', '=', 'i.id_instansi')
            ->leftJoin('app_md_pandujab as p', 's.id_pandujab', '=', 'p.id_pandujab')
            ->where('s.flag_del', 0);

        if ($request->filled('instansi_id') && $request->integer('instansi_id') > 0) {
            $query->where('g.id_instansi', $request->integer('instansi_id'));
        }

        if ($request->filled('search')) {
            $term = '%'.trim((string) $request->search).'%';
            $query->where(function ($q) use ($term): void {
                $q->where('s.name_gudepsdm', 'like', $term)
                    ->orWhere('s.no_nia', 'like', $term)
                    ->orWhere('g.name_gudep', 'like', $term)
                    ->orWhere('p.name_pandujab', 'like', $term);
            });
        }

        $columns = Schema::connection($connection)->getColumnListing('app_md_gudepsdm');
        $selects = [
            's.id_gudepsdm',
            's.id_gudep',
            's.id_pandujab',
            'g.name_gudep as gudep',
            'i.name_instansi as kwartir',
            'p.name_pandujab as jabatan',
            's.no_nia',
            's.name_gudepsdm as nama',
            's.order_gudepsdm as urutan',
        ];
        if (in_array('id_anggota', $columns, true)) {
            $selects[] = 's.id_anggota';
        }
        if (in_array('comt_gudepsdm', $columns, true)) {
            $selects[] = 's.comt_gudepsdm as keterangan';
        }
        if (in_array('foto', $columns, true)) {
            $selects[] = 's.foto';
        }

        $query = $query
            ->orderBy('g.name_gudep')
            ->orderBy('s.order_gudepsdm')
            ->select($selects);

        if ($request->boolean('all')) {
            $items = $query->limit(5000)->get();

            return response()->json([
                'status' => 'success',
                'data' => $items,
                'meta' => [
                    'current_page' => 1,
                    'last_page' => 1,
                    'per_page' => $items->count(),
                    'total' => $items->count(),
                    'from' => $items->isNotEmpty() ? 1 : 0,
                    'to' => $items->count(),
                ],
            ]);
        }

        $perPage = min(100, max(10, $request->integer('per_page', 25)));
        $paginator = $query->paginate($perPage);

        return response()->json([
            'status' => 'success',
            'data' => $paginator->items(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'from' => $paginator->firstItem() ?? 0,
                'to' => $paginator->lastItem() ?? 0,
            ],
        ]);
    }

    public function storePengurusGudep(Request $request): JsonResponse
    {
        $this->authorizeKwarcab();
        $validated = $request->validate([
            'id_gudep' => ['required', 'integer', 'min:1'],
            'id_anggota' => ['required', 'integer', 'min:1'],
            'id_pandujab' => ['required', 'string', 'max:255'],
            'order_gudepsdm' => ['nullable', 'integer', 'min:0'],
            'comt_gudepsdm' => ['nullable', 'string', 'max:255'],
            'foto' => ['nullable', 'file', 'mimes:bmp,png,jpg,jpeg,webp', 'max:2048'],
        ]);

        $connection = $this->resolveConnection();
        $anggota = $this->resolveAnggotaOrFail($connection, (int) $validated['id_anggota'], false, 'app_md_gudepsdm', 'id_gudepsdm');
        $columns = Schema::connection($connection)->getColumnListing('app_md_gudepsdm');
        $nextId = ((int) DB::connection($connection)->table('app_md_gudepsdm')->max('id_gudepsdm')) + 1;
        $nia = trim((string) ($anggota->no_nia ?? ''));

        $insertData = [
            'id_gudepsdm' => $nextId,
            'id_gudep' => $validated['id_gudep'],
            'id_pandujab' => $validated['id_pandujab'],
            'no_nia' => $nia !== '' ? $nia : '-',
            'name_gudepsdm' => trim((string) $anggota->name_anggota),
            'order_gudepsdm' => (int) ($validated['order_gudepsdm'] ?? 0),
            'id_user' => Auth::id(),
            'tgl_data' => now(),
            'flag_del' => 0,
        ];

        if (in_array('id_anggota', $columns, true)) {
            $insertData['id_anggota'] = (int) $anggota->id_anggota;
        }

        if (in_array('comt_gudepsdm', $columns, true)) {
            $comt = trim((string) ($validated['comt_gudepsdm'] ?? '-'));
            $insertData['comt_gudepsdm'] = $comt !== '' ? $comt : '-';
        }

        if ($request->hasFile('foto')) {
            $storedPath = $request->file('foto')->store('pengurus-gudep', 'public');
            foreach (['pic_gudepsdm', 'foto_gudepsdm', 'photo_gudepsdm', 'foto'] as $photoColumn) {
                if (in_array($photoColumn, $columns, true)) {
                    $insertData[$photoColumn] = $storedPath;
                    break;
                }
            }
        }

        DB::connection($connection)->table('app_md_gudepsdm')->insert($insertData);

        return response()->json(['status' => 'success', 'message' => 'Pengurus Gudep berhasil ditambahkan.']);
    }

    public function updatePengurusGudep(Request $request, int $id): JsonResponse
    {
        $this->authorizeKwarcab();
        $validated = $request->validate([
            'id_gudep' => ['required', 'integer', 'min:1'],
            'id_anggota' => ['nullable', 'integer', 'min:1'],
            'name_gudepsdm' => ['nullable', 'string', 'max:255'],
            'id_pandujab' => ['required', 'string', 'max:255'],
            'order_gudepsdm' => ['nullable', 'integer', 'min:0'],
            'comt_gudepsdm' => ['nullable', 'string', 'max:255'],
            'foto' => ['nullable', 'file', 'mimes:bmp,png,jpg,jpeg,webp', 'max:2048'],
        ]);

        $connection = $this->resolveConnection();
        $existing = DB::connection($connection)->table('app_md_gudepsdm')
            ->where('id_gudepsdm', $id)
            ->where('flag_del', 0)
            ->first(['id_gudepsdm', 'name_gudepsdm']);
        if (! $existing) {
            abort(404, 'Data Pengurus Gudep tidak ditemukan.');
        }

        $columns = Schema::connection($connection)->getColumnListing('app_md_gudepsdm');
        $updateData = [
            'id_gudep' => $validated['id_gudep'],
            'id_pandujab' => $validated['id_pandujab'],
            'order_gudepsdm' => (int) ($validated['order_gudepsdm'] ?? 0),
            'tgl_data' => now(),
        ];

        if (! empty($validated['id_anggota'])) {
            $anggota = $this->resolveAnggotaOrFail($connection, (int) $validated['id_anggota'], false, 'app_md_gudepsdm', 'id_gudepsdm', $id);
            $nia = trim((string) ($anggota->no_nia ?? ''));
            $updateData['no_nia'] = $nia !== '' ? $nia : '-';
            $updateData['name_gudepsdm'] = trim((string) $anggota->name_anggota);
            if (in_array('id_anggota', $columns, true)) {
                $updateData['id_anggota'] = (int) $anggota->id_anggota;
            }
        } else {
            $submittedName = trim((string) ($validated['name_gudepsdm'] ?? ''));
            $existingName = trim((string) ($existing->name_gudepsdm ?? ''));
            if ($submittedName !== '' && $submittedName !== $existingName) {
                throw ValidationException::withMessages([
                    'id_anggota' => 'Pilih nama pengurus dari dropdown Anggota terdaftar.',
                ]);
            }
        }

        if (in_array('comt_gudepsdm', $columns, true)) {
            $comt = trim((string) ($validated['comt_gudepsdm'] ?? '-'));
            $updateData['comt_gudepsdm'] = $comt !== '' ? $comt : '-';
        }

        if ($request->hasFile('foto')) {
            $storedPath = $request->file('foto')->store('pengurus-gudep', 'public');
            foreach (['pic_gudepsdm', 'foto_gudepsdm', 'photo_gudepsdm', 'foto'] as $photoColumn) {
                if (in_array($photoColumn, $columns, true)) {
                    $updateData[$photoColumn] = $storedPath;
                    break;
                }
            }
        }

        DB::connection($connection)->table('app_md_gudepsdm')
            ->where('id_gudepsdm', $id)
            ->where('flag_del', 0)
            ->update($updateData);

        return response()->json(['status' => 'success', 'message' => 'Pengurus Gudep berhasil diperbarui.']);
    }

    public function deletePengurusGudep(int $id): JsonResponse
    {
        $this->authorizeKwarcab();
        $connection = $this->resolveConnection();

        DB::connection($connection)->table('app_md_gudepsdm')
            ->where('id_gudepsdm', $id)
            ->update(['flag_del' => 1, 'tgl_data' => now()]);

        return response()->json(['status' => 'success', 'message' => 'Pengurus Gudep berhasil dihapus.']);
    }

    /**
     * Endpoint JSON untuk ANGGOTA MUDA & ANGGOTA DEWASA (paginated).
     */
    public function getAnggota(Request $request): JsonResponse
    {
        $this->authorizeKwarcab();
        $connection = $this->resolveConnection();

        $query = DB::connection($connection)
            ->table('app_md_anggota as a')
            ->leftJoin('app_md_instansi as i', 'a.id_instansi', '=', 'i.id_instansi')
            ->leftJoin('app_md_gudep as g', 'a.id_gudep', '=', 'g.id_gudep')
            ->leftJoin('app_md_pandulevel as l', 'a.id_pandulevel', '=', 'l.id_pandulevel')
            ->where('a.flag_del', 0);

        $jenis = strtoupper((string) $request->input('jenis', 'MUDA'));
        if (in_array($jenis, ['MUDA', 'DEWASA'], true)) {
            $query->where('a.jenis_anggota', $jenis);
        }

        $excludePengurus = strtolower((string) $request->input('exclude_pengurus', ''));
        $exceptPengurusId = $request->integer('except_pengurus_id', 0);
        if ($excludePengurus === 'kwartir' && Schema::connection($connection)->hasColumn('app_md_kwartirsdm', 'id_anggota')) {
            $query->whereNotIn('a.id_anggota', function ($sub) use ($exceptPengurusId): void {
                $sub->from('app_md_kwartirsdm')
                    ->select('id_anggota')
                    ->where('flag_del', 0)
                    ->whereNotNull('id_anggota')
                    ->when($exceptPengurusId > 0, fn ($q) => $q->where('id_kwartirsdm', '!=', $exceptPengurusId));
            });
        } elseif ($excludePengurus === 'gudep' && Schema::connection($connection)->hasColumn('app_md_gudepsdm', 'id_anggota')) {
            $query->whereNotIn('a.id_anggota', function ($sub) use ($exceptPengurusId): void {
                $sub->from('app_md_gudepsdm')
                    ->select('id_anggota')
                    ->where('flag_del', 0)
                    ->whereNotNull('id_anggota')
                    ->when($exceptPengurusId > 0, fn ($q) => $q->where('id_gudepsdm', '!=', $exceptPengurusId));
            });
        }

        if ($request->filled('instansi_id') && $request->integer('instansi_id') > 0) {
            $instansiId = $request->integer('instansi_id');
            $query->where(function ($q) use ($instansiId): void {
                $q->where('a.id_instansi', $instansiId)
                    ->orWhere('g.id_instansi', $instansiId);
            });
        }

        if ($request->filled('search')) {
            $term = '%'.trim((string) $request->search).'%';
            $query->where(function ($q) use ($term): void {
                $q->where('a.name_anggota', 'like', $term)
                    ->orWhere('a.no_nia', 'like', $term)
                    ->orWhere('g.name_gudep', 'like', $term)
                    ->orWhere('i.name_instansi', 'like', $term)
                    ->orWhere('l.name_pandulevel', 'like', $term);
            });
        }

        $query = $query
            ->orderBy('a.name_anggota')
            ->select([
                'a.id_anggota',
                'a.no_nia',
                'a.name_anggota',
                'a.jenis_kel',
                'a.tempat_lahir',
                'a.tgl_lahir',
                'a.jenis_anggota',
                'a.status_aktif',
                'a.id_instansi',
                'a.id_gudep',
                'a.id_kec',
                'a.id_kel',
                'a.id_pandulevel',
                'a.id_pandusku',
                'a.jum_skk',
                'a.tahun_masuk',
                'a.unit_tugas',
                'a.sertifikasi',
                'a.masa_bakti',
                'a.comt_anggota',
                'a.addr_anggota',
                'a.telp_anggota',
                'a.email_anggota',
                'i.name_instansi as kwartir',
                'g.name_gudep as gudep',
                'l.name_pandulevel as golongan',
            ]);

        if ($request->boolean('all')) {
            $items = $query->limit(5000)->get();

            return response()->json([
                'status' => 'success',
                'data' => $items,
                'meta' => [
                    'current_page' => 1,
                    'last_page' => 1,
                    'per_page' => $items->count(),
                    'total' => $items->count(),
                    'from' => $items->isNotEmpty() ? 1 : 0,
                    'to' => $items->count(),
                ],
            ]);
        }

        $perPage = min(100, max(10, $request->integer('per_page', 25)));
        $paginator = $query->paginate($perPage);

        return response()->json([
            'status' => 'success',
            'data' => $paginator->items(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'from' => $paginator->firstItem() ?? 0,
                'to' => $paginator->lastItem() ?? 0,
            ],
        ]);
    }

    public function storeAnggota(Request $request): JsonResponse
    {
        $this->authorizeKwarcab();
        $validated = $request->validate([
            'no_nia' => ['nullable', 'string', 'max:255'],
            'name_anggota' => ['required', 'string', 'max:255'],
            'tempat_lahir' => ['nullable', 'string', 'max:255'],
            'tgl_lahir' => ['nullable', 'date'],
            'jenis_kel' => ['required', 'string', 'in:LAKI-LAKI,PEREMPUAN'],
            'jenis_anggota' => ['required', 'string', 'in:MUDA,DEWASA'],
            'status_aktif' => ['required', 'string', 'in:AKTIF,TIDAK AKTIF'],
            'id_instansi' => ['required', 'integer', 'min:1'],
            'id_kec' => ['nullable', 'integer', 'min:0'],
            'id_kel' => ['nullable', 'integer', 'min:0'],
            'addr_anggota' => ['nullable', 'string', 'max:255'],
            'email_anggota' => ['nullable', 'string', 'max:255'],
            'telp_anggota' => ['nullable', 'string', 'max:255'],
            'id_pandulevel' => ['required', 'integer', 'min:1'],
            'id_gudep' => ['nullable', 'integer', 'min:0'],
            'id_pandusku' => ['nullable', 'integer', 'min:0'],
            'jum_skk' => ['nullable', 'integer', 'min:0'],
            'tahun_masuk' => ['nullable', 'integer', 'min:0'],
            'unit_tugas' => ['nullable', 'string', 'max:255'],
            'sertifikasi' => ['nullable', 'string', 'max:255'],
            'masa_bakti' => ['nullable', 'string', 'max:255'],
            'comt_anggota' => ['nullable', 'string', 'max:255'],
        ]);

        if ($validated['jenis_anggota'] === 'MUDA' && (int) ($validated['id_pandusku'] ?? 0) < 1) {
            throw ValidationException::withMessages([
                'id_pandusku' => 'Tingkat SKU wajib dipilih untuk Anggota Muda.',
            ]);
        }

        $connection = $this->resolveConnection();
        $nextId = ((int) DB::connection($connection)->table('app_md_anggota')->max('id_anggota')) + 1;

        DB::connection($connection)->table('app_md_anggota')->insert([
            'id_anggota' => $nextId,
            'no_nia' => $validated['no_nia'] ?? '-',
            'name_anggota' => trim($validated['name_anggota']),
            'tempat_lahir' => $validated['tempat_lahir'] ?? 'BOGOR',
            'tgl_lahir' => $validated['tgl_lahir'] ?? '2010-01-01',
            'jenis_kel' => $validated['jenis_kel'],
            'jenis_anggota' => $validated['jenis_anggota'],
            'status_aktif' => $validated['status_aktif'],
            'id_instansi' => $validated['id_instansi'],
            'comt_anggota' => $validated['comt_anggota'] ?? '-',
            'addr_anggota' => $validated['addr_anggota'] ?? '-',
            'id_kec' => (int) ($validated['id_kec'] ?? 0),
            'id_kel' => (int) ($validated['id_kel'] ?? 0),
            'email_anggota' => $validated['email_anggota'] ?? '-',
            'telp_anggota' => $validated['telp_anggota'] ?? '-',
            'id_pandulevel' => $validated['id_pandulevel'],
            'id_gudep' => (int) ($validated['id_gudep'] ?? 0),
            'id_pandusku' => (int) ($validated['id_pandusku'] ?? 0),
            'jum_skk' => (int) ($validated['jum_skk'] ?? 0),
            'tahun_masuk' => (int) ($validated['tahun_masuk'] ?? date('Y')),
            'unit_tugas' => $validated['unit_tugas'] ?? '',
            'sertifikasi' => $validated['sertifikasi'] ?? '-',
            'masa_bakti' => $validated['masa_bakti'] ?? '-',
            'id_user' => Auth::id(),
            'tgl_data' => now(),
            'flag_del' => 0,
        ]);

        return response()->json(['status' => 'success', 'message' => 'Data Anggota berhasil ditambahkan.']);
    }

    public function updateAnggota(Request $request, int $id): JsonResponse
    {
        $this->authorizeKwarcab();
        $validated = $request->validate([
            'no_nia' => ['nullable', 'string', 'max:255'],
            'name_anggota' => ['required', 'string', 'max:255'],
            'tempat_lahir' => ['nullable', 'string', 'max:255'],
            'tgl_lahir' => ['nullable', 'date'],
            'jenis_kel' => ['required', 'string', 'in:LAKI-LAKI,PEREMPUAN'],
            'jenis_anggota' => ['required', 'string', 'in:MUDA,DEWASA'],
            'status_aktif' => ['required', 'string', 'in:AKTIF,TIDAK AKTIF'],
            'id_instansi' => ['required', 'integer', 'min:1'],
            'id_kec' => ['nullable', 'integer', 'min:0'],
            'id_kel' => ['nullable', 'integer', 'min:0'],
            'addr_anggota' => ['nullable', 'string', 'max:255'],
            'email_anggota' => ['nullable', 'string', 'max:255'],
            'telp_anggota' => ['nullable', 'string', 'max:255'],
            'id_pandulevel' => ['required', 'integer', 'min:1'],
            'id_gudep' => ['nullable', 'integer', 'min:0'],
            'id_pandusku' => ['nullable', 'integer', 'min:0'],
            'jum_skk' => ['nullable', 'integer', 'min:0'],
            'tahun_masuk' => ['nullable', 'integer', 'min:0'],
            'unit_tugas' => ['nullable', 'string', 'max:255'],
            'sertifikasi' => ['nullable', 'string', 'max:255'],
            'masa_bakti' => ['nullable', 'string', 'max:255'],
            'comt_anggota' => ['nullable', 'string', 'max:255'],
        ]);

        if ($validated['jenis_anggota'] === 'MUDA' && (int) ($validated['id_pandusku'] ?? 0) < 1) {
            throw ValidationException::withMessages([
                'id_pandusku' => 'Tingkat SKU wajib dipilih untuk Anggota Muda.',
            ]);
        }

        $connection = $this->resolveConnection();
        DB::connection($connection)->table('app_md_anggota')
            ->where('id_anggota', $id)
            ->where('flag_del', 0)
            ->update([
                'no_nia' => $validated['no_nia'] ?? '-',
                'name_anggota' => trim($validated['name_anggota']),
                'tempat_lahir' => $validated['tempat_lahir'] ?? 'BOGOR',
                'tgl_lahir' => $validated['tgl_lahir'] ?? '2010-01-01',
                'jenis_kel' => $validated['jenis_kel'],
                'jenis_anggota' => $validated['jenis_anggota'],
                'status_aktif' => $validated['status_aktif'],
                'id_instansi' => $validated['id_instansi'],
                'id_kec' => (int) ($validated['id_kec'] ?? 0),
                'id_kel' => (int) ($validated['id_kel'] ?? 0),
                'addr_anggota' => $validated['addr_anggota'] ?? '-',
                'email_anggota' => $validated['email_anggota'] ?? '-',
                'telp_anggota' => $validated['telp_anggota'] ?? '-',
                'id_pandulevel' => $validated['id_pandulevel'],
                'id_gudep' => (int) ($validated['id_gudep'] ?? 0),
                'id_pandusku' => (int) ($validated['id_pandusku'] ?? 0),
                'jum_skk' => (int) ($validated['jum_skk'] ?? 0),
                'tahun_masuk' => (int) ($validated['tahun_masuk'] ?? date('Y')),
                'unit_tugas' => $validated['unit_tugas'] ?? '',
                'sertifikasi' => $validated['sertifikasi'] ?? '-',
                'masa_bakti' => $validated['masa_bakti'] ?? '-',
                'comt_anggota' => $validated['comt_anggota'] ?? '-',
                'tgl_data' => now(),
            ]);

        return response()->json(['status' => 'success', 'message' => 'Data Anggota berhasil diperbarui.']);
    }

    public function deleteAnggota(int $id): JsonResponse
    {
        $this->authorizeKwarcab();
        $connection = $this->resolveConnection();

        DB::connection($connection)->table('app_md_anggota')
            ->where('id_anggota', $id)
            ->update(['flag_del' => 1, 'tgl_data' => now()]);

        return response()->json(['status' => 'success', 'message' => 'Data Anggota berhasil dihapus.']);
    }

    /**
     * Unduh file Excel (.xlsx) kosong dengan kolom standar Anggota Muda / Anggota Dewasa.
     */
    public function downloadAnggotaTemplate(Request $request, AnggotaExcelService $excelService): BinaryFileResponse
    {
        $this->authorizeKwarcab();

        $jenis = strtoupper((string) $request->input('jenis', 'MUDA'));
        if (! in_array($jenis, ['MUDA', 'DEWASA'], true)) {
            $jenis = 'MUDA';
        }

        $connection = $this->resolveConnection();

        $kwartirs = Schema::connection($connection)->hasTable('app_md_instansi')
            ? DB::connection($connection)
                ->table('app_md_instansi')
                ->where('flag_del', 0)
                ->orderByRaw("CASE WHEN cat_instansi = 'KWARCAB' THEN 0 ELSE 1 END, name_instansi ASC")
                ->pluck('name_instansi')
                ->map(fn (mixed $name): string => trim((string) $name))
                ->filter()
                ->values()
                ->all()
            : [];

        $gudeps = ($jenis === 'MUDA' && Schema::connection($connection)->hasTable('app_md_gudep'))
            ? DB::connection($connection)
                ->table('app_md_gudep')
                ->where('flag_del', 0)
                ->orderBy('name_gudep')
                ->pluck('name_gudep')
                ->map(fn (mixed $name): string => trim((string) $name))
                ->filter()
                ->unique()
                ->values()
                ->all()
            : [];

        $kecamatans = (Schema::connection($connection)->hasTable('app_md_kec') && Schema::connection($connection)->hasTable('app_md_instansi'))
            ? DB::connection($connection)
                ->table('app_md_kec')
                ->where('flag_del', 0)
                ->whereIn('id_kec', function ($q): void {
                    $q->select('id_kec')
                        ->from('app_md_instansi')
                        ->where('flag_del', 0)
                        ->where('id_kec', '>', 0);
                })
                ->orderBy('name_kec')
                ->pluck('name_kec')
                ->map(fn (mixed $name): string => trim((string) $name))
                ->filter()
                ->values()
                ->all()
            : [];

        $kels = (Schema::connection($connection)->hasTable('app_md_kel') && Schema::connection($connection)->hasTable('app_md_instansi'))
            ? DB::connection($connection)
                ->table('app_md_kel')
                ->where('flag_del', 0)
                ->whereIn('id_kec', function ($q): void {
                    $q->select('id_kec')
                        ->from('app_md_instansi')
                        ->where('flag_del', 0)
                        ->where('id_kec', '>', 0);
                })
                ->orderBy('name_kel')
                ->pluck('name_kel')
                ->map(fn (mixed $name): string => trim((string) $name))
                ->filter()
                ->unique()
                ->values()
                ->all()
            : [];

        $skus = ($jenis === 'MUDA' && Schema::connection($connection)->hasTable('app_md_pandusku'))
            ? DB::connection($connection)
                ->table('app_md_pandusku')
                ->where('flag_del', 0)
                ->orderBy('id_pandusku')
                ->pluck('name_pandusku')
                ->map(fn (mixed $name): string => trim((string) $name))
                ->filter()
                ->values()
                ->all()
            : [];

        $levels = [];
        if (Schema::connection($connection)->hasTable('app_md_pandulevel')) {
            $allLevels = DB::connection($connection)
                ->table('app_md_pandulevel')
                ->where('flag_del', 0)
                ->orderBy('id_pandulevel')
                ->get(['name_pandulevel', 'comt_pandulevel']);

            $filteredLevels = $allLevels->filter(
                fn (object $item): bool => strtoupper(trim((string) $item->comt_pandulevel)) === $jenis
            );

            $levels = ($filteredLevels->isNotEmpty() ? $filteredLevels : $allLevels)
                ->pluck('name_pandulevel')
                ->map(fn (mixed $name): string => trim((string) $name))
                ->filter()
                ->values()
                ->all();
        }

        $path = $excelService->generateEmptyTemplate($jenis, [
            'kwartirs' => $kwartirs,
            'gudeps' => $gudeps,
            'levels' => $levels,
            'kecamatans' => $kecamatans,
            'kels' => $kels,
            'skus' => $skus,
        ]);
        $filename = $jenis === 'DEWASA'
            ? 'inputan-anggota-dewasa.xlsx'
            : 'inputan-anggota-muda.xlsx';

        return response()->download($path, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Impor data Anggota Muda atau Anggota Dewasa dari file Excel (.xlsx) atau CSV.
     */
    public function importAnggota(Request $request, AnggotaExcelService $excelService): JsonResponse
    {
        $this->authorizeKwarcab();

        $validated = $request->validate([
            'jenis' => ['required', 'string', 'in:MUDA,DEWASA'],
            'file' => ['required', 'file', 'mimes:xlsx,csv,txt', 'max:5120'],
        ]);

        try {
            $parsed = $excelService->parseUploadedFileWithMeta($request->file('file'));
        } catch (RuntimeException $exception) {
            return response()->json([
                'status' => 'error',
                'message' => $exception->getMessage(),
            ], 422);
        }

        $detectedJenis = $parsed['detected_jenis'];
        $jenis = $validated['jenis'];

        if ($detectedJenis !== null && $detectedJenis !== $jenis) {
            $fileLabel = $detectedJenis === 'DEWASA' ? 'Anggota Dewasa' : 'Anggota Muda';
            $targetLabel = $jenis === 'DEWASA' ? 'Anggota Dewasa' : 'Anggota Muda';

            return response()->json([
                'status' => 'error',
                'message' => "File Excel ini adalah template {$fileLabel}, bukan {$targetLabel}. Silakan unggah di tab {$fileLabel}.",
            ], 422);
        }

        $rows = $parsed['rows'];
        if ($rows === []) {
            return response()->json([
                'status' => 'error',
                'message' => 'File tidak memiliki baris data untuk diimpor.',
            ], 422);
        }

        $connection = $this->resolveConnection();

        $instansiMap = DB::connection($connection)
            ->table('app_md_instansi')
            ->where('flag_del', 0)
            ->get(['id_instansi', 'name_instansi'])
            ->mapWithKeys(fn (object $item): array => [
                strtolower(trim((string) $item->name_instansi)) => (int) $item->id_instansi,
            ]);

        $defaultInstansiId = $instansiMap->first() ?? 2;

        $levelRows = DB::connection($connection)
            ->table('app_md_pandulevel')
            ->where('flag_del', 0)
            ->get(['id_pandulevel', 'name_pandulevel', 'comt_pandulevel']);

        $levelMap = $levelRows->mapWithKeys(fn (object $item): array => [
            strtolower(trim((string) $item->name_pandulevel)) => (int) $item->id_pandulevel,
        ]);

        $defaultLevelId = $levelRows
            ->first(fn (object $item): bool => strtoupper((string) $item->comt_pandulevel) === $jenis)
            ?->id_pandulevel ?? ($jenis === 'DEWASA' ? 6 : 2);

        $gudepMap = DB::connection($connection)
            ->table('app_md_gudep')
            ->where('flag_del', 0)
            ->get(['id_gudep', 'name_gudep'])
            ->mapWithKeys(fn (object $item): array => [
                strtolower(trim((string) $item->name_gudep)) => (int) $item->id_gudep,
            ]);

        $kecMap = Schema::connection($connection)->hasTable('app_md_kec')
            ? DB::connection($connection)
                ->table('app_md_kec')
                ->where('flag_del', 0)
                ->get(['id_kec', 'name_kec'])
                ->mapWithKeys(fn (object $item): array => [
                    strtolower(trim((string) $item->name_kec)) => (int) $item->id_kec,
                ])
            : collect();

        $kelMap = (Schema::connection($connection)->hasTable('app_md_kel') && Schema::connection($connection)->hasTable('app_md_instansi'))
            ? DB::connection($connection)
                ->table('app_md_kel')
                ->where('flag_del', 0)
                ->whereIn('id_kec', function ($q): void {
                    $q->select('id_kec')
                        ->from('app_md_instansi')
                        ->where('flag_del', 0)
                        ->where('id_kec', '>', 0);
                })
                ->get(['id_kel', 'name_kel'])
                ->mapWithKeys(fn (object $item): array => [
                    strtolower(trim((string) $item->name_kel)) => (int) $item->id_kel,
                ])
            : collect();

        $skuMap = Schema::connection($connection)->hasTable('app_md_pandusku')
            ? DB::connection($connection)
                ->table('app_md_pandusku')
                ->where('flag_del', 0)
                ->get(['id_pandusku', 'name_pandusku'])
                ->mapWithKeys(fn (object $item): array => [
                    strtolower(trim((string) $item->name_pandusku)) => (int) $item->id_pandusku,
                ])
            : collect();

        $nextId = ((int) DB::connection($connection)->table('app_md_anggota')->max('id_anggota')) + 1;
        $userId = Auth::id() ?? 0;
        $now = now();
        $currentYear = (int) date('Y');

        $existingNamesMap = DB::connection($connection)
            ->table('app_md_anggota')
            ->where('flag_del', 0)
            ->pluck('name_anggota')
            ->filter(fn (?string $name): bool => trim((string) $name) !== '' && trim((string) $name) !== '-')
            ->mapWithKeys(fn (string $name): array => [
                strtolower(trim($name)) => true,
            ])
            ->all();
        $seenNames = [];

        $records = [];
        $errors = [];

        foreach ($rows as $index => $row) {
            $rowNumber = isset($row['_row_number']) && is_numeric($row['_row_number'])
                ? (int) $row['_row_number']
                : ($index + 2);

            $hasAnyValue = false;
            foreach ($row as $key => $value) {
                if ($key === '_row_number') {
                    continue;
                }
                if (trim((string) $value) !== '') {
                    $hasAnyValue = true;
                    break;
                }
            }

            if (! $hasAnyValue) {
                continue;
            }

            $nama = trim((string) ($row['nama lengkap'] ?? $row['name_anggota'] ?? $row['nama'] ?? ''));

            if ($nama === '') {
                $nama = '-';
            } else {
                $normalizedNama = strtolower($nama);
                if (isset($existingNamesMap[$normalizedNama])) {
                    $errors[] = "Baris Excel {$rowNumber}: Nama \"{$nama}\" sudah ada di database.";

                    continue;
                }
                if (isset($seenNames[$normalizedNama])) {
                    $errors[] = "Baris Excel {$rowNumber}: Nama \"{$nama}\" duplikat di file Excel.";

                    continue;
                }
                $seenNames[$normalizedNama] = true;
            }

            $noNia = trim((string) ($row['nomor anggota'] ?? $row['no_nia'] ?? $row['nia'] ?? '-'));
            if ($noNia === '') {
                $noNia = '-';
            }

            $rawGender = strtoupper(trim((string) ($row['jenis kelamin'] ?? $row['jenis_kel'] ?? 'LAKI-LAKI')));
            $jenisKel = in_array($rawGender, ['P', 'PEREMPUAN', 'WANITA'], true) ? 'PEREMPUAN' : 'LAKI-LAKI';

            $tempatLahir = trim((string) ($row['tempat lahir'] ?? $row['tempat_lahir'] ?? 'BOGOR'));
            if ($tempatLahir === '') {
                $tempatLahir = 'BOGOR';
            }

            $rawDate = $row['tanggal lahir'] ?? $row['tgl lahir'] ?? $row['tgl_lahir'] ?? '';
            $tglLahir = $excelService->normalizeDate($rawDate);

            $rawKec = trim((string) ($row['kecamatan'] ?? $row['id_kec'] ?? ''));
            $kecId = 0;
            if ($rawKec !== '') {
                $kecId = is_numeric($rawKec) ? (int) $rawKec : ($kecMap[strtolower($rawKec)] ?? 0);
            }

            $rawKel = trim((string) ($row['desa / kelurahan'] ?? $row['desa'] ?? $row['kelurahan'] ?? $row['id_kel'] ?? ''));
            $kelId = 0;
            if ($rawKel !== '') {
                $kelId = is_numeric($rawKel) ? (int) $rawKel : ($kelMap[strtolower($rawKel)] ?? 0);
            }

            $rawKwartir = trim((string) ($row['kwartir'] ?? $row['id_instansi'] ?? ''));
            $instansiId = $defaultInstansiId;
            if ($rawKwartir !== '') {
                if (is_numeric($rawKwartir)) {
                    $instansiId = (int) $rawKwartir;
                } else {
                    $instansiId = $instansiMap[strtolower($rawKwartir)] ?? $defaultInstansiId;
                }
            }

            $unitTugas = trim((string) ($row['unit tugas'] ?? $row['gudep'] ?? $row['gudep / unit tugas'] ?? $row['unit_tugas'] ?? ''));
            $gudepId = ($jenis === 'MUDA' && $unitTugas !== '') ? ($gudepMap[strtolower($unitTugas)] ?? 0) : 0;

            $rawStatus = strtoupper(trim((string) ($row['status'] ?? $row['status_aktif'] ?? 'AKTIF')));
            $statusAktif = $rawStatus === 'TIDAK AKTIF' ? 'TIDAK AKTIF' : 'AKTIF';

            $rawGol = trim((string) ($row['jenjang'] ?? $row['gol/kategori'] ?? $row['golongan'] ?? $row['id_pandulevel'] ?? ''));
            $levelId = (int) $defaultLevelId;
            if ($rawGol !== '') {
                if (is_numeric($rawGol)) {
                    $levelId = (int) $rawGol;
                } else {
                    $levelId = $levelMap[strtolower($rawGol)] ?? (int) $defaultLevelId;
                }
            }

            $rawSku = trim((string) ($row['tingkat sku'] ?? $row['id_pandusku'] ?? ''));
            $skuId = 0;
            if ($rawSku !== '') {
                $skuId = is_numeric($rawSku) ? (int) $rawSku : ($skuMap[strtolower($rawSku)] ?? 0);
            }

            $rawTahunMasuk = trim((string) ($row['tahun masuk'] ?? $row['tahun_masuk'] ?? ''));
            $tahunMasuk = is_numeric($rawTahunMasuk) ? (int) $rawTahunMasuk : $currentYear;

            $rawJumSkk = trim((string) ($row['jumlah skk'] ?? $row['jum_skk'] ?? ''));
            $jumSkk = is_numeric($rawJumSkk) ? max(0, (int) $rawJumSkk) : 0;

            $alamat = trim((string) ($row['alamat'] ?? $row['addr_anggota'] ?? '-'));
            $email = trim((string) ($row['email'] ?? $row['email_anggota'] ?? '-'));
            $telpon = trim((string) ($row['telpon'] ?? $row['telepon'] ?? $row['telp_anggota'] ?? '-'));
            $masaBakti = trim((string) ($row['masa bakti'] ?? $row['masa_bakti'] ?? '-'));
            $sertifikasi = trim((string) ($row['pendidikan kepramukaan'] ?? $row['sertifikasi'] ?? '-'));
            $keterangan = trim((string) ($row['keterangan'] ?? $row['comt_anggota'] ?? '-'));

            $records[] = [
                'id_anggota' => $nextId++,
                'no_nia' => $noNia,
                'name_anggota' => $nama,
                'tempat_lahir' => $tempatLahir,
                'tgl_lahir' => $tglLahir,
                'jenis_kel' => $jenisKel,
                'jenis_anggota' => $jenis,
                'status_aktif' => $statusAktif,
                'id_instansi' => $instansiId,
                'comt_anggota' => $keterangan !== '' ? $keterangan : '-',
                'addr_anggota' => $alamat !== '' ? $alamat : '-',
                'id_kec' => $kecId,
                'id_kel' => $kelId,
                'email_anggota' => $email !== '' ? $email : '-',
                'telp_anggota' => $telpon !== '' ? $telpon : '-',
                'id_pandulevel' => $levelId,
                'id_gudep' => $gudepId,
                'id_pandusku' => $skuId,
                'jum_skk' => $jumSkk,
                'tahun_masuk' => $tahunMasuk,
                'unit_tugas' => $unitTugas,
                'sertifikasi' => $sertifikasi !== '' ? $sertifikasi : '-',
                'masa_bakti' => $masaBakti !== '' ? $masaBakti : '-',
                'id_user' => $userId,
                'tgl_data' => $now,
                'flag_del' => 0,
            ];
        }

        if ($errors !== []) {
            $errorRowsCount = count($errors);

            return response()->json([
                'status' => 'error',
                'message' => "Gagal impor: terdapat {$errorRowsCount} baris dengan nama yang sudah terdaftar atau duplikat.",
                'errors' => array_slice($errors, 0, 25),
            ], 422);
        }

        if ($records === []) {
            return response()->json([
                'status' => 'error',
                'message' => 'Tidak ada baris valid yang dapat diimpor.',
                'errors' => array_slice($errors, 0, 25),
            ], 422);
        }

        DB::connection($connection)->transaction(function () use ($connection, $records): void {
            foreach (array_chunk($records, 250) as $chunk) {
                DB::connection($connection)->table('app_md_anggota')->insert($chunk);
            }
        });

        $importedCount = count($records);
        $skippedCount = count($errors);
        $label = $jenis === 'DEWASA' ? 'Anggota Dewasa' : 'Anggota Muda';
        $message = "{$importedCount} data {$label} berhasil diimpor.";
        if ($skippedCount > 0) {
            $message .= " ({$skippedCount} baris dilewati)";
        }

        return response()->json([
            'status' => 'success',
            'message' => $message,
            'imported' => $importedCount,
            'skipped' => $skippedCount,
            'errors' => array_slice($errors, 0, 5),
        ]);
    }

    /**
     * Kumpulkan statistik real-time untuk tab INFORMASI & Sidebar Rekapitulasi.
     *
     * @return array<string, mixed>
     */
    private function buildOverviewSummary(string $connection, ?int $wilayahId = null): array
    {
        $hasInstansi = Schema::connection($connection)->hasTable('app_md_instansi');
        $hasGudep = Schema::connection($connection)->hasTable('app_md_gudep');
        $hasAnggota = Schema::connection($connection)->hasTable('app_md_anggota');

        $kwarranQuery = $hasInstansi
            ? DB::connection($connection)->table('app_md_instansi')->where('flag_del', 0)->where('cat_instansi', 'KWARRAN')
            : null;
        if ($kwarranQuery && $wilayahId) {
            $kwarranQuery->where('id_panduwil', $wilayahId);
        }

        $totalKwarran = $kwarranQuery ? (clone $kwarranQuery)->count() : 0;
        $kwarranAktif = $kwarranQuery ? (clone $kwarranQuery)->where('status_aktif', 'AKTIF')->count() : 0;
        $kwarranTidakAktif = max(0, $totalKwarran - $kwarranAktif);

        $gudepBase = $hasGudep
            ? DB::connection($connection)
                ->table('app_md_gudep as g')
                ->leftJoin('app_md_instansi as i', 'g.id_instansi', '=', 'i.id_instansi')
                ->where('g.flag_del', 0)
            : null;
        if ($gudepBase && $wilayahId) {
            $gudepBase->where('i.id_panduwil', $wilayahId);
        }

        $totalGudep = $gudepBase ? (clone $gudepBase)->count() : 0;
        $gudepAktif = $gudepBase ? (clone $gudepBase)->where('g.st_aktif', 'AKTIF')->count() : 0;
        $gudepTidakAktif = max(0, $totalGudep - $gudepAktif);

        $anggotaRows = $hasAnggota
            ? DB::connection($connection)
                ->table('app_md_anggota as a')
                ->leftJoin('app_md_instansi as i', 'a.id_instansi', '=', 'i.id_instansi')
                ->where('a.flag_del', 0)
                ->when($wilayahId, fn ($q) => $q->where('i.id_panduwil', $wilayahId))
                ->get(['a.jenis_anggota', 'a.jenis_kel', 'a.status_aktif', 'a.id_pandulevel'])
            : collect();

        $totalAnggota = $anggotaRows->count();
        $anggotaAktif = $anggotaRows->filter(fn (object $r): bool => strtoupper((string) $r->status_aktif) === 'AKTIF')->count();
        $anggotaTidakAktif = max(0, $totalAnggota - $anggotaAktif);

        $muda = $anggotaRows->filter(fn (object $r): bool => strtoupper((string) $r->jenis_anggota) === 'MUDA');
        $dewasa = $anggotaRows->filter(fn (object $r): bool => strtoupper((string) $r->jenis_anggota) === 'DEWASA');

        $countGender = fn ($col, string $prefix): int => $col->filter(fn (object $r): bool => str_starts_with(strtoupper((string) $r->jenis_kel), $prefix))->count();

        $pct = fn (int $part, int $whole): float => $whole > 0 ? round(($part / $whole) * 100, 2) : 0.0;

        $countLevel = fn (int $levelId): int => $anggotaRows->where('id_pandulevel', $levelId)->count();

        $mudaTotal = $muda->count();
        $dewasaTotal = $dewasa->count();

        $wilayahGroups = [];
        if ($hasInstansi && $hasGudep) {
            $anggotaByInstansi = $hasAnggota
                ? DB::connection($connection)
                    ->table('app_md_anggota')
                    ->where('flag_del', 0)
                    ->groupBy('id_instansi')
                    ->selectRaw("id_instansi, COUNT(*) as total_anggota, SUM(CASE WHEN UPPER(COALESCE(jenis_anggota, '')) = 'MUDA' THEN 1 ELSE 0 END) as angmuda, SUM(CASE WHEN UPPER(COALESCE(jenis_anggota, '')) = 'DEWASA' THEN 1 ELSE 0 END) as angwasa")
                    ->get()
                    ->keyBy('id_instansi')
                : collect();

            $wilayahList = DB::connection($connection)
                ->table('app_md_instansi as i')
                ->leftJoin('app_md_gudep as g', function ($join): void {
                    $join->on('g.id_instansi', '=', 'i.id_instansi')->where('g.flag_del', '=', 0);
                })
                ->where('i.flag_del', 0)
                ->where('i.cat_instansi', 'KWARRAN')
                ->groupBy('i.id_instansi', 'i.name_instansi', 'i.id_panduwil', 'i.status_aktif')
                ->selectRaw("i.id_instansi, i.name_instansi, i.id_panduwil, i.status_aktif, COUNT(g.id_gudep) as total_gudep, SUM(CASE WHEN UPPER(COALESCE(g.st_aktif, '')) = 'AKTIF' THEN 1 ELSE 0 END) as gudep_aktif")
                ->orderBy('i.id_panduwil')
                ->orderBy('i.name_instansi')
                ->get()
                ->map(function (object $row) use ($anggotaByInstansi): array {
                    $totalGudep = (int) $row->total_gudep;
                    $gudepAktif = (int) $row->gudep_aktif;
                    $anggotaStat = $anggotaByInstansi->get($row->id_instansi);

                    return [
                        'id_instansi' => (int) $row->id_instansi,
                        'name_instansi' => (string) $row->name_instansi,
                        'id_panduwil' => (int) $row->id_panduwil,
                        'status_aktif' => (string) $row->status_aktif,
                        'total_gudep' => $totalGudep,
                        'gudep_aktif' => $gudepAktif,
                        'gudep_tidak_aktif' => max(0, $totalGudep - $gudepAktif),
                        'total_anggota' => $anggotaStat ? (int) $anggotaStat->total_anggota : 0,
                        'angmuda' => $anggotaStat ? (int) $anggotaStat->angmuda : 0,
                        'angwasa' => $anggotaStat ? (int) $anggotaStat->angwasa : 0,
                    ];
                })
                ->groupBy('id_panduwil');

            foreach ([1, 2, 3, 4] as $wId) {
                $items = $wilayahList->get($wId, collect());
                $wGudepTotal = (int) $items->sum('total_gudep');
                $wGudepAktif = (int) $items->sum('gudep_aktif');

                $wilayahGroups[] = [
                    'id_panduwil' => $wId,
                    'label' => 'WILAYAH #'.$wId,
                    'kwarran_count' => $items->count(),
                    'gudep_total' => $wGudepTotal,
                    'gudep_aktif' => $wGudepAktif,
                    'gudep_tidak_aktif' => max(0, $wGudepTotal - $wGudepAktif),
                    'gudep_aktif_pct' => $pct($wGudepAktif, $wGudepTotal),
                    'total_anggota' => (int) $items->sum('total_anggota'),
                    'angmuda' => (int) $items->sum('angmuda'),
                    'angwasa' => (int) $items->sum('angwasa'),
                    'kwarrans' => $items->values()->all(),
                ];
            }
        }

        return [
            'total_kwarran' => $totalKwarran,
            'kwarran_aktif' => $kwarranAktif,
            'kwarran_tidak_aktif' => $kwarranTidakAktif,
            'kwarran_aktif_pct' => $pct($kwarranAktif, $totalKwarran),
            'total_gudep' => $totalGudep,
            'gudep_aktif' => $gudepAktif,
            'gudep_tidak_aktif' => $gudepTidakAktif,
            'gudep_aktif_pct' => $pct($gudepAktif, $totalGudep),
            'gudep_tidak_aktif_pct' => $pct($gudepTidakAktif, $totalGudep),
            'total_anggota' => $totalAnggota,
            'anggota_aktif' => $anggotaAktif,
            'anggota_tidak_aktif' => $anggotaTidakAktif,
            'anggota_aktif_pct' => $pct($anggotaAktif, $totalAnggota),
            'laki_total' => $countGender($anggotaRows, 'L'),
            'perempuan_total' => $countGender($anggotaRows, 'P'),
            'laki_muda' => $countGender($muda, 'L'),
            'perempuan_muda' => $countGender($muda, 'P'),
            'laki_dewasa' => $countGender($dewasa, 'L'),
            'perempuan_dewasa' => $countGender($dewasa, 'P'),
            'muda_total' => $mudaTotal,
            'dewasa_total' => $dewasaTotal,
            'jenjang_muda' => [
                ['label' => 'Pramuka Siaga', 'count' => $countLevel(1), 'pct' => $pct($countLevel(1), $mudaTotal), 'color' => '#E14D3B'],
                ['label' => 'Pramuka Penggalang', 'count' => $countLevel(2), 'pct' => $pct($countLevel(2), $mudaTotal), 'color' => '#268BD2'],
                ['label' => 'Pramuka Penegak', 'count' => $countLevel(3), 'pct' => $pct($countLevel(3), $mudaTotal), 'color' => '#B8B8B8'],
                ['label' => 'Pramuka Pandega', 'count' => $countLevel(4), 'pct' => $pct($countLevel(4), $mudaTotal), 'color' => '#3AAFA9'],
            ],
            'kategori_dewasa' => [
                ['label' => 'Andalan', 'count' => $countLevel(5), 'pct' => $pct($countLevel(5), $dewasaTotal), 'color' => '#A8D0DB'],
                ['label' => 'Pembina', 'count' => $countLevel(6), 'pct' => $pct($countLevel(6), $dewasaTotal), 'color' => '#B78876'],
                ['label' => 'Pelatih', 'count' => $countLevel(7), 'pct' => $pct($countLevel(7), $dewasaTotal), 'color' => '#8E44AD'],
                ['label' => 'Mabi', 'count' => $countLevel(8), 'pct' => $pct($countLevel(8), $dewasaTotal), 'color' => '#EAD896'],
            ],
            'wilayah_groups' => $wilayahGroups,
        ];
    }

    private function authorizeKwarcab(): void
    {
        if (! Auth::check() || Auth::user()->role !== 'kwarcab') {
            abort(403, 'Akses khusus Admin Kwarcab.');
        }
    }

    private function resolveAnggotaOrFail(
        string $connection,
        int $anggotaId,
        bool $requireDewasa = false,
        ?string $pengurusTable = null,
        ?string $pengurusPk = null,
        int $exceptPengurusId = 0
    ): object {
        $anggota = DB::connection($connection)
            ->table('app_md_anggota')
            ->where('id_anggota', $anggotaId)
            ->where('flag_del', 0)
            ->first(['id_anggota', 'no_nia', 'name_anggota', 'jenis_anggota']);

        if (! $anggota) {
            throw ValidationException::withMessages([
                'id_anggota' => ['Pengurus wajib dipilih dari data anggota yang terdaftar.'],
            ]);
        }

        if ($requireDewasa && strtoupper((string) ($anggota->jenis_anggota ?? '')) !== 'DEWASA') {
            throw ValidationException::withMessages([
                'id_anggota' => ['Pengurus Kwartir wajib dipilih dari Anggota Dewasa.'],
            ]);
        }

        if ($pengurusTable && $pengurusPk && Schema::connection($connection)->hasColumn($pengurusTable, 'id_anggota')) {
            $alreadyExists = DB::connection($connection)
                ->table($pengurusTable)
                ->where('flag_del', 0)
                ->where('id_anggota', $anggotaId)
                ->when($exceptPengurusId > 0, fn ($q) => $q->where($pengurusPk, '!=', $exceptPengurusId))
                ->exists();

            if ($alreadyExists) {
                throw ValidationException::withMessages([
                    'id_anggota' => ['Anggota tersebut sudah terdaftar pada daftar pengurus ini.'],
                ]);
            }
        }

        return $anggota;
    }

    /**
     * @param  array<string, mixed>  $validated
     * @param  array<int, string>  $columns
     * @return array<string, mixed>
     */
    private function extractMediaAndFoto(Request $request, array $validated, array $columns, string $folder, bool $isCreate = false): array
    {
        $extra = [];
        foreach (['media_fb', 'media_ig', 'media_yt', 'media_x', 'media_tiktok'] as $mediaCol) {
            if (in_array($mediaCol, $columns, true)) {
                if (array_key_exists($mediaCol, $validated)) {
                    $val = trim((string) ($validated[$mediaCol] ?? ''));
                    $extra[$mediaCol] = $val !== '' ? $val : '-';
                } elseif ($isCreate) {
                    $extra[$mediaCol] = '-';
                }
            }
        }

        if ($request->hasFile('foto') && in_array('foto', $columns, true)) {
            $extra['foto'] = $request->file('foto')->store($folder, 'public');
        }

        return $extra;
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
