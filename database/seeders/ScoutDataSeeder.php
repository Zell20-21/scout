<?php

namespace Database\Seeders;

use App\Models\Kwarran;
use App\Models\Leader;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class ScoutDataSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Option A behavior:
     * - When the read-only `legacy` database (`smartscout_dbpramuka`) is available
     *   outside automated tests, delegates Kwarran (40) and Leader (6) seeding to
     *   `scout:sync-legacy --force` so real personal data never lives in Git.
     * - When `legacy` is unavailable (e.g. CI / SQLite test runs), seeds the exact
     *   non-PII structural snapshot (40 Kwarrans totaling 4,440 Gudep across
     *   Wilayah I-IV + 6 Leader role slots for 2025 - 2030).
     *
     * GAP-1: `siaga`, `penggalang`, `penegak`, `pandega`, and `total_anggota` are
     * intentionally set to 0 because official member breakdown per golongan is not
     * available in the legacy database.
     */
    public function run(): void
    {
        if ($this->shouldSyncFromLegacy()) {
            $exitCode = Artisan::call('scout:sync-legacy', ['--force' => true]);
            if ($exitCode !== 0) {
                throw new RuntimeException('scout:sync-legacy --force failed during seeding.');
            }
        } else {
            $this->seedNonPiiSnapshot();
        }

        $this->seedPortalTestUsers();
    }

    private function shouldSyncFromLegacy(): bool
    {
        if (app()->runningUnitTests() || DB::getDefaultConnection() === 'sqlite') {
            return false;
        }

        try {
            return DB::connection('legacy')
                ->table('app_md_pandukec')
                ->where('flag_del', 0)
                ->count() === 40;
        } catch (\Throwable) {
            return false;
        }
    }

    private function seedNonPiiSnapshot(): void
    {
        // Structural non-PII fallback for 6 Kwarcab leadership slots (periode 2025 - 2030).
        // Real personal names are synced exclusively from `smartscout_dbpramuka` at runtime.
        $leaders = [
            ['nama' => 'Pimpinan Ketua Mabicab', 'jabatan' => 'Ketua Mabicab', 'tag' => 'Ketua Mabicab', 'periode' => '2025 - 2030', 'foto' => null, 'bio' => null, 'urutan' => 1],
            ['nama' => 'Pimpinan Wakil Ketua Mabicab', 'jabatan' => 'Wakil Ketua Mabicab', 'tag' => 'Wakil Ketua Mabicab', 'periode' => '2025 - 2030', 'foto' => null, 'bio' => null, 'urutan' => 2],
            ['nama' => 'Pimpinan Sekretaris Mabicab', 'jabatan' => 'Sekretaris Mabicab', 'tag' => 'Sekretaris Mabicab', 'periode' => '2025 - 2030', 'foto' => null, 'bio' => null, 'urutan' => 3],
            ['nama' => 'Pimpinan Ketua Kwarcab', 'jabatan' => 'Ketua Kwarcab', 'tag' => 'Ketua Kwarcab', 'periode' => '2025 - 2030', 'foto' => null, 'bio' => null, 'urutan' => 4],
            ['nama' => 'Pimpinan Ketua LPK', 'jabatan' => 'Ketua LPK', 'tag' => 'Ketua LPK', 'periode' => '2025 - 2030', 'foto' => null, 'bio' => null, 'urutan' => 5],
            ['nama' => 'Pimpinan Ketua Harian Kwarcab', 'jabatan' => 'Ketua Harian Kwarcab', 'tag' => 'Ketua Harian', 'periode' => '2025 - 2030', 'foto' => null, 'bio' => null, 'urutan' => 6],
        ];

        // Official 40 Kwarrans (Wilayah I-IV, total jumlah_gudep = 4,440).
        // GAP-1: siaga/penggalang/penegak/pandega/total_anggota = 0 until official source is provided.
        // Code 3201241 (Ciseeng) has NULL coordinates due to malformed gps_long in legacy DB.
        $kwarrans = [
            ['kode_kwarran' => '3201010', 'nama' => 'Nanggung', 'wilayah' => 'Wilayah I', 'jumlah_gudep' => 87, 'latitude' => -6.5977565, 'longitude' => 106.5397088],
            ['kode_kwarran' => '3201020', 'nama' => 'Leuwiliang', 'wilayah' => 'Wilayah I', 'jumlah_gudep' => 160, 'latitude' => -6.5767700, 'longitude' => 106.6357150],
            ['kode_kwarran' => '3201021', 'nama' => 'Leuwisadeng', 'wilayah' => 'Wilayah I', 'jumlah_gudep' => 89, 'latitude' => -6.5652560, 'longitude' => 106.6144980],
            ['kode_kwarran' => '3201030', 'nama' => 'Pamijahan', 'wilayah' => 'Wilayah I', 'jumlah_gudep' => 156, 'latitude' => -6.6716231, 'longitude' => 106.6638437],
            ['kode_kwarran' => '3201040', 'nama' => 'Cibungbulang', 'wilayah' => 'Wilayah I', 'jumlah_gudep' => 126, 'latitude' => -6.5744900, 'longitude' => 106.6669000],
            ['kode_kwarran' => '3201050', 'nama' => 'Ciampea', 'wilayah' => 'Wilayah II', 'jumlah_gudep' => 130, 'latitude' => -6.5460349, 'longitude' => 106.6910800],
            ['kode_kwarran' => '3201051', 'nama' => 'Tenjolaya', 'wilayah' => 'Wilayah III', 'jumlah_gudep' => 74, 'latitude' => -6.6627281, 'longitude' => 106.8546881],
            ['kode_kwarran' => '3201060', 'nama' => 'Dramaga', 'wilayah' => 'Wilayah III', 'jumlah_gudep' => 59, 'latitude' => -6.5757190, 'longitude' => 106.7379370],
            ['kode_kwarran' => '3201070', 'nama' => 'Ciomas', 'wilayah' => 'Wilayah III', 'jumlah_gudep' => 90, 'latitude' => -6.6024350, 'longitude' => 106.7653100],
            ['kode_kwarran' => '3201071', 'nama' => 'Tamansari', 'wilayah' => 'Wilayah III', 'jumlah_gudep' => 63, 'latitude' => -6.6448020, 'longitude' => 106.7656530],
            ['kode_kwarran' => '3201080', 'nama' => 'Cijeruk', 'wilayah' => 'Wilayah III', 'jumlah_gudep' => 78, 'latitude' => -6.4094208, 'longitude' => 106.8564480],
            ['kode_kwarran' => '3201081', 'nama' => 'Cigombong', 'wilayah' => 'Wilayah III', 'jumlah_gudep' => 104, 'latitude' => -6.7311989, 'longitude' => 106.7973520],
            ['kode_kwarran' => '3201090', 'nama' => 'Caringin', 'wilayah' => 'Wilayah III', 'jumlah_gudep' => 140, 'latitude' => -6.7038430, 'longitude' => 106.8248830],
            ['kode_kwarran' => '3201100', 'nama' => 'Ciawi', 'wilayah' => 'Wilayah III', 'jumlah_gudep' => 86, 'latitude' => -6.6621810, 'longitude' => 106.8531630],
            ['kode_kwarran' => '3201110', 'nama' => 'Cisarua', 'wilayah' => 'Wilayah III', 'jumlah_gudep' => 72, 'latitude' => -6.6806130, 'longitude' => 106.9342030],
            ['kode_kwarran' => '3201120', 'nama' => 'Megamendung', 'wilayah' => 'Wilayah III', 'jumlah_gudep' => 90, 'latitude' => -6.6548264, 'longitude' => 106.8622081],
            ['kode_kwarran' => '3201130', 'nama' => 'Sukaraja', 'wilayah' => 'Wilayah II', 'jumlah_gudep' => 93, 'latitude' => -6.5474170, 'longitude' => 106.8223060],
            ['kode_kwarran' => '3201140', 'nama' => 'Babakan Madang', 'wilayah' => 'Wilayah IV', 'jumlah_gudep' => 107, 'latitude' => -6.5709990, 'longitude' => 106.8657130],
            ['kode_kwarran' => '3201150', 'nama' => 'Sukamakmur', 'wilayah' => 'Wilayah IV', 'jumlah_gudep' => 86, 'latitude' => -6.5658290, 'longitude' => 106.9949810],
            ['kode_kwarran' => '3201160', 'nama' => 'Cariu', 'wilayah' => 'Wilayah IV', 'jumlah_gudep' => 57, 'latitude' => -6.5038540, 'longitude' => 107.1330840],
            ['kode_kwarran' => '3201161', 'nama' => 'Tanjungsari', 'wilayah' => 'Wilayah IV', 'jumlah_gudep' => 60, 'latitude' => -6.6055750, 'longitude' => 107.1490380],
            ['kode_kwarran' => '3201170', 'nama' => 'Jonggol', 'wilayah' => 'Wilayah IV', 'jumlah_gudep' => 140, 'latitude' => -6.4678430, 'longitude' => 107.0660560],
            ['kode_kwarran' => '3201180', 'nama' => 'Cileungsi', 'wilayah' => 'Wilayah IV', 'jumlah_gudep' => 198, 'latitude' => -6.3942255, 'longitude' => 106.9773606],
            ['kode_kwarran' => '3201181', 'nama' => 'Klapanunggal', 'wilayah' => 'Wilayah IV', 'jumlah_gudep' => 89, 'latitude' => -6.4499030, 'longitude' => 106.9358720],
            ['kode_kwarran' => '3201190', 'nama' => 'Gunung Putri', 'wilayah' => 'Wilayah IV', 'jumlah_gudep' => 218, 'latitude' => -6.4238380, 'longitude' => 106.9404410],
            ['kode_kwarran' => '3201200', 'nama' => 'Citeureup', 'wilayah' => 'Wilayah IV', 'jumlah_gudep' => 163, 'latitude' => -6.4869060, 'longitude' => 106.8787210],
            ['kode_kwarran' => '3201210', 'nama' => 'Cibinong', 'wilayah' => 'Wilayah IV', 'jumlah_gudep' => 276, 'latitude' => -6.4732710, 'longitude' => 106.8536880],
            ['kode_kwarran' => '3201220', 'nama' => 'Bojong Gede', 'wilayah' => 'Wilayah II', 'jumlah_gudep' => 179, 'latitude' => -6.4838160, 'longitude' => 106.7993480],
            ['kode_kwarran' => '3201221', 'nama' => 'Tajurhalang', 'wilayah' => 'Wilayah II', 'jumlah_gudep' => 106, 'latitude' => -6.4745000, 'longitude' => 106.7572580],
            ['kode_kwarran' => '3201230', 'nama' => 'Kemang', 'wilayah' => 'Wilayah II', 'jumlah_gudep' => 107, 'latitude' => -6.5138090, 'longitude' => 106.7545210],
            ['kode_kwarran' => '3201231', 'nama' => 'Rancabungur', 'wilayah' => 'Wilayah II', 'jumlah_gudep' => 61, 'latitude' => -6.5406840, 'longitude' => 106.7094720],
            ['kode_kwarran' => '3201240', 'nama' => 'Parung', 'wilayah' => 'Wilayah II', 'jumlah_gudep' => 105, 'latitude' => -6.4200470, 'longitude' => 106.7328470],
            ['kode_kwarran' => '3201241', 'nama' => 'Ciseeng', 'wilayah' => 'Wilayah II', 'jumlah_gudep' => 105, 'latitude' => null, 'longitude' => null],
            ['kode_kwarran' => '3201250', 'nama' => 'Gunung Sindur', 'wilayah' => 'Wilayah II', 'jumlah_gudep' => 108, 'latitude' => -6.3857790, 'longitude' => 106.6750570],
            ['kode_kwarran' => '3201260', 'nama' => 'Rumpin', 'wilayah' => 'Wilayah II', 'jumlah_gudep' => 124, 'latitude' => -6.4421620, 'longitude' => 106.6409010],
            ['kode_kwarran' => '3201270', 'nama' => 'Cigudeg', 'wilayah' => 'Wilayah I', 'jumlah_gudep' => 118, 'latitude' => -6.5476430, 'longitude' => 106.5326640],
            ['kode_kwarran' => '3201271', 'nama' => 'Sukajaya', 'wilayah' => 'Wilayah I', 'jumlah_gudep' => 53, 'latitude' => -6.5940620, 'longitude' => 106.4779770],
            ['kode_kwarran' => '3201280', 'nama' => 'Jasinga', 'wilayah' => 'Wilayah I', 'jumlah_gudep' => 88, 'latitude' => -6.4821568, 'longitude' => 106.4671062],
            ['kode_kwarran' => '3201290', 'nama' => 'Tenjo', 'wilayah' => 'Wilayah I', 'jumlah_gudep' => 78, 'latitude' => -6.3393210, 'longitude' => 106.4408040],
            ['kode_kwarran' => '3201300', 'nama' => 'Parung Panjang', 'wilayah' => 'Wilayah I', 'jumlah_gudep' => 117, 'latitude' => -6.3416680, 'longitude' => 106.5714670],
        ];

        DB::transaction(function () use ($leaders, $kwarrans): void {
            $leaderIds = [];
            foreach ($leaders as $leader) {
                $record = Leader::updateOrCreate(
                    ['nama' => $leader['nama'], 'jabatan' => $leader['jabatan']],
                    $leader,
                );
                $leaderIds[] = $record->id;
            }
            Leader::whereNotIn('id', $leaderIds)->delete();

            $codes = [];
            foreach ($kwarrans as $item) {
                Kwarran::updateOrCreate(
                    ['kode_kwarran' => $item['kode_kwarran']],
                    [
                        ...$item,
                        'ketua' => null,
                        'alamat_kantor' => null,
                        'telepon' => null,
                        // GAP-1: Official member counts per golongan unavailable in legacy DB.
                        'siaga' => 0,
                        'penggalang' => 0,
                        'penegak' => 0,
                        'pandega' => 0,
                        'total_anggota' => 0,
                        'status' => 'Aktif',
                    ],
                );
                $codes[] = $item['kode_kwarran'];
            }
            Kwarran::whereNotIn('kode_kwarran', $codes)->delete();
        });
    }

    /**
     * Local portal test accounts (Phase 1). Legacy app_md_user migration is deferred to Phase 2 (GAP-3).
     */
    private function seedPortalTestUsers(): void
    {
        $users = [
            [
                'name' => 'Administrator Kwarcab Bogor',
                'email' => 'admin@pramukakabbogor.or.id',
                'username' => 'kwarcab.admin',
                'nia' => '09.01.0001',
                'role' => 'kwarcab',
                'instansi' => 'Kwartir Cabang Gerakan Pramuka Kabupaten Bogor',
                'password' => Hash::make('scout2530@15cbo'),
            ],
            [
                'name' => 'Admin Kwarran Cibinong',
                'email' => 'cibinong@pramukakabbogor.or.id',
                'username' => 'kwaran.cibinong',
                'nia' => '09.01.0101',
                'role' => 'kwarran',
                'instansi' => 'Kwartir Ranting Cibinong',
                'password' => Hash::make('scout2530@15cbo'),
            ],
            [
                'name' => 'Pembina Gugus Depan 01.001',
                'email' => 'pembina@pramukakabbogor.or.id',
                'username' => 'gudep.01001',
                'nia' => '09.01.0801',
                'role' => 'gudep',
                'instansi' => 'Gugus Depan 01-001 / Pangkalan SMAN 1 Cibinong',
                'password' => Hash::make('scout2530@15cbo'),
            ],
        ];

        DB::transaction(function () use ($users): void {
            foreach ($users as $user) {
                User::updateOrCreate(
                    ['email' => $user['email']],
                    $user,
                );
            }
        });
    }
}
