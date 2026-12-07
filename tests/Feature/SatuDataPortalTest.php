<?php

namespace Tests\Feature;

use App\Models\Kwarran;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SatuDataPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_and_non_satudata_users_cannot_access_satudata_api(): void
    {
        $this->getJson('/portal/api/satudata/instansi/2')->assertUnauthorized();
        $this->getJson('/portal/api/satudata/gudep/1')->assertUnauthorized();

        $kwarranUser = User::factory()->create(['role' => 'kwarran']);

        $this->actingAs($kwarranUser)
            ->getJson('/portal/api/satudata/instansi/2')
            ->assertForbidden();

        $this->actingAs($kwarranUser)
            ->getJson('/portal/api/satudata/gudep/1')
            ->assertForbidden();
    }

    public function test_login_page_populates_satudata_dropdown_from_instansi_table(): void
    {
        $this->seedSatuDataTables();

        $response = $this->get('/portal/login?role=satudata');
        $response->assertOk();
        $response->assertViewHas('accountsByRole', function (array $accountsByRole): bool {
            $satudata = $accountsByRole['satudata'] ?? [];
            $labels = array_column($satudata, 'label');

            return in_array('KWARCAB KABUPATEN BOGOR', $labels, true)
                && in_array('KWARRAN CIBINONG', $labels, true)
                && ! in_array('KWARDA JABAR', $labels, true);
        });
    }

    public function test_satudata_user_can_login_with_instansi_id_and_md5_password_and_fetch_profiles(): void
    {
        $this->seedSatuDataTables();

        $captchaResponse = $this->get('/portal/login?role=satudata');
        $captchaResponse->assertOk();

        $session = $this->app['session.store'];
        $captchaAnswer = (string) $session->get('scout_captcha');

        $loginResponse = $this->post('/portal/login', [
            'role' => 'satudata',
            'identifier' => '10',
            'password' => 'rahasia-kwarran',
            'captcha' => $captchaAnswer,
        ]);

        $loginResponse->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
        $user = auth()->user();
        $this->assertSame('satudata', $user->role);
        $this->assertSame('satudata.10', $user->username);
        $this->assertSame('KWARRAN CIBINONG', $user->instansi);

        $this->get('/portal/dashboard')
            ->assertOk()
            ->assertSee('Portal Satu Data')
            ->assertSee('PROFIL KWARCAB');

        $this->getJson('/portal/api/satudata/instansi/10')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.instansi.name_instansi', 'KWARRAN CIBINONG')
            ->assertJsonPath('data.gudep_stats.total', 1);

        $this->getJson('/portal/api/satudata/gudep/1')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.gudep.name_gudep', 'GUDEP SMAN 1 CIBINONG')
            ->assertJsonPath('data.muda_total', 1);
    }

    public function test_satudata_login_rejects_wrong_password(): void
    {
        $this->seedSatuDataTables();

        $this->get('/portal/login?role=satudata')->assertOk();
        $captchaAnswer = (string) $this->app['session.store']->get('scout_captcha');

        $response = $this->from('/portal/login?role=satudata')->post('/portal/login', [
            'role' => 'satudata',
            'identifier' => '10',
            'password' => 'password-salah',
            'captcha' => $captchaAnswer,
        ]);

        $response->assertRedirect('/portal/login?role=satudata');
        $response->assertSessionHasErrors('identifier');
        $this->assertGuest();
    }

    public function test_home_page_resolves_kwarran_leader_photos_from_upl_folder(): void
    {
        $this->seedSatuDataTables();

        Kwarran::create([
            'kode_kwarran' => '3201010',
            'nama' => 'Cibinong',
            'wilayah' => 'Wilayah IV',
            'ketua' => 'Ketua Lama',
            'jumlah_gudep' => 1,
            'status' => 'Aktif',
        ]);

        Schema::create('app_md_pandujab', function (Blueprint $table): void {
            $table->integer('id_pandujab')->primary();
            $table->string('name_pandujab');
            $table->tinyInteger('flag_del')->default(0);
        });

        Schema::create('app_md_kwartirsdm', function (Blueprint $table): void {
            $table->integer('id_kwartirsdm')->primary();
            $table->integer('id_instansi');
            $table->integer('id_pandujab');
            $table->string('name_kwartirsdm');
            $table->integer('order_kwartirsdm')->default(1);
            $table->string('foto')->nullable();
            $table->tinyInteger('flag_del')->default(0);
        });

        DB::table('app_md_pandujab')->insert([
            ['id_pandujab' => 1, 'name_pandujab' => 'KETUA MABIRAN', 'flag_del' => 0],
            ['id_pandujab' => 2, 'name_pandujab' => 'KETUA KWARRAN', 'flag_del' => 0],
        ]);

        DB::table('app_md_kwartirsdm')->insert([
            [
                'id_kwartirsdm' => 75,
                'id_instansi' => 10,
                'id_pandujab' => 1,
                'name_kwartirsdm' => 'ICANG ALIUDIN',
                'order_kwartirsdm' => 1,
                'foto' => null,
                'flag_del' => 0,
            ],
            [
                'id_kwartirsdm' => 35,
                'id_instansi' => 10,
                'id_pandujab' => 2,
                'name_kwartirsdm' => 'SUPRIYATI',
                'order_kwartirsdm' => 2,
                'foto' => null,
                'flag_del' => 0,
            ],
        ]);

        $response = $this->get('/');
        $response->assertOk();
        $response->assertViewHas('kwarrans', function ($kwarrans): bool {
            $cibinong = $kwarrans->firstWhere('nama', 'Cibinong');

            return $cibinong !== null
                && $cibinong->ketua_mabiran_foto === 'storage/upl/kwartirsdm_foto/kwartirsdm_75.jpg'
                && $cibinong->ketua_kwarran_foto === 'storage/upl/kwartirsdm_foto/kwartirsdm_35.jpg';
        });
    }

    private function seedSatuDataTables(): void
    {
        Schema::create('app_md_user', function (Blueprint $table): void {
            $table->integer('id_user')->primary();
            $table->string('name_user')->default('');
            $table->string('login_user')->default('');
            $table->string('level_user')->default('KWARRAN');
            $table->string('pswd')->default('');
            $table->tinyInteger('flag_del')->default(0);
        });

        Schema::create('app_md_panduwil', function (Blueprint $table): void {
            $table->integer('id_panduwil')->primary();
            $table->string('name_panduwil');
        });

        Schema::create('app_md_kec', function (Blueprint $table): void {
            $table->integer('id_kec')->primary();
            $table->string('name_kec');
        });

        Schema::create('app_md_instansi', function (Blueprint $table): void {
            $table->integer('id_instansi')->primary();
            $table->string('name_instansi');
            $table->string('cat_instansi')->default('KWARRAN');
            $table->integer('id_panduwil')->default(1);
            $table->integer('id_kec')->default(0);
            $table->string('no_sk')->default('-');
            $table->string('tgl_sk')->default('-');
            $table->string('masa_bakti')->default('-');
            $table->string('addr_instansi')->default('-');
            $table->string('telp_instansi')->default('-');
            $table->string('mail_instansi')->default('-');
            $table->string('status_aktif')->default('AKTIF');
            $table->string('st_pswd')->nullable();
            $table->string('gps_lat')->nullable();
            $table->string('gps_long')->nullable();
            $table->string('pict_instansi')->nullable();
            $table->tinyInteger('flag_del')->default(0);
        });

        Schema::create('app_md_gudepjenjang', function (Blueprint $table): void {
            $table->integer('id_gudepjenjang')->primary();
            $table->string('name_gudepjenjang');
            $table->tinyInteger('flag_del')->default(0);
        });

        Schema::create('app_md_pandulevel', function (Blueprint $table): void {
            $table->integer('id_pandulevel')->primary();
            $table->string('name_pandulevel');
            $table->tinyInteger('flag_del')->default(0);
        });

        Schema::create('app_md_gudep', function (Blueprint $table): void {
            $table->integer('id_gudep')->primary();
            $table->integer('id_instansi');
            $table->string('name_gudep');
            $table->string('no_gudep_pa')->default('-');
            $table->string('no_gudep_pi')->default('-');
            $table->integer('id_gudepjenjang')->default(1);
            $table->string('st_pangkalan')->default('-');
            $table->string('st_aktif')->default('AKTIF');
            $table->integer('thn_berdiri')->default(0);
            $table->string('str_kec')->nullable();
            $table->string('str_desa')->nullable();
            $table->string('gudep_addr')->nullable();
            $table->string('gudep_telp')->default('-');
            $table->string('gudep_mail')->default('-');
            $table->string('gudep_web')->default('-');
            $table->string('gudep_pict')->nullable();
            $table->string('gps_lat')->nullable();
            $table->string('gps_long')->nullable();
            $table->tinyInteger('flag_del')->default(0);
        });

        Schema::create('app_md_anggota', function (Blueprint $table): void {
            $table->integer('id_anggota')->primary();
            $table->string('no_nia')->default('-');
            $table->string('name_anggota')->default('');
            $table->integer('id_instansi')->default(10);
            $table->integer('id_gudep')->default(1);
            $table->integer('id_pandulevel')->default(2);
            $table->string('jenis_anggota')->default('MUDA');
            $table->string('jenis_kel')->default('LAKI-LAKI');
            $table->string('status_aktif')->default('AKTIF');
            $table->tinyInteger('flag_del')->default(0);
        });

        DB::table('app_md_panduwil')->insert([
            'id_panduwil' => 4,
            'name_panduwil' => 'Wilayah IV',
        ]);

        DB::table('app_md_instansi')->insert([
            [
                'id_instansi' => 1,
                'name_instansi' => 'KWARDA JABAR',
                'cat_instansi' => 'KWARDA',
                'id_panduwil' => 0,
                'st_pswd' => md5('ignored'),
                'gps_lat' => null,
                'gps_long' => null,
                'flag_del' => 0,
            ],
            [
                'id_instansi' => 2,
                'name_instansi' => 'KWARCAB KABUPATEN BOGOR',
                'cat_instansi' => 'KWARCAB',
                'id_panduwil' => 0,
                'st_pswd' => md5('rahasia-kwarcab'),
                'gps_lat' => '-6.479',
                'gps_long' => '106.824',
                'flag_del' => 0,
            ],
            [
                'id_instansi' => 10,
                'name_instansi' => 'KWARRAN CIBINONG',
                'cat_instansi' => 'KWARRAN',
                'id_panduwil' => 4,
                'st_pswd' => md5('rahasia-kwarran'),
                'gps_lat' => '-6.473271',
                'gps_long' => '106.853688',
                'flag_del' => 0,
            ],
        ]);

        DB::table('app_md_gudepjenjang')->insert([
            'id_gudepjenjang' => 3,
            'name_gudepjenjang' => 'SMA / Sederajat',
            'flag_del' => 0,
        ]);

        DB::table('app_md_gudep')->insert([
            'id_gudep' => 1,
            'id_instansi' => 10,
            'name_gudep' => 'GUDEP SMAN 1 CIBINONG',
            'no_gudep_pa' => '01-001',
            'no_gudep_pi' => '01-002',
            'id_gudepjenjang' => 3,
            'st_pangkalan' => 'SMAN 1 CIBINONG',
            'st_aktif' => 'AKTIF',
            'str_kec' => 'CIBINONG',
            'str_desa' => 'CIRIUNG',
            'gps_lat' => '-6.475',
            'gps_long' => '106.855',
            'flag_del' => 0,
        ]);

        DB::table('app_md_anggota')->insert([
            'id_anggota' => 1,
            'no_nia' => '09.01.001',
            'name_anggota' => 'BUDI SANTOSO',
            'id_instansi' => 10,
            'id_gudep' => 1,
            'id_pandulevel' => 2,
            'jenis_anggota' => 'MUDA',
            'jenis_kel' => 'LAKI-LAKI',
            'status_aktif' => 'AKTIF',
            'flag_del' => 0,
        ]);
    }
}
