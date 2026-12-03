<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (
            ! Schema::hasTable('app_md_kwartirsdm')
            || ! Schema::hasTable('app_md_anggota')
            || ! Schema::hasColumn('app_md_kwartirsdm', 'id_anggota')
        ) {
            return;
        }

        $instansiNames = Schema::hasTable('app_md_instansi')
            ? DB::table('app_md_instansi')->pluck('name_instansi', 'id_instansi')->all()
            : [];

        $jabatanNames = Schema::hasTable('app_md_pandujab')
            ? DB::table('app_md_pandujab')->pluck('name_pandujab', 'id_pandujab')->all()
            : [];

        $existingByNia = [];
        $existingByNameInstansi = [];
        $existingByName = [];

        $existingAnggota = DB::table('app_md_anggota')
            ->where('flag_del', 0)
            ->get(['id_anggota', 'no_nia', 'name_anggota', 'id_instansi']);

        foreach ($existingAnggota as $a) {
            $nia = trim((string) ($a->no_nia ?? ''));
            if ($nia !== '' && $nia !== '0' && $nia !== '-') {
                $existingByNia[strtoupper($nia)] = (int) $a->id_anggota;
            }
            $nameKey = mb_strtoupper(trim((string) $a->name_anggota));
            if ($nameKey !== '') {
                $existingByNameInstansi[$nameKey.'|'.((int) $a->id_instansi)] = (int) $a->id_anggota;
                if (! isset($existingByName[$nameKey])) {
                    $existingByName[$nameKey] = (int) $a->id_anggota;
                }
            }
        }

        $nextAnggotaId = ((int) DB::table('app_md_anggota')->max('id_anggota')) + 1;

        $pengurusRows = DB::table('app_md_kwartirsdm')
            ->where('flag_del', 0)
            ->whereNull('id_anggota')
            ->orderBy('id_kwartirsdm')
            ->get();

        foreach ($pengurusRows as $p) {
            $nama = trim((string) ($p->name_kwartirsdm ?? ''));
            if ($nama === '') {
                continue;
            }

            $nia = trim((string) ($p->no_nia ?? ''));
            $validNia = ($nia !== '' && $nia !== '0' && $nia !== '-') ? $nia : null;
            $nameKey = mb_strtoupper($nama);
            $instansiId = (int) $p->id_instansi;

            $matchedId = null;
            if ($validNia !== null && isset($existingByNia[strtoupper($validNia)])) {
                $matchedId = $existingByNia[strtoupper($validNia)];
            } elseif (isset($existingByNameInstansi[$nameKey.'|'.$instansiId])) {
                $matchedId = $existingByNameInstansi[$nameKey.'|'.$instansiId];
            } elseif (isset($existingByName[$nameKey])) {
                $matchedId = $existingByName[$nameKey];
            }

            if ($matchedId === null) {
                $jabName = strtoupper((string) ($jabatanNames[$p->id_pandujab] ?? ''));
                $levelId = 5; // Andalan
                if (str_contains($jabName, 'MABI')) {
                    $levelId = 8;
                } elseif (str_contains($jabName, 'PELATIH')) {
                    $levelId = 7;
                } elseif (str_contains($jabName, 'PEMBINA')) {
                    $levelId = 6;
                }

                $lowerName = mb_strtolower($nama);
                $isFemale = str_starts_with($lowerName, 'hj.')
                    || str_starts_with($lowerName, 'dra.')
                    || str_starts_with($lowerName, 'ny.')
                    || str_starts_with($lowerName, 'ibu ');

                $matchedId = $nextAnggotaId++;
                DB::table('app_md_anggota')->insert([
                    'id_anggota' => $matchedId,
                    'no_nia' => $validNia ?? '-',
                    'name_anggota' => $nama,
                    'tempat_lahir' => '-',
                    'tgl_lahir' => '1990-01-01 00:00:00',
                    'jenis_kel' => $isFemale ? 'PEREMPUAN' : 'LAKI-LAKI',
                    'jenis_anggota' => 'DEWASA',
                    'status_aktif' => 'AKTIF',
                    'id_instansi' => $instansiId,
                    'comt_anggota' => '-',
                    'addr_anggota' => '-',
                    'id_kec' => 0,
                    'id_kel' => 0,
                    'email_anggota' => '-',
                    'telp_anggota' => '-',
                    'id_pandulevel' => $levelId,
                    'id_gudep' => 0,
                    'id_pandusku' => 0,
                    'jum_skk' => 0,
                    'tahun_masuk' => 0,
                    'unit_tugas' => (string) ($instansiNames[$instansiId] ?? '-'),
                    'sertifikasi' => '-',
                    'masa_bakti' => '2025/2030',
                    'id_user' => $p->id_user ?: 1,
                    'tgl_data' => now(),
                    'flag_del' => 0,
                ]);

                if ($validNia !== null) {
                    $existingByNia[strtoupper($validNia)] = $matchedId;
                }
                $existingByNameInstansi[$nameKey.'|'.$instansiId] = $matchedId;
                $existingByName[$nameKey] = $matchedId;
            }

            DB::table('app_md_kwartirsdm')
                ->where('id_kwartirsdm', $p->id_kwartirsdm)
                ->update(['id_anggota' => $matchedId]);
        }
    }

    public function down(): void
    {
        // Non-destructive backfill; intentionally left empty.
    }
};
