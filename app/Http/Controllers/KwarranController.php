<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class KwarranController extends Controller
{
    public function storeKwartir(Request $request): JsonResponse
    {
        [$connection, $instansi] = $this->authorizeKwarran();

        $validated = $request->validate([
            'name_instansi' => ['required', 'string', 'max:255'],
            'addr_instansi' => ['nullable', 'string', 'max:255'],
            'telp_instansi' => ['nullable', 'string', 'max:255'],
            'mail_instansi' => ['nullable', 'string', 'max:255'],
            'status_aktif' => ['required', 'string', 'in:AKTIF,TIDAK AKTIF'],
            'media_fb' => ['nullable', 'string', 'max:255'],
            'media_ig' => ['nullable', 'string', 'max:255'],
            'media_yt' => ['nullable', 'string', 'max:255'],
            'media_x' => ['nullable', 'string', 'max:255'],
            'media_tiktok' => ['nullable', 'string', 'max:255'],
            'foto' => ['nullable', 'file', 'mimes:bmp,png,jpg,jpeg,webp', 'max:2048'],
        ]);

        $columns = Schema::connection($connection)->getColumnListing('app_md_instansi');
        $nextId = ((int) DB::connection($connection)->table('app_md_instansi')->max('id_instansi')) + 1;

        $insertData = array_merge([
            'id_instansi' => $nextId,
            'name_instansi' => strtoupper(trim($validated['name_instansi'])),
            'comt_instansi' => '-',
            'cat_instansi' => 'KWARRAN',
            'id_panduwil' => $instansi->id_panduwil ?? 1,
            'addr_instansi' => $validated['addr_instansi'] ?? '-',
            'id_kec' => $instansi->id_kec ?? 0,
            'telp_instansi' => $validated['telp_instansi'] ?? '-',
            'mail_instansi' => $validated['mail_instansi'] ?? '-',
            'masabakti_start' => 2025,
            'masabakti_end' => 2030,
            'no_sk' => '-',
            'tgl_sk' => now(),
            'status_aktif' => $validated['status_aktif'],
            'gps_lat' => '',
            'gps_long' => '',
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
        $fresh = DB::connection($connection)->table('app_md_instansi')->where('id_instansi', $nextId)->first();

        return response()->json([
            'status' => 'success',
            'message' => 'Data Kwartir berhasil ditambahkan.',
            'data' => $fresh,
        ]);
    }

    public function updateKwartir(Request $request, ?int $id = null): JsonResponse
    {
        [$connection, $instansi] = $this->authorizeKwarran();
        $targetId = $id ?: (int) $instansi->id_instansi;

        $validated = $request->validate([
            'name_instansi' => ['required', 'string', 'max:255'],
            'addr_instansi' => ['nullable', 'string', 'max:255'],
            'telp_instansi' => ['nullable', 'string', 'max:255'],
            'mail_instansi' => ['nullable', 'string', 'max:255'],
            'status_aktif' => ['required', 'string', 'in:AKTIF,TIDAK AKTIF'],
            'media_fb' => ['nullable', 'string', 'max:255'],
            'media_ig' => ['nullable', 'string', 'max:255'],
            'media_yt' => ['nullable', 'string', 'max:255'],
            'media_x' => ['nullable', 'string', 'max:255'],
            'media_tiktok' => ['nullable', 'string', 'max:255'],
            'foto' => ['nullable', 'file', 'mimes:bmp,png,jpg,jpeg,webp', 'max:2048'],
        ]);

        $columns = Schema::connection($connection)->getColumnListing('app_md_instansi');
        $updateData = array_merge([
            'name_instansi' => strtoupper(trim($validated['name_instansi'])),
            'addr_instansi' => $validated['addr_instansi'] ?? '-',
            'telp_instansi' => $validated['telp_instansi'] ?? '-',
            'mail_instansi' => $validated['mail_instansi'] ?? '-',
            'status_aktif' => $validated['status_aktif'],
            'tgl_data' => now(),
        ], $this->extractMediaAndFoto($request, $validated, $columns, 'kwartir'));

        DB::connection($connection)->table('app_md_instansi')
            ->where('id_instansi', $targetId)
            ->where('flag_del', 0)
            ->update($updateData);

        $fresh = DB::connection($connection)->table('app_md_instansi')
            ->where('id_instansi', $targetId)
            ->first();

        return response()->json([
            'status' => 'success',
            'message' => 'Data Kwartir berhasil diperbarui.',
            'data' => $fresh,
        ]);
    }

    public function deleteKwartir(int $id): JsonResponse
    {
        [$connection, $instansi] = $this->authorizeKwarran();

        if ($id === (int) $instansi->id_instansi) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data Kwartir utama akun ini tidak dapat dihapus.',
            ], 422);
        }

        DB::connection($connection)->table('app_md_instansi')
            ->where('id_instansi', $id)
            ->where('flag_del', 0)
            ->update(['flag_del' => 1, 'tgl_data' => now()]);

        return response()->json(['status' => 'success', 'message' => 'Data Kwartir berhasil dihapus.']);
    }

    public function getGudeps(): JsonResponse
    {
        [$connection, $instansi] = $this->authorizeKwarran();

        if (! Schema::connection($connection)->hasTable('app_md_gudep')) {
            return response()->json(['status' => 'success', 'data' => []]);
        }

        $columns = Schema::connection($connection)->getColumnListing('app_md_gudep');
        $selects = [
            'g.id_gudep',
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
            'j.name_gudepjenjang as jenjang',
        ];
        foreach (['media_fb', 'media_ig', 'media_yt', 'media_x', 'media_tiktok', 'foto'] as $col) {
            if (in_array($col, $columns, true)) {
                $selects[] = "g.{$col}";
            }
        }

        $rawItems = DB::connection($connection)
            ->table('app_md_gudep as g')
            ->leftJoin('app_md_gudepjenjang as j', 'g.id_gudepjenjang', '=', 'j.id_gudepjenjang')
            ->where('g.flag_del', 0)
            ->where('g.id_instansi', $instansi->id_instansi)
            ->orderBy('g.name_gudep')
            ->get($selects);

        $items = $this->attachGudepPembinaPelatihCounts($connection, $rawItems)
            ->map(function (object $item) use ($instansi): array {
                return [
                    'id' => (int) $item->id_gudep,
                    'id_gudepjenjang' => (string) ($item->id_gudepjenjang ?? '1'),
                    'gudep' => (string) ($item->name_gudep ?? '-'),
                    'no_pa' => ($item->no_gudep_pa && $item->no_gudep_pa !== '0') ? (string) $item->no_gudep_pa : '0',
                    'no_pi' => ($item->no_gudep_pi && $item->no_gudep_pi !== '0') ? (string) $item->no_gudep_pi : '0',
                    'pangkalan' => (string) ($item->st_pangkalan ?? '-'),
                    'jenjang' => (string) ($item->jenjang ?? 'Lainnya'),
                    'desa' => ($item->str_desa && $item->str_desa !== '-') ? (string) $item->str_desa : '-',
                    'kecamatan' => ($item->str_kec && $item->str_kec !== '-') ? (string) $item->str_kec : strtoupper((string) $instansi->name_instansi),
                    'gudep_addr' => (string) ($item->gudep_addr ?? '-'),
                    'status' => strtoupper((string) ($item->st_aktif ?? 'TIDAK AKTIF')),
                    'pembina' => (int) ($item->jum_pembina ?? 0),
                    'pelatih' => (int) ($item->jum_pelatih ?? 0),
                    'lat' => is_numeric($item->gps_lat) ? (float) $item->gps_lat : null,
                    'lng' => is_numeric($item->gps_long) ? (float) $item->gps_long : null,
                    'media_fb' => (string) ($item->media_fb ?? '-'),
                    'media_ig' => (string) ($item->media_ig ?? '-'),
                    'media_yt' => (string) ($item->media_yt ?? '-'),
                    'media_x' => (string) ($item->media_x ?? '-'),
                    'media_tiktok' => (string) ($item->media_tiktok ?? '-'),
                    'foto' => (string) ($item->foto ?? ''),
                ];
            });

        return response()->json([
            'status' => 'success',
            'data' => $items,
        ]);
    }

    public function storeGudep(Request $request): JsonResponse
    {
        [$connection, $instansi] = $this->authorizeKwarran();

        $validated = $request->validate([
            'name_gudep' => ['required', 'string', 'max:255'],
            'no_gudep_pa' => ['nullable', 'string', 'max:255'],
            'no_gudep_pi' => ['nullable', 'string', 'max:255'],
            'id_gudepjenjang' => ['required', 'integer', 'min:1'],
            'st_pangkalan' => ['required', 'string', 'max:255'],
            'st_aktif' => ['required', 'string', 'in:AKTIF,TIDAK AKTIF'],
            'str_kec' => ['nullable', 'string', 'max:255'],
            'str_desa' => ['nullable', 'string', 'max:255'],
            'gudep_addr' => ['nullable', 'string', 'max:255'],
            'jum_pembina' => ['nullable', 'integer', 'min:0'],
            'jum_pelatih' => ['nullable', 'integer', 'min:0'],
            'media_fb' => ['nullable', 'string', 'max:255'],
            'media_ig' => ['nullable', 'string', 'max:255'],
            'media_yt' => ['nullable', 'string', 'max:255'],
            'media_x' => ['nullable', 'string', 'max:255'],
            'media_tiktok' => ['nullable', 'string', 'max:255'],
            'foto' => ['nullable', 'file', 'mimes:bmp,png,jpg,jpeg,webp', 'max:2048'],
        ]);

        $columns = Schema::connection($connection)->getColumnListing('app_md_gudep');
        $nextId = ((int) DB::connection($connection)->table('app_md_gudep')->max('id_gudep')) + 1;

        $insertData = array_merge([
            'id_gudep' => $nextId,
            'id_instansi' => $instansi->id_instansi,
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
            'gps_lat' => '',
            'gps_long' => '',
            'jum_pembina' => (int) ($validated['jum_pembina'] ?? 0),
            'jum_pelatih' => (int) ($validated['jum_pelatih'] ?? 0),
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
        [$connection, $instansi] = $this->authorizeKwarran();

        $this->ensureGudepOwnedByKwarran($connection, $id, (int) $instansi->id_instansi);

        $validated = $request->validate([
            'name_gudep' => ['required', 'string', 'max:255'],
            'no_gudep_pa' => ['nullable', 'string', 'max:255'],
            'no_gudep_pi' => ['nullable', 'string', 'max:255'],
            'id_gudepjenjang' => ['required', 'integer', 'min:1'],
            'st_pangkalan' => ['required', 'string', 'max:255'],
            'st_aktif' => ['required', 'string', 'in:AKTIF,TIDAK AKTIF'],
            'str_kec' => ['nullable', 'string', 'max:255'],
            'str_desa' => ['nullable', 'string', 'max:255'],
            'gudep_addr' => ['nullable', 'string', 'max:255'],
            'jum_pembina' => ['nullable', 'integer', 'min:0'],
            'jum_pelatih' => ['nullable', 'integer', 'min:0'],
            'media_fb' => ['nullable', 'string', 'max:255'],
            'media_ig' => ['nullable', 'string', 'max:255'],
            'media_yt' => ['nullable', 'string', 'max:255'],
            'media_x' => ['nullable', 'string', 'max:255'],
            'media_tiktok' => ['nullable', 'string', 'max:255'],
            'foto' => ['nullable', 'file', 'mimes:bmp,png,jpg,jpeg,webp', 'max:2048'],
        ]);

        $columns = Schema::connection($connection)->getColumnListing('app_md_gudep');
        $updateData = array_merge([
            'name_gudep' => strtoupper(trim($validated['name_gudep'])),
            'no_gudep_pa' => $validated['no_gudep_pa'] ?? '0',
            'no_gudep_pi' => $validated['no_gudep_pi'] ?? '0',
            'id_gudepjenjang' => $validated['id_gudepjenjang'],
            'st_pangkalan' => strtoupper(trim($validated['st_pangkalan'])),
            'st_aktif' => $validated['st_aktif'],
            'str_kec' => strtoupper(trim((string) ($validated['str_kec'] ?? '-'))),
            'str_desa' => strtoupper(trim((string) ($validated['str_desa'] ?? '-'))),
            'gudep_addr' => $validated['gudep_addr'] ?? '-',
            'jum_pembina' => (int) ($validated['jum_pembina'] ?? 0),
            'jum_pelatih' => (int) ($validated['jum_pelatih'] ?? 0),
            'tgl_data' => now(),
        ], $this->extractMediaAndFoto($request, $validated, $columns, 'gudep'));

        DB::connection($connection)->table('app_md_gudep')
            ->where('id_gudep', $id)
            ->where('id_instansi', $instansi->id_instansi)
            ->where('flag_del', 0)
            ->update($updateData);

        return response()->json(['status' => 'success', 'message' => 'Data Gudep berhasil diperbarui.']);
    }

    public function deleteGudep(int $id): JsonResponse
    {
        [$connection, $instansi] = $this->authorizeKwarran();

        $this->ensureGudepOwnedByKwarran($connection, $id, (int) $instansi->id_instansi);

        DB::connection($connection)->table('app_md_gudep')
            ->where('id_gudep', $id)
            ->where('id_instansi', $instansi->id_instansi)
            ->update(['flag_del' => 1, 'tgl_data' => now()]);

        return response()->json(['status' => 'success', 'message' => 'Data Gudep berhasil dihapus.']);
    }

    public function getAnggotaOptions(Request $request): JsonResponse
    {
        [$connection] = $this->authorizeKwarran();

        if (! Schema::connection($connection)->hasTable('app_md_anggota')) {
            return response()->json(['status' => 'success', 'data' => []]);
        }

        $query = DB::connection($connection)
            ->table('app_md_anggota as a')
            ->where('a.flag_del', 0);

        $jenis = strtoupper((string) $request->input('jenis', 'ALL'));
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

        if ($request->filled('search')) {
            $term = '%'.trim((string) $request->search).'%';
            $query->where(function ($q) use ($term): void {
                $q->where('a.name_anggota', 'like', $term)
                    ->orWhere('a.no_nia', 'like', $term);
            });
        }

        $items = $query
            ->orderBy('a.name_anggota')
            ->limit(1000)
            ->get([
                'a.id_anggota',
                'a.no_nia',
                'a.name_anggota',
                'a.jenis_anggota',
            ]);

        return response()->json([
            'status' => 'success',
            'data' => $items,
        ]);
    }

    public function getPengurusKwartir(): JsonResponse
    {
        [$connection, $instansi] = $this->authorizeKwarran();

        if (! Schema::connection($connection)->hasTable('app_md_kwartirsdm')) {
            return response()->json(['status' => 'success', 'data' => []]);
        }

        $columns = Schema::connection($connection)->getColumnListing('app_md_kwartirsdm');
        $selects = [
            's.id_kwartirsdm as id',
            's.id_pandujab',
            'p.name_pandujab as jabatan',
            's.no_nia as nia',
            's.name_kwartirsdm as nama',
            's.order_kwartirsdm as urutan',
        ];
        if (in_array('id_anggota', $columns, true)) {
            $selects[] = 's.id_anggota';
        }
        if (in_array('foto', $columns, true)) {
            $selects[] = 's.foto';
        }

        $items = DB::connection($connection)
            ->table('app_md_kwartirsdm as s')
            ->leftJoin('app_md_pandujab as p', 's.id_pandujab', '=', 'p.id_pandujab')
            ->where('s.flag_del', 0)
            ->where('s.id_instansi', $instansi->id_instansi)
            ->orderBy('s.order_kwartirsdm')
            ->get($selects)
            ->map(function (object $row) use ($instansi): array {
                return [
                    'id' => (int) $row->id,
                    'id_pandujab' => (string) ($row->id_pandujab ?? ''),
                    'id_anggota' => $row->id_anggota ?? null,
                    'kwartir' => (string) $instansi->name_instansi,
                    'jabatan' => (string) ($row->jabatan ?: 'PENGURUS KWARRAN'),
                    'nia' => ($row->nia !== null && $row->nia !== '') ? (string) $row->nia : '0',
                    'nama' => (string) ($row->nama ?? '-'),
                    'urutan' => (int) ($row->urutan ?? 0),
                    'foto' => (string) ($row->foto ?? ''),
                ];
            });

        return response()->json([
            'status' => 'success',
            'data' => $items,
        ]);
    }

    public function storePengurusKwartir(Request $request): JsonResponse
    {
        [$connection, $instansi] = $this->authorizeKwarran();

        $validated = $request->validate([
            'id_anggota' => ['required', 'integer', 'min:1'],
            'id_pandujab' => ['required', 'string', 'max:255'],
            'order_kwartirsdm' => ['nullable', 'integer', 'min:0'],
            'foto' => ['nullable', 'file', 'mimes:bmp,png,jpg,jpeg,webp', 'max:2048'],
        ]);

        $anggota = $this->resolveAnggotaOrFail($connection, (int) $validated['id_anggota'], true, 'app_md_kwartirsdm', 'id_kwartirsdm');
        $columns = Schema::connection($connection)->getColumnListing('app_md_kwartirsdm');
        $nextId = ((int) DB::connection($connection)->table('app_md_kwartirsdm')->max('id_kwartirsdm')) + 1;
        $nia = trim((string) ($anggota->no_nia ?? ''));

        $insertData = [
            'id_kwartirsdm' => $nextId,
            'id_instansi' => $instansi->id_instansi,
            'id_pandujab' => $validated['id_pandujab'],
            'no_nia' => $nia !== '' ? $nia : '0',
            'name_kwartirsdm' => trim((string) $anggota->name_anggota),
            'order_kwartirsdm' => (int) ($validated['order_kwartirsdm'] ?? 0),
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
        [$connection, $instansi] = $this->authorizeKwarran();

        $existing = DB::connection($connection)
            ->table('app_md_kwartirsdm')
            ->where('id_kwartirsdm', $id)
            ->where('id_instansi', $instansi->id_instansi)
            ->where('flag_del', 0)
            ->first();

        if (! $existing) {
            abort(404, 'Data Pengurus Kwartir tidak ditemukan.');
        }

        $validated = $request->validate([
            'id_anggota' => ['nullable', 'integer', 'min:1'],
            'name_kwartirsdm' => ['nullable', 'string', 'max:255'],
            'id_pandujab' => ['required', 'string', 'max:255'],
            'order_kwartirsdm' => ['nullable', 'integer', 'min:0'],
            'foto' => ['nullable', 'file', 'mimes:bmp,png,jpg,jpeg,webp', 'max:2048'],
        ]);

        $columns = Schema::connection($connection)->getColumnListing('app_md_kwartirsdm');
        $updateData = [
            'id_pandujab' => $validated['id_pandujab'],
            'order_kwartirsdm' => (int) ($validated['order_kwartirsdm'] ?? 0),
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
            ->where('id_instansi', $instansi->id_instansi)
            ->where('flag_del', 0)
            ->update($updateData);

        return response()->json(['status' => 'success', 'message' => 'Pengurus Kwartir berhasil diperbarui.']);
    }

    public function deletePengurusKwartir(int $id): JsonResponse
    {
        [$connection, $instansi] = $this->authorizeKwarran();

        $updated = DB::connection($connection)->table('app_md_kwartirsdm')
            ->where('id_kwartirsdm', $id)
            ->where('id_instansi', $instansi->id_instansi)
            ->where('flag_del', 0)
            ->update(['flag_del' => 1, 'tgl_data' => now()]);

        if ($updated === 0) {
            abort(404, 'Data Pengurus Kwartir tidak ditemukan.');
        }

        return response()->json(['status' => 'success', 'message' => 'Pengurus Kwartir berhasil dihapus.']);
    }

    public function getPengurusGudep(): JsonResponse
    {
        [$connection, $instansi] = $this->authorizeKwarran();

        if (! Schema::connection($connection)->hasTable('app_md_gudepsdm') || ! Schema::connection($connection)->hasTable('app_md_gudep')) {
            return response()->json(['status' => 'success', 'data' => []]);
        }

        $columns = Schema::connection($connection)->getColumnListing('app_md_gudepsdm');
        $selects = [
            's.id_gudepsdm as id',
            's.id_gudep',
            's.id_pandujab',
            'g.name_gudep as gudep',
            'p.name_pandujab as jabatan',
            's.no_nia as nia',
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

        $items = DB::connection($connection)
            ->table('app_md_gudepsdm as s')
            ->join('app_md_gudep as g', 's.id_gudep', '=', 'g.id_gudep')
            ->leftJoin('app_md_pandujab as p', 's.id_pandujab', '=', 'p.id_pandujab')
            ->where('s.flag_del', 0)
            ->where('g.flag_del', 0)
            ->where('g.id_instansi', $instansi->id_instansi)
            ->orderBy('g.name_gudep')
            ->orderBy('s.order_gudepsdm')
            ->get($selects)
            ->map(function (object $row): array {
                return [
                    'id' => (int) $row->id,
                    'id_gudep' => (int) $row->id_gudep,
                    'id_pandujab' => (string) ($row->id_pandujab ?? ''),
                    'id_anggota' => $row->id_anggota ?? null,
                    'gudep' => (string) ($row->gudep ?? '-'),
                    'jabatan' => (string) ($row->jabatan ?: 'PENGURUS GUDEP'),
                    'nia' => ($row->nia !== null && $row->nia !== '' && $row->nia !== '0') ? (string) $row->nia : '-',
                    'nama' => (string) ($row->nama ?? '-'),
                    'urutan' => (int) ($row->urutan ?? 0),
                    'keterangan' => (string) ($row->keterangan ?? '-'),
                    'foto' => (string) ($row->foto ?? ''),
                ];
            });

        return response()->json([
            'status' => 'success',
            'data' => $items,
        ]);
    }

    public function storePengurusGudep(Request $request): JsonResponse
    {
        [$connection, $instansi] = $this->authorizeKwarran();

        $validated = $request->validate([
            'id_gudep' => ['required', 'integer', 'min:1'],
            'id_anggota' => ['required', 'integer', 'min:1'],
            'id_pandujab' => ['required', 'string', 'max:255'],
            'order_gudepsdm' => ['nullable', 'integer', 'min:0'],
            'comt_gudepsdm' => ['nullable', 'string', 'max:255'],
            'foto' => ['nullable', 'file', 'mimes:bmp,png,jpg,jpeg,webp', 'max:2048'],
        ]);

        $this->ensureGudepOwnedByKwarran($connection, (int) $validated['id_gudep'], (int) $instansi->id_instansi);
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
        [$connection, $instansi] = $this->authorizeKwarran();

        $existing = DB::connection($connection)
            ->table('app_md_gudepsdm as s')
            ->join('app_md_gudep as g', 's.id_gudep', '=', 'g.id_gudep')
            ->where('s.id_gudepsdm', $id)
            ->where('s.flag_del', 0)
            ->where('g.id_instansi', $instansi->id_instansi)
            ->first(['s.id_gudepsdm', 's.name_gudepsdm', 's.no_nia']);

        if (! $existing) {
            abort(404, 'Data Pengurus Gudep tidak ditemukan.');
        }

        $validated = $request->validate([
            'id_gudep' => ['required', 'integer', 'min:1'],
            'id_anggota' => ['nullable', 'integer', 'min:1'],
            'name_gudepsdm' => ['nullable', 'string', 'max:255'],
            'id_pandujab' => ['required', 'string', 'max:255'],
            'order_gudepsdm' => ['nullable', 'integer', 'min:0'],
            'comt_gudepsdm' => ['nullable', 'string', 'max:255'],
            'foto' => ['nullable', 'file', 'mimes:bmp,png,jpg,jpeg,webp', 'max:2048'],
        ]);

        $this->ensureGudepOwnedByKwarran($connection, (int) $validated['id_gudep'], (int) $instansi->id_instansi);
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
        [$connection, $instansi] = $this->authorizeKwarran();

        $existing = DB::connection($connection)
            ->table('app_md_gudepsdm as s')
            ->join('app_md_gudep as g', 's.id_gudep', '=', 'g.id_gudep')
            ->where('s.id_gudepsdm', $id)
            ->where('s.flag_del', 0)
            ->where('g.id_instansi', $instansi->id_instansi)
            ->first(['s.id_gudepsdm']);

        if (! $existing) {
            abort(404, 'Data Pengurus Gudep tidak ditemukan.');
        }

        DB::connection($connection)->table('app_md_gudepsdm')
            ->where('id_gudepsdm', $id)
            ->update(['flag_del' => 1, 'tgl_data' => now()]);

        return response()->json(['status' => 'success', 'message' => 'Pengurus Gudep berhasil dihapus.']);
    }

    public function getAnggota(Request $request): JsonResponse
    {
        [$connection, $instansi] = $this->authorizeKwarran();

        if (! Schema::connection($connection)->hasTable('app_md_anggota')) {
            return response()->json(['status' => 'success', 'data' => []]);
        }

        $jenis = strtoupper((string) $request->input('jenis', 'MUDA'));
        $items = DB::connection($connection)
            ->table('app_md_anggota as a')
            ->leftJoin('app_md_gudep as g', 'a.id_gudep', '=', 'g.id_gudep')
            ->leftJoin('app_md_pandulevel as l', 'a.id_pandulevel', '=', 'l.id_pandulevel')
            ->where('a.flag_del', 0)
            ->where(function ($query) use ($instansi): void {
                $query->where('a.id_instansi', $instansi->id_instansi)
                    ->orWhere('g.id_instansi', $instansi->id_instansi);
            })
            ->when(in_array($jenis, ['MUDA', 'DEWASA'], true), fn ($q) => $q->where('a.jenis_anggota', $jenis))
            ->orderBy('a.name_anggota')
            ->get([
                'a.id_anggota',
                'a.no_nia',
                'a.name_anggota',
                'a.tempat_lahir',
                'a.tgl_lahir',
                'a.jenis_kel',
                'a.jenis_anggota',
                'a.status_aktif',
                'a.id_pandulevel',
                'a.id_gudep',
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
                'g.name_gudep as gudep',
                'l.name_pandulevel as golongan_label',
            ])
            ->map(function (object $item): array {
                return [
                    'id' => (int) $item->id_anggota,
                    'nia' => $item->no_nia ?: '-',
                    'nama' => (string) ($item->name_anggota ?? '-'),
                    'jk' => (string) ($item->jenis_kel ?: '-'),
                    'jenis_anggota' => (string) ($item->jenis_anggota ?: 'MUDA'),
                    'golongan' => (string) ($item->golongan_label ?: ($item->jenis_anggota ?: '-')),
                    'kategori' => (string) ($item->golongan_label ?: ($item->unit_tugas ?: '-')),
                    'gudep' => (string) ($item->gudep ?: '-'),
                    'status' => strtoupper((string) ($item->status_aktif ?? 'AKTIF')),
                    'tempat_lahir' => (string) ($item->tempat_lahir ?? 'BOGOR'),
                    'tgl_lahir' => $item->tgl_lahir ? substr((string) $item->tgl_lahir, 0, 10) : '2010-01-01',
                    'id_pandulevel' => (string) ($item->id_pandulevel ?? '1'),
                    'id_gudep' => (string) ($item->id_gudep ?? '0'),
                    'id_pandusku' => (string) ($item->id_pandusku ?? '0'),
                    'jum_skk' => (int) ($item->jum_skk ?? 0),
                    'tahun_masuk' => (int) ($item->tahun_masuk ?? date('Y')),
                    'unit_tugas' => (string) ($item->unit_tugas ?? ''),
                    'sertifikasi' => (string) ($item->sertifikasi ?? '-'),
                    'masa_bakti' => (string) ($item->masa_bakti ?? '-'),
                    'comt_anggota' => (string) ($item->comt_anggota ?? '-'),
                    'addr_anggota' => (string) ($item->addr_anggota ?? '-'),
                    'telp_anggota' => (string) ($item->telp_anggota ?? '-'),
                    'email_anggota' => (string) ($item->email_anggota ?? '-'),
                ];
            });

        return response()->json([
            'status' => 'success',
            'data' => $items,
        ]);
    }

    public function storeAnggota(Request $request): JsonResponse
    {
        [$connection, $instansi] = $this->authorizeKwarran();

        $validated = $request->validate([
            'no_nia' => ['nullable', 'string', 'max:255'],
            'name_anggota' => ['required', 'string', 'max:255'],
            'tempat_lahir' => ['nullable', 'string', 'max:255'],
            'tgl_lahir' => ['nullable', 'date'],
            'jenis_kel' => ['required', 'string', 'in:LAKI-LAKI,PEREMPUAN'],
            'jenis_anggota' => ['required', 'string', 'in:MUDA,DEWASA'],
            'status_aktif' => ['required', 'string', 'in:AKTIF,TIDAK AKTIF'],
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

        $gudepId = (int) ($validated['id_gudep'] ?? 0);
        if ($gudepId > 0) {
            $this->ensureGudepOwnedByKwarran($connection, $gudepId, (int) $instansi->id_instansi);
        }
        if ($validated['jenis_anggota'] === 'MUDA' && (int) ($validated['id_pandusku'] ?? 0) < 1) {
            throw ValidationException::withMessages([
                'id_pandusku' => 'Tingkat SKU wajib dipilih untuk Anggota Muda.',
            ]);
        }

        $nextId = ((int) DB::connection($connection)->table('app_md_anggota')->max('id_anggota')) + 1;

        DB::connection($connection)->table('app_md_anggota')->insert([
            'id_anggota' => $nextId,
            'no_nia' => trim((string) ($validated['no_nia'] ?? '-')) !== '' ? trim((string) $validated['no_nia']) : '-',
            'name_anggota' => trim($validated['name_anggota']),
            'tempat_lahir' => $validated['tempat_lahir'] ?? 'BOGOR',
            'tgl_lahir' => $validated['tgl_lahir'] ?? '2010-01-01',
            'jenis_kel' => $validated['jenis_kel'],
            'jenis_anggota' => $validated['jenis_anggota'],
            'status_aktif' => $validated['status_aktif'],
            'id_instansi' => $instansi->id_instansi,
            'comt_anggota' => $validated['comt_anggota'] ?? '-',
            'addr_anggota' => $validated['addr_anggota'] ?? '-',
            'id_kec' => $instansi->id_kec ?? 0,
            'id_kel' => 0,
            'email_anggota' => $validated['email_anggota'] ?? '-',
            'telp_anggota' => $validated['telp_anggota'] ?? '-',
            'id_pandulevel' => $validated['id_pandulevel'],
            'id_gudep' => $gudepId,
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
        [$connection, $instansi] = $this->authorizeKwarran();

        $existing = $this->findOwnedAnggotaOrFail($connection, $id, (int) $instansi->id_instansi);

        $validated = $request->validate([
            'no_nia' => ['nullable', 'string', 'max:255'],
            'name_anggota' => ['required', 'string', 'max:255'],
            'tempat_lahir' => ['nullable', 'string', 'max:255'],
            'tgl_lahir' => ['nullable', 'date'],
            'jenis_kel' => ['required', 'string', 'in:LAKI-LAKI,PEREMPUAN'],
            'jenis_anggota' => ['required', 'string', 'in:MUDA,DEWASA'],
            'status_aktif' => ['required', 'string', 'in:AKTIF,TIDAK AKTIF'],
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

        $gudepId = (int) ($validated['id_gudep'] ?? 0);
        if ($gudepId > 0) {
            $this->ensureGudepOwnedByKwarran($connection, $gudepId, (int) $instansi->id_instansi);
        }
        if ($validated['jenis_anggota'] === 'MUDA' && (int) ($validated['id_pandusku'] ?? 0) < 1) {
            throw ValidationException::withMessages([
                'id_pandusku' => 'Tingkat SKU wajib dipilih untuk Anggota Muda.',
            ]);
        }

        DB::connection($connection)->table('app_md_anggota')
            ->where('id_anggota', $existing->id_anggota)
            ->where('flag_del', 0)
            ->update([
                'no_nia' => trim((string) ($validated['no_nia'] ?? '-')) !== '' ? trim((string) $validated['no_nia']) : '-',
                'name_anggota' => trim($validated['name_anggota']),
                'tempat_lahir' => $validated['tempat_lahir'] ?? 'BOGOR',
                'tgl_lahir' => $validated['tgl_lahir'] ?? '2010-01-01',
                'jenis_kel' => $validated['jenis_kel'],
                'jenis_anggota' => $validated['jenis_anggota'],
                'status_aktif' => $validated['status_aktif'],
                'comt_anggota' => $validated['comt_anggota'] ?? '-',
                'addr_anggota' => $validated['addr_anggota'] ?? '-',
                'email_anggota' => $validated['email_anggota'] ?? '-',
                'telp_anggota' => $validated['telp_anggota'] ?? '-',
                'id_pandulevel' => $validated['id_pandulevel'],
                'id_gudep' => $gudepId,
                'id_pandusku' => (int) ($validated['id_pandusku'] ?? 0),
                'jum_skk' => (int) ($validated['jum_skk'] ?? 0),
                'tahun_masuk' => (int) ($validated['tahun_masuk'] ?? date('Y')),
                'unit_tugas' => $validated['unit_tugas'] ?? '',
                'sertifikasi' => $validated['sertifikasi'] ?? '-',
                'masa_bakti' => $validated['masa_bakti'] ?? '-',
                'tgl_data' => now(),
            ]);

        return response()->json(['status' => 'success', 'message' => 'Data Anggota berhasil diperbarui.']);
    }

    public function deleteAnggota(int $id): JsonResponse
    {
        [$connection, $instansi] = $this->authorizeKwarran();

        $existing = $this->findOwnedAnggotaOrFail($connection, $id, (int) $instansi->id_instansi);

        DB::connection($connection)->table('app_md_anggota')
            ->where('id_anggota', $existing->id_anggota)
            ->update(['flag_del' => 1, 'tgl_data' => now()]);

        return response()->json(['status' => 'success', 'message' => 'Data Anggota berhasil dihapus.']);
    }

    private function findOwnedAnggotaOrFail(string $connection, int $anggotaId, int $instansiId): object
    {
        $row = DB::connection($connection)
            ->table('app_md_anggota as a')
            ->leftJoin('app_md_gudep as g', 'a.id_gudep', '=', 'g.id_gudep')
            ->where('a.id_anggota', $anggotaId)
            ->where('a.flag_del', 0)
            ->where(function ($q) use ($instansiId): void {
                $q->where('a.id_instansi', $instansiId)
                    ->orWhere('g.id_instansi', $instansiId);
            })
            ->first(['a.id_anggota']);

        if (! $row) {
            abort(404, 'Data Anggota tidak ditemukan.');
        }

        return $row;
    }

    /**
     * @return array{0: string, 1: object}
     */
    private function authorizeKwarran(): array
    {
        if (! Auth::check() || Auth::user()->role !== 'kwarran') {
            abort(403, 'Akses khusus Admin Kwarran.');
        }

        /** @var User $user */
        $user = Auth::user();
        $connection = $this->resolveConnection();
        $instansi = $this->resolveKwarranInstansi($connection, $user);

        if (! $instansi) {
            abort(404, 'Data instansi Kwarran tidak ditemukan.');
        }

        return [$connection, $instansi];
    }

    private function resolveKwarranInstansi(string $connection, User $user): ?object
    {
        if ($user->username) {
            $legacyUser = DB::connection($connection)
                ->table('app_md_user')
                ->where('login_user', $user->username)
                ->where('flag_del', 0)
                ->first();

            if ($legacyUser && ! empty($legacyUser->id_instansi)) {
                $byId = DB::connection($connection)
                    ->table('app_md_instansi')
                    ->where('id_instansi', $legacyUser->id_instansi)
                    ->where('flag_del', 0)
                    ->first();

                if ($byId) {
                    return $byId;
                }
            }
        }

        $source = $user->instansi ?: $user->name;
        $cleaned = trim((string) preg_replace('/^(admin\s+)?(kwartir\s+ranting|kwarran)\s+(kecamatan\s+)?/i', '', trim((string) $source)));

        return DB::connection($connection)
            ->table('app_md_instansi')
            ->where('cat_instansi', 'KWARRAN')
            ->where('flag_del', 0)
            ->where('name_instansi', 'like', '%'.$cleaned.'%')
            ->first();
    }

    private function ensureGudepOwnedByKwarran(string $connection, int $gudepId, int $instansiId): void
    {
        $owned = DB::connection($connection)
            ->table('app_md_gudep')
            ->where('id_gudep', $gudepId)
            ->where('id_instansi', $instansiId)
            ->where('flag_del', 0)
            ->exists();

        if (! $owned) {
            throw ValidationException::withMessages([
                'id_gudep' => ['Gudep tidak terdaftar pada Kwarran Anda.'],
            ]);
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
