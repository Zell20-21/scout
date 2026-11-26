<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_admin_api_endpoints(): void
    {
        $this->getJson('/portal/api/admin/overview')->assertUnauthorized();
        $this->getJson('/portal/api/admin/gudeps?map_mode=clusters')->assertUnauthorized();
    }

    public function test_non_kwarcab_user_receives_forbidden_on_admin_api(): void
    {
        $kwarranUser = User::factory()->create(['role' => 'kwarran']);

        $this->actingAs($kwarranUser)
            ->getJson('/portal/api/admin/overview')
            ->assertForbidden();
    }

    public function test_kwarcab_admin_can_view_dashboard_and_gudep_clusters_and_pins(): void
    {
        $this->seedMinimalLegacyTables();

        $admin = User::factory()->create([
            'name' => 'Admin Smartscout',
            'username' => 'smartscout.admin',
            'role' => 'kwarcab',
        ]);

        $this->actingAs($admin)
            ->get('/portal/dashboard')
            ->assertOk()
            ->assertSee('INFORMASI PRAMUKA')
            ->assertSee('DATABASE GUDEP');

        $this->actingAs($admin)
            ->getJson('/portal/api/admin/gudeps?map_mode=clusters')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('clusters.0.total_gudep', 1);

        $this->actingAs($admin)
            ->getJson('/portal/api/admin/gudeps?map_mode=pins&instansi_id=10')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('pins.0.name_gudep', 'GUDEP SMAN 1 CIBINONG');
    }

    private function seedMinimalLegacyTables(): void
    {
        Schema::create('app_md_user', function (Blueprint $table): void {
            $table->integer('id_user')->primary();
            $table->string('login_user');
            $table->tinyInteger('flag_del')->default(0);
        });

        Schema::create('app_md_panduwil', function (Blueprint $table): void {
            $table->integer('id_panduwil')->primary();
            $table->string('name_panduwil');
        });

        Schema::create('app_md_instansi', function (Blueprint $table): void {
            $table->integer('id_instansi')->primary();
            $table->string('name_instansi');
            $table->string('cat_instansi');
            $table->integer('id_panduwil');
            $table->string('addr_instansi')->nullable();
            $table->integer('id_kec')->default(0);
            $table->string('telp_instansi')->nullable();
            $table->string('mail_instansi')->nullable();
            $table->string('status_aktif')->default('AKTIF');
            $table->string('gps_lat')->nullable();
            $table->string('gps_long')->nullable();
            $table->tinyInteger('flag_del')->default(0);
        });

        Schema::create('app_md_gudepjenjang', function (Blueprint $table): void {
            $table->integer('id_gudepjenjang')->primary();
            $table->string('name_gudepjenjang');
            $table->tinyInteger('flag_del')->default(0);
        });

        Schema::create('app_md_pandujab', function (Blueprint $table): void {
            $table->integer('id_pandujab')->primary();
            $table->string('name_pandujab');
            $table->tinyInteger('flag_del')->default(0);
        });

        Schema::create('app_md_pandulevel', function (Blueprint $table): void {
            $table->integer('id_pandulevel')->primary();
            $table->string('name_pandulevel');
            $table->string('comt_pandulevel')->default('MUDA');
            $table->tinyInteger('flag_del')->default(0);
        });

        Schema::create('app_md_gudep', function (Blueprint $table): void {
            $table->integer('id_gudep')->primary();
            $table->integer('id_instansi');
            $table->string('name_gudep');
            $table->string('no_gudep_pa')->default('0');
            $table->string('no_gudep_pi')->default('0');
            $table->integer('id_gudepjenjang')->default(1);
            $table->string('st_pangkalan')->default('-');
            $table->string('st_aktif')->default('AKTIF');
            $table->string('str_kec')->nullable();
            $table->string('str_desa')->nullable();
            $table->string('gudep_addr')->nullable();
            $table->string('gps_lat')->nullable();
            $table->string('gps_long')->nullable();
            $table->integer('jum_pembina')->default(0);
            $table->integer('jum_pelatih')->default(0);
            $table->integer('jum_siswa')->default(0);
            $table->tinyInteger('flag_del')->default(0);
        });

        Schema::create('app_md_anggota', function (Blueprint $table): void {
            $table->integer('id_anggota')->primary();
            $table->integer('id_instansi')->default(10);
            $table->integer('id_gudep')->default(1);
            $table->integer('id_pandulevel')->default(2);
            $table->string('jenis_anggota')->default('MUDA');
            $table->string('jenis_kel')->default('LAKI-LAKI');
            $table->string('status_aktif')->default('AKTIF');
            $table->tinyInteger('flag_del')->default(0);
        });

        DB::table('app_md_panduwil')->insert(['id_panduwil' => 4, 'name_panduwil' => 'Wilayah IV']);
        DB::table('app_md_instansi')->insert([
            'id_instansi' => 10,
            'name_instansi' => 'KWARRAN CIBINONG',
            'cat_instansi' => 'KWARRAN',
            'id_panduwil' => 4,
            'status_aktif' => 'AKTIF',
            'gps_lat' => '-6.473271',
            'gps_long' => '106.853688',
            'flag_del' => 0,
        ]);
        DB::table('app_md_gudepjenjang')->insert(['id_gudepjenjang' => 3, 'name_gudepjenjang' => 'SMA / Sederajat', 'flag_del' => 0]);
        DB::table('app_md_gudep')->insert([
            'id_gudep' => 1,
            'id_instansi' => 10,
            'name_gudep' => 'GUDEP SMAN 1 CIBINONG',
            'id_gudepjenjang' => 3,
            'st_pangkalan' => 'SMAN 1 CIBINONG',
            'st_aktif' => 'AKTIF',
            'str_kec' => 'CIBINONG',
            'str_desa' => 'CIRIUNG',
            'gps_lat' => '-6.475',
            'gps_long' => '106.855',
            'flag_del' => 0,
        ]);
    }
}
