<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class KwarranCrudController extends Controller
{
    public function storeGudep(Request $request): JsonResponse
    {
        [$connection, $instansi] = $this->authorizeKwarranContext();
        $validated = $this->validateGudep($request);

        $nextId = ((int) DB::connection($connection)->table('app_md_gudep')->max('id_gudep')) + 1;
        $strKec = strtoupper(trim((string) ($validated['str_kec'] ?? ($instansi->name_kec ?? '-'))));
        $strDesa = strtoupper(trim((string) ($validated['str_desa'] ?? '-')));

        DB::connection($connection)->table('app_md_gudep')->insert([
            'id_gudep' => $nextId,
            'id_instansi' => (int) $instansi->id_instansi,
            'name_gudep' => strtoupper(trim($validated['name_gudep'])),
            'no_gudep_pa' => trim((string) ($validated['no_gudep_pa'] ?? '0')) ?: '0',
            'no_gudep_pi' => trim((string) ($validated['no_gudep_pi'] ?? '0')) ?: '0',
            'id_gudepjenjang' => (int) $validated['id_gudepjenjang'],
            'thn_berdiri' => 0,
            'st_pangkalan' => strtoupper(trim($validated['st_pangkalan'])),
            'st_aktif' => $validated['st_aktif'],
            'id_kec' => (int) ($instansi->id_kec ?? 0),
            'id_kel' => 0,
            'gudep_addr' => trim((string) ($validated['gudep_addr'] ?? '-')) ?: '-',
            'gudep_web' => '-',
            'gudep_mail' => '-',
            'gudep_telp' => '-',
            'gps_lat' => trim((string) ($validated['gps_lat'] ?? '')),
            'gps_long' => trim((string) ($validated['gps_long'] ?? '')),
            'jum_pembina' => (int) ($validated['jum_pembina'] ?? 0),
            'jum_pelatih' => (int) ($validated['jum_pelatih'] ?? 0),
            'id_user' => Auth::id(),
            'tgl_data' => now(),
            'flag_del' => 0,
            'npsn_pangkalan' => '-',
            'jum_siswa' => 0,
            'str_kec' => $strKec !== '' ? $strKec : '-',
            'str_desa' => $strDesa !== '' ? $strDesa : '-',
            'st_spstatus' => '-',
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Data Gudep berhasil ditambahkan.',
            'data' => $this->formatGudepRow($connection, $nextId),
        ]);
    }

    public function updateGudep(Request $request, int $id): JsonResponse
    {
        [$connection, $instansi] = $this->authorizeKwarranContext();
        $validated = $this->validateGudep($request);

        $existing = DB::connection($connection)->table('app_md_gudep')
            ->where('id_gudep', $id)
            ->where('id_instansi', (int) $instansi->id_instansi)
            ->where('flag_del', 0)
            ->first();

        if (! $existing) {
            return response()->json(['status' => 'error', 'message' => 'Data Gudep tidak ditemukan pada Kwarran Anda.'], 404);
        }

        $strKec = strtoupper(trim((string) ($validated['str_kec'] ?? ($existing->str_kec ?? '-'))));
        $strDesa = strtoupper(trim((string) ($validated['str_desa'] ?? '-')));

        DB::connection($connection)->table('app_md_gudep')
            ->where('id_gudep', $id)
            ->where('id_instansi', (int) $instansi->id_instansi)
            ->update([
                'name_gudep' => strtoupper(trim($validated['name_gudep'])),
                'no_gudep_pa' => trim((string) ($validated['no_gudep_pa'] ?? '0')) ?: '0',
                'no_gudep_pi' => trim((string) ($validated['no_gudep_pi'] ?? '0')) ?: '0',
                'id_gudepjenjang' => (int) $validated['id_gudepjenjang'],
                'st_pangkalan' => strtoupper(trim($validated['st_pangkalan'])),
                'st_aktif' => $validated['st_aktif'],
                'str_kec' => $strKec !== '' ? $strKec : '-',
                'str_desa' => $strDesa !== '' ? $strDesa : '-',
                'gudep_addr' => trim((string) ($validated['gudep_addr'] ?? '-')) ?: '-',
                'gps_lat' => trim((string) ($validated['gps_lat'] ?? '')),
                'gps_long' => trim((string) ($validated['gps_long'] ?? '')),
                'jum_pembina' => (int) ($validated['jum_pembina'] ?? 0),
                'jum_pelatih' => (int) ($validated['jum_pelatih'] ?? 0),
                'tgl_data' => now(),
            ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Data Gudep berhasil diperbarui.',
            'data' => $this->formatGudepRow($connection, $id),
        ]);
    }

    public function deleteGudep(int $id): JsonResponse
    {
        [$connection, $instansi] = $this->authorizeKwarranContext();

        $affected = DB::connection($connection)->table('app_md_gudep')
            ->where('id_gudep', $id)
            ->where('id_instansi', (int) $instansi->id_instansi)
            ->where('flag_del', 0)
            ->update(['flag_del' => 1, 'tgl_data' => now()]);

        if ($affected === 0) {
            return response()->json(['status' => 'error', 'message' => 'Data Gudep tidak ditemukan pada Kwarran Anda.'], 404);
        }

        return response()->json(['status' => 'success', 'message' => 'Data Gudep berhasil dihapus.']);
    }

    public function storeAnggota(Request $request): JsonResponse
    {
        [$connection, $instansi] = $this->authorizeKwarranContext();
        $validated = $this->validateAnggota($request);

        $idGudep = (int) ($validated['id_gudep'] ?? 0);
        if ($idGudep > 0) {
            $ownsGudep = DB::connection($connection)->table('app_md_gudep')
                ->where('id_gudep', $idGudep)
                ->where('id_instansi', (int) $instansi->id_instansi)
                ->where('flag_del', 0)
                ->exists();
            if (! $ownsGudep) {
                return response()->json(['status' => 'error', 'message' => 'Gudep tidak valid untuk Kwarran Anda.'], 422);
            }
        }

        $nextId = ((int) DB::connection($connection)->table('app_md_anggota')->max('id_anggota')) + 1;

        DB::connection($connection)->table('app_md_anggota')->insert([
            'id_anggota' => $nextId,
            'no_nia' => trim((string) ($validated['no_nia'] ?? '-')) ?: '-',
            'name_anggota' => trim($validated['name_anggota']),
            'tempat_lahir' => trim((string) ($validated['tempat_lahir'] ?? 'BOGOR')) ?: 'BOGOR',
            'tgl_lahir' => $validated['tgl_lahir'] ?: '2010-01-01',
            'jenis_kel' => $validated['jenis_kel'],
            'jenis_anggota' => $validated['jenis_anggota'],
            'status_aktif' => $validated['status_aktif'],
            'id_instansi' => (int) $instansi->id_instansi,
            'comt_anggota' => trim((string) ($validated['comt_anggota'] ?? '-')) ?: '-',
            'addr_anggota' => trim((string) ($validated['addr_anggota'] ?? '-')) ?: '-',
            'id_kec' => (int) ($validated['id_kec'] ?? ($instansi->id_kec ?? 0)),
            'id_kel' => (int) ($validated['id_kel'] ?? 0),
            'email_anggota' => trim((string) ($validated['email_anggota'] ?? '-')) ?: '-',
            'telp_anggota' => trim((string) ($validated['telp_anggota'] ?? '-')) ?: '-',
            'id_pandulevel' => (int) $validated['id_pandulevel'],
            'id_gudep' => $idGudep,
            'id_pandusku' => (int) ($validated['id_pandusku'] ?? 0),
            'jum_skk' => (int) ($validated['jum_skk'] ?? 0),
            'tahun_masuk' => (int) ($validated['tahun_masuk'] ?? date('Y')),
            'unit_tugas' => trim((string) ($validated['unit_tugas'] ?? '')),
            'sertifikasi' => trim((string) ($validated['sertifikasi'] ?? '-')) ?: '-',
            'masa_bakti' => trim((string) ($validated['masa_bakti'] ?? '-')) ?: '-',
            'id_user' => Auth::id(),
            'tgl_data' => now(),
            'flag_del' => 0,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Data Anggota berhasil ditambahkan.',
            'data' => $this->formatAnggotaRow($connection, $nextId),
        ]);
    }

    public function updateAnggota(Request $request, int $id): JsonResponse
    {
        [$connection, $instansi] = $this->authorizeKwarranContext();
        $validated = $this->validateAnggota($request);

        $existing = $this->findScopedAnggota($connection, $id, (int) $instansi->id_instansi);
        if (! $existing) {
            return response()->json(['status' => 'error', 'message' => 'Data Anggota tidak ditemukan pada Kwarran Anda.'], 404);
        }

        $idGudep = (int) ($validated['id_gudep'] ?? 0);
        if ($idGudep > 0) {
            $ownsGudep = DB::connection($connection)->table('app_md_gudep')
                ->where('id_gudep', $idGudep)
                ->where('id_instansi', (int) $instansi->id_instansi)
                ->where('flag_del', 0)
                ->exists();
            if (! $ownsGudep) {
                return response()->json(['status' => 'error', 'message' => 'Gudep tidak valid untuk Kwarran Anda.'], 422);
            }
        }

        DB::connection($connection)->table('app_md_anggota')
            ->where('id_anggota', $id)
            ->update([
                'no_nia' => trim((string) ($validated['no_nia'] ?? '-')) ?: '-',
                'name_anggota' => trim($validated['name_anggota']),
                'tempat_lahir' => trim((string) ($validated['tempat_lahir'] ?? 'BOGOR')) ?: 'BOGOR',
                'tgl_lahir' => $validated['tgl_lahir'] ?: '2010-01-01',
                'jenis_kel' => $validated['jenis_kel'],
                'jenis_anggota' => $validated['jenis_anggota'],
                'status_aktif' => $validated['status_aktif'],
                'id_instansi' => (int) $instansi->id_instansi,
                'id_kec' => (int) ($validated['id_kec'] ?? ($instansi->id_kec ?? 0)),
                'id_kel' => (int) ($validated['id_kel'] ?? 0),
                'addr_anggota' => trim((string) ($validated['addr_anggota'] ?? '-')) ?: '-',
                'email_anggota' => trim((string) ($validated['email_anggota'] ?? '-')) ?: '-',
                'telp_anggota' => trim((string) ($validated['telp_anggota'] ?? '-')) ?: '-',
                'id_pandulevel' => (int) $validated['id_pandulevel'],
                'id_gudep' => $idGudep,
                'id_pandusku' => (int) ($validated['id_pandusku'] ?? 0),
                'jum_skk' => (int) ($validated['jum_skk'] ?? 0),
                'tahun_masuk' => (int) ($validated['tahun_masuk'] ?? date('Y')),
                'unit_tugas' => trim((string) ($validated['unit_tugas'] ?? '')),
                'sertifikasi' => trim((string) ($validated['sertifikasi'] ?? '-')) ?: '-',
                'masa_bakti' => trim((string) ($validated['masa_bakti'] ?? '-')) ?: '-',
                'comt_anggota' => trim((string) ($validated['comt_anggota'] ?? '-')) ?: '-',
                'tgl_data' => now(),
            ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Data Anggota berhasil diperbarui.',
            'data' => $this->formatAnggotaRow($connection, $id),
        ]);
    }

    public function deleteAnggota(int $id): JsonResponse
    {
        [$connection, $instansi] = $this->authorizeKwarranContext();

        $existing = $this->findScopedAnggota($connection, $id, (int) $instansi->id_instansi);
        if (! $existing) {
            return response()->json(['status' => 'error', 'message' => 'Data Anggota tidak ditemukan pada Kwarran Anda.'], 404);
        }

        DB::connection($connection)->table('app_md_anggota')
            ->where('id_anggota', $id)
            ->update(['flag_del' => 1, 'tgl_data' => now()]);

        return response()->json(['status' => 'success', 'message' => 'Data Anggota berhasil dihapus.']);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateGudep(Request $request): array
    {
        return $request->validate([
            'name_gudep' => ['required', 'string', 'max:255'],
            'no_gudep_pa' => ['nullable', 'string', 'max:255'],
            'no_gudep_pi' => ['nullable', 'string', 'max:255'],
            'id_gudepjenjang' => ['required', 'integer', 'min:1', 'max:10'],
            'st_pangkalan' => ['required', 'string', 'max:255'],
            'st_aktif' => ['required', 'string', 'in:AKTIF,TIDAK AKTIF'],
            'str_kec' => ['nullable', 'string', 'max:255'],
            'str_desa' => ['nullable', 'string', 'max:255'],
            'gudep_addr' => ['nullable', 'string', 'max:255'],
            'gps_lat' => ['nullable', 'string', 'max:64'],
            'gps_long' => ['nullable', 'string', 'max:64'],
            'jum_pembina' => ['nullable', 'integer', 'min:0'],
            'jum_pelatih' => ['nullable', 'integer', 'min:0'],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateAnggota(Request $request): array
    {
        return $request->validate([
            'no_nia' => ['nullable', 'string', 'max:255'],
            'name_anggota' => ['required', 'string', 'max:255'],
            'tempat_lahir' => ['nullable', 'string', 'max:255'],
            'tgl_lahir' => ['nullable', 'date'],
            'jenis_kel' => ['required', 'string', 'in:LAKI-LAKI,PEREMPUAN'],
            'jenis_anggota' => ['required', 'string', 'in:MUDA,DEWASA'],
            'status_aktif' => ['required', 'string', 'in:AKTIF,TIDAK AKTIF'],
            'id_pandulevel' => ['required', 'integer', 'min:1', 'max:20'],
            'id_gudep' => ['nullable', 'integer', 'min:0'],
            'id_kec' => ['nullable', 'integer', 'min:0'],
            'id_kel' => ['nullable', 'integer', 'min:0'],
            'id_pandusku' => ['nullable', 'integer', 'min:0'],
            'jum_skk' => ['nullable', 'integer', 'min:0'],
            'tahun_masuk' => ['nullable', 'integer', 'min:0'],
            'unit_tugas' => ['nullable', 'string', 'max:255'],
            'sertifikasi' => ['nullable', 'string', 'max:255'],
            'masa_bakti' => ['nullable', 'string', 'max:255'],
            'comt_anggota' => ['nullable', 'string', 'max:255'],
            'addr_anggota' => ['nullable', 'string', 'max:255'],
            'email_anggota' => ['nullable', 'string', 'max:255'],
            'telp_anggota' => ['nullable', 'string', 'max:255'],
        ]);
    }

    /**
     * @return array{0: string, 1: object}
     */
    private function authorizeKwarranContext(): array
    {
        if (! Auth::check() || Auth::user()->role !== 'kwarran') {
            abort(403, 'Akses khusus Admin Kwarran.');
        }

        $connection = $this->resolveConnection();
        if (! $connection) {
            abort(500, 'Koneksi database utama tidak tersedia.');
        }

        /** @var User $user */
        $user = Auth::user();
        $kwarranName = trim((string) preg_replace('/^KWARRAN\s+/i', '', (string) ($user->instansi ?? $user->name)));
        $kwarranName = trim((string) preg_replace('/^Admin\s+Kwarran\s+/i', '', $kwarranName));

        $instansi = DB::connection($connection)
            ->table('app_md_instansi as i')
            ->leftJoin('app_md_kec as k', 'i.id_kec', '=', 'k.id_kec')
            ->where('i.flag_del', 0)
            ->where('i.cat_instansi', 'KWARRAN')
            ->where(function ($q) use ($kwarranName, $user): void {
                if ($user->instansi) {
                    $q->where('i.name_instansi', $user->instansi);
                }
                if ($kwarranName !== '') {
                    $q->orWhere('i.name_instansi', 'like', '%'.$kwarranName.'%');
                }
            })
            ->select(['i.*', 'k.name_kec'])
            ->first();

        if (! $instansi) {
            abort(404, 'Data instansi Kwarran tidak ditemukan.');
        }

        return [$connection, $instansi];
    }

    private function findScopedAnggota(string $connection, int $idAnggota, int $instansiId): ?object
    {
        return DB::connection($connection)
            ->table('app_md_anggota as a')
            ->leftJoin('app_md_gudep as g', 'a.id_gudep', '=', 'g.id_gudep')
            ->where('a.id_anggota', $idAnggota)
            ->where('a.flag_del', 0)
            ->where(function ($q) use ($instansiId): void {
                $q->where('a.id_instansi', $instansiId)
                    ->orWhere('g.id_instansi', $instansiId);
            })
            ->select(['a.id_anggota'])
            ->first();
    }

    /**
     * @return array<string, mixed>|null
     */
    private function formatGudepRow(string $connection, int $idGudep): ?array
    {
        $item = DB::connection($connection)
            ->table('app_md_gudep as g')
            ->leftJoin('app_md_gudepjenjang as j', 'g.id_gudepjenjang', '=', 'j.id_gudepjenjang')
            ->where('g.id_gudep', $idGudep)
            ->first([
                'g.id_gudep',
                'g.name_gudep',
                'g.no_gudep_pa',
                'g.no_gudep_pi',
                'g.st_pangkalan',
                'g.id_gudepjenjang',
                'j.name_gudepjenjang as jenjang',
                'g.str_desa',
                'g.str_kec',
                'g.gudep_addr',
                'g.st_aktif',
                'g.jum_pembina',
                'g.jum_pelatih',
                'g.gps_lat',
                'g.gps_long',
            ]);

        if (! $item) {
            return null;
        }

        $lat = is_numeric($item->gps_lat ?? null) ? (float) $item->gps_lat : null;
        $lng = is_numeric($item->gps_long ?? null) ? (float) $item->gps_long : null;
        if ($lat === null || $lng === null || $lat < -7.5 || $lat > -5.8 || $lng < 106.0 || $lng > 107.6) {
            $lat = null;
            $lng = null;
        }

        return [
            'id' => (int) $item->id_gudep,
            'gudep' => $item->name_gudep ?? '-',
            'no_pa' => ($item->no_gudep_pa && $item->no_gudep_pa !== '0') ? $item->no_gudep_pa : '0',
            'no_pi' => ($item->no_gudep_pi && $item->no_gudep_pi !== '0') ? $item->no_gudep_pi : '0',
            'pangkalan' => $item->st_pangkalan ?? '-',
            'id_gudepjenjang' => (int) ($item->id_gudepjenjang ?? 1),
            'jenjang' => $item->jenjang ?? 'Lainnya',
            'desa' => ($item->str_desa && $item->str_desa !== '-') ? $item->str_desa : '-',
            'kecamatan' => ($item->str_kec && $item->str_kec !== '-') ? $item->str_kec : '-',
            'gudep_addr' => $item->gudep_addr ?? '-',
            'status' => strtoupper((string) ($item->st_aktif ?? 'TIDAK AKTIF')),
            'pembina' => (int) ($item->jum_pembina ?? 0),
            'pelatih' => (int) ($item->jum_pelatih ?? 0),
            'lat' => $lat,
            'lng' => $lng,
            'gps_lat' => $item->gps_lat ?? '',
            'gps_long' => $item->gps_long ?? '',
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    private function formatAnggotaRow(string $connection, int $idAnggota): ?array
    {
        $item = DB::connection($connection)
            ->table('app_md_anggota as a')
            ->leftJoin('app_md_gudep as g', 'a.id_gudep', '=', 'g.id_gudep')
            ->leftJoin('app_md_instansi as i', 'a.id_instansi', '=', 'i.id_instansi')
            ->where('a.id_anggota', $idAnggota)
            ->first([
                'a.id_anggota',
                'a.no_nia',
                'a.name_anggota',
                'a.jenis_kel',
                'a.jenis_anggota',
                'a.status_aktif',
                'a.unit_tugas',
                'a.id_kec',
                'a.id_kel',
                'a.id_gudep',
                'a.id_pandulevel',
                'a.id_pandusku',
                'a.jum_skk',
                'a.tahun_masuk',
                'a.sertifikasi',
                'a.masa_bakti',
                'a.comt_anggota',
                'a.tempat_lahir',
                'a.tgl_lahir',
                'a.telp_anggota',
                'a.email_anggota',
                'a.addr_anggota',
                'g.name_gudep as gudep',
                'i.name_instansi as kwartir',
            ]);

        if (! $item) {
            return null;
        }

        return [
            'id' => (int) $item->id_anggota,
            'nia' => $item->no_nia ?: '-',
            'nama' => $item->name_anggota ?? '-',
            'jk' => $item->jenis_kel ?: '-',
            'golongan' => $item->jenis_anggota ?: '-',
            'kategori' => $item->jenis_anggota ?: ($item->unit_tugas ?: '-'),
            'jenis_anggota' => strtoupper((string) ($item->jenis_anggota ?? 'MUDA')),
            'id_kec' => (int) ($item->id_kec ?? 0),
            'id_kel' => (int) ($item->id_kel ?? 0),
            'id_pandulevel' => (int) ($item->id_pandulevel ?? 1),
            'id_pandusku' => (int) ($item->id_pandusku ?? 0),
            'jum_skk' => (int) ($item->jum_skk ?? 0),
            'tahun_masuk' => (int) ($item->tahun_masuk ?? date('Y')),
            'unit_tugas' => $item->unit_tugas ?? '',
            'sertifikasi' => $item->sertifikasi ?? '-',
            'masa_bakti' => $item->masa_bakti ?? '-',
            'comt_anggota' => $item->comt_anggota ?? '-',
            'id_gudep' => (int) ($item->id_gudep ?? 0),
            'gudep' => $item->gudep ?: '-',
            'kwartir' => $item->kwartir ?: '-',
            'status' => strtoupper((string) ($item->status_aktif ?? 'AKTIF')),
            'tempat_lahir' => $item->tempat_lahir ?? 'BOGOR',
            'tgl_lahir' => $item->tgl_lahir ?? '2010-01-01',
            'telp_anggota' => $item->telp_anggota ?? '-',
            'email_anggota' => $item->email_anggota ?? '-',
            'addr_anggota' => $item->addr_anggota ?? '-',
        ];
    }

    private function resolveConnection(): ?string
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

        return null;
    }
}
