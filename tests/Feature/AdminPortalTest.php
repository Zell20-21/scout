<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\AnggotaExcelService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;
use ZipArchive;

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

    public function test_kwarcab_admin_can_download_empty_excel_template_for_muda_and_dewasa(): void
    {
        $this->seedMinimalLegacyTables();

        DB::table('app_md_pandulevel')->insert([
            ['id_pandulevel' => 2, 'name_pandulevel' => 'PENGGALANG', 'comt_pandulevel' => 'MUDA', 'flag_del' => 0],
            ['id_pandulevel' => 6, 'name_pandulevel' => 'PEMBINA', 'comt_pandulevel' => 'DEWASA', 'flag_del' => 0],
        ]);

        $admin = User::factory()->create([
            'name' => 'Admin Smartscout',
            'username' => 'smartscout.admin',
            'role' => 'kwarcab',
        ]);

        $response = $this->actingAs($admin)
            ->get('/portal/api/admin/anggota/template?jenis=MUDA');

        $response->assertOk();
        $this->assertStringContainsString(
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            (string) $response->headers->get('Content-Type')
        );

        $file = $response->getFile();
        $zip = new ZipArchive;
        $this->assertTrue($zip->open($file->getPathname()) === true);
        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $refXml = $zip->getFromName('xl/worksheets/sheet2.xml');
        $zip->close();

        $this->assertIsString($sheetXml);
        $this->assertIsString($refXml);
        foreach ((new AnggotaExcelService)->columnsFor('MUDA') as $heading) {
            $this->assertStringContainsString(htmlspecialchars($heading, ENT_XML1 | ENT_QUOTES, 'UTF-8'), $sheetXml);
        }
        $this->assertStringContainsString('INPUTAN DATA ANGGOTA MUDA', $sheetXml);
        $this->assertStringContainsString('>Status<', $sheetXml);
        $this->assertStringContainsString('AKTIF,TIDAK AKTIF', $sheetXml);
        $this->assertStringContainsString('<row r="3"><c r="A3" s="5"/>', $sheetXml);
        $this->assertStringContainsString('<row r="1000"><c r="A1000" s="5"/>', $sheetXml);
        $this->assertStringContainsString('showGridLines="1"', $sheetXml);
        $this->assertStringContainsString('<dataValidations', $sheetXml);
        $this->assertStringContainsString('sqref="H3:H1000"', $sheetXml);
        $this->assertStringContainsString('YYYY-MM-DD', $sheetXml);
        $this->assertStringContainsString('Contoh: 2024', $sheetXml);
        $this->assertStringContainsString('Referensi!$A$2:$A$2', $sheetXml);
        $this->assertStringContainsString('Referensi!$B$2:$B$2', $sheetXml);
        $this->assertStringContainsString('Referensi!$C$2:$C$2', $sheetXml);
        $this->assertStringContainsString('KWARRAN CIBINONG', $refXml);
        $this->assertStringContainsString('GUDEP SMAN 1 CIBINONG', $refXml);
        $this->assertStringContainsString('PENGGALANG', $refXml);
        $this->assertStringNotContainsString('PEMBINA', $refXml);

        $this->actingAs($admin)
            ->postJson('/portal/api/admin/anggota/import', [
                'jenis' => 'DEWASA',
                'file' => new UploadedFile($file->getPathname(), 'inputan-anggota-muda.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true),
            ])
            ->assertStatus(422)
            ->assertJsonPath('status', 'error')
            ->assertJsonFragment(['message' => 'File Excel ini adalah template Anggota Muda, bukan Anggota Dewasa. Silakan unggah di tab Anggota Muda.']);

        $dewasaResponse = $this->actingAs($admin)
            ->get('/portal/api/admin/anggota/template?jenis=DEWASA');

        $dewasaResponse->assertOk()
            ->assertDownload('inputan-anggota-dewasa.xlsx');

        $dewasaZip = new ZipArchive;
        $this->assertTrue($dewasaZip->open($dewasaResponse->getFile()->getPathname()) === true);
        $dewasaSheetXml = $dewasaZip->getFromName('xl/worksheets/sheet1.xml');
        $dewasaZip->close();

        $this->assertIsString($dewasaSheetXml);
        $this->assertStringContainsString('INPUTAN DATA ANGGOTA DEWASA', $dewasaSheetXml);
        $this->assertStringContainsString('2023-2028', $dewasaSheetXml);
        foreach ((new AnggotaExcelService)->columnsFor('DEWASA') as $heading) {
            $this->assertStringContainsString(htmlspecialchars($heading, ENT_XML1 | ENT_QUOTES, 'UTF-8'), $dewasaSheetXml);
        }
        $this->assertStringNotContainsString('>Gudep<', $dewasaSheetXml);
    }

    public function test_kwarcab_admin_can_import_anggota_muda_and_dewasa_from_csv(): void
    {
        $this->seedMinimalLegacyTables();

        DB::table('app_md_pandulevel')->insert([
            ['id_pandulevel' => 2, 'name_pandulevel' => 'PENGGALANG', 'comt_pandulevel' => 'MUDA', 'flag_del' => 0],
            ['id_pandulevel' => 6, 'name_pandulevel' => 'PEMBINA', 'comt_pandulevel' => 'DEWASA', 'flag_del' => 0],
        ]);

        $admin = User::factory()->create([
            'name' => 'Admin Smartscout',
            'username' => 'smartscout.admin',
            'role' => 'kwarcab',
        ]);

        $csvMuda = implode("\n", [
            'Nomor Anggota,Nama Lengkap,Jenis Kelamin,Tempat Lahir,Tanggal Lahir,Kwartir,Gudep / Unit Tugas,Status,Gol/Kategori',
            '0901.01.001,Budi Santoso,LAKI-LAKI,BOGOR,2011-05-12,KWARRAN CIBINONG,GUDEP SMAN 1 CIBINONG,AKTIF,PENGGALANG',
        ]);

        $this->actingAs($admin)
            ->postJson('/portal/api/admin/anggota/import', [
                'jenis' => 'MUDA',
                'file' => UploadedFile::fake()->createWithContent('anggota-muda.csv', $csvMuda),
            ])
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('imported', 1);

        $this->assertDatabaseHas('app_md_anggota', [
            'name_anggota' => 'Budi Santoso',
            'jenis_anggota' => 'MUDA',
            'id_instansi' => 10,
            'id_gudep' => 1,
            'id_pandulevel' => 2,
        ]);

        $csvDewasa = implode("\n", [
            'Nomor Anggota;Nama Lengkap;Jenis Kelamin;Tempat Lahir;Tanggal Lahir;Kwartir;Gudep / Unit Tugas;Status;Gol/Kategori',
            '0901.02.002;Siti Aminah;PEREMPUAN;BOGOR;1988-08-17;KWARRAN CIBINONG;Kwarran Cibinong;AKTIF;PEMBINA',
        ]);

        $this->actingAs($admin)
            ->postJson('/portal/api/admin/anggota/import', [
                'jenis' => 'DEWASA',
                'file' => UploadedFile::fake()->createWithContent('anggota-dewasa.csv', $csvDewasa),
            ])
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('imported', 1);

        $this->assertDatabaseHas('app_md_anggota', [
            'name_anggota' => 'Siti Aminah',
            'jenis_anggota' => 'DEWASA',
            'jenis_kel' => 'PEREMPUAN',
            'id_pandulevel' => 6,
        ]);

        $incompleteCsv = implode("\n", [
            'Nomor Anggota,Nama Lengkap,Jenis Kelamin,Tempat Lahir,Tanggal Lahir,Kwartir,Gudep / Unit Tugas,Status,Gol/Kategori',
            '0901.01.003,Andi Wijaya,LAKI-LAKI,BOGOR,2011-05-12,KWARRAN CIBINONG,,AKTIF,PENGGALANG',
            '0901.01.004,,PEREMPUAN,BOGOR,2011-06-15,KWARRAN CIBINONG,GUDEP SMAN 1 CIBINONG,AKTIF,',
        ]);

        $this->actingAs($admin)
            ->postJson('/portal/api/admin/anggota/import', [
                'jenis' => 'MUDA',
                'file' => UploadedFile::fake()->createWithContent('incomplete.csv', $incompleteCsv),
            ])
            ->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('imported', 2);

        $duplicateCsv = implode("\n", [
            'Nama Lengkap',
            'Andi Wijaya',
        ]);

        $this->actingAs($admin)
            ->postJson('/portal/api/admin/anggota/import', [
                'jenis' => 'MUDA',
                'file' => UploadedFile::fake()->createWithContent('duplicate.csv', $duplicateCsv),
            ])
            ->assertStatus(422)
            ->assertJsonPath('status', 'error');
    }

    public function test_kwarcab_admin_can_import_anggota_muda_from_xlsx_template(): void
    {
        $this->seedMinimalLegacyTables();

        DB::table('app_md_pandulevel')->insert([
            ['id_pandulevel' => 2, 'name_pandulevel' => 'PENGGALANG', 'comt_pandulevel' => 'MUDA', 'flag_del' => 0],
        ]);

        $admin = User::factory()->create([
            'name' => 'Admin Smartscout',
            'username' => 'smartscout.admin',
            'role' => 'kwarcab',
        ]);

        $templateResponse = $this->actingAs($admin)
            ->get('/portal/api/admin/anggota/template?jenis=MUDA');
        $templateResponse->assertOk();

        $xlsxPath = tempnam(sys_get_temp_dir(), 'muda_test_').'.xlsx';
        copy($templateResponse->getFile()->getPathname(), $xlsxPath);

        $zip = new ZipArchive;
        $this->assertTrue($zip->open($xlsxPath) === true);
        $sheetXml = (string) $zip->getFromName('xl/worksheets/sheet1.xml');

        $cols = (new AnggotaExcelService)->columnsFor('MUDA');
        $values = [
            'CIBINONG',
            'CIRIUNG',
            'KWARRAN CIBINONG',
            '0901.99.001',
            'RINA PRAMUKA',
            'PEREMPUAN',
            'BOGOR',
            '2012-03-14',
            'Jl. Tegar Beriman',
            'rina@example.com',
            '08123456789',
            'AKTIF',
            'PENGGALANG',
            'GUDEP SMAN 1 CIBINONG',
            '2024',
            'RAMU',
            '3',
            'Aktif latihan',
        ];
        $cellsXml = '';
        foreach ($cols as $idx => $heading) {
            $colLetter = chr(65 + $idx);
            $val = htmlspecialchars($values[$idx] ?? '-', ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $cellsXml .= '<c r="'.$colLetter.'4" t="inlineStr"><is><t>'.$val.'</t></is></c>';
        }
        $sheetXml = str_replace('</sheetData>', '<row r="4">'.$cellsXml.'</row></sheetData>', $sheetXml);
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);
        $zip->close();

        $this->actingAs($admin)
            ->postJson('/portal/api/admin/anggota/import', [
                'jenis' => 'MUDA',
                'file' => new UploadedFile($xlsxPath, 'anggota-muda.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true),
            ])
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('imported', 1);

        @unlink($xlsxPath);

        $this->assertDatabaseHas('app_md_anggota', [
            'name_anggota' => 'RINA PRAMUKA',
            'jenis_anggota' => 'MUDA',
            'id_instansi' => 10,
            'id_gudep' => 1,
            'id_pandulevel' => 2,
        ]);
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
            $table->string('no_nia')->default('-');
            $table->string('name_anggota')->default('');
            $table->string('tempat_lahir')->default('BOGOR');
            $table->string('tgl_lahir')->default('2010-01-01');
            $table->integer('id_instansi')->default(10);
            $table->integer('id_gudep')->default(1);
            $table->integer('id_pandulevel')->default(2);
            $table->string('jenis_anggota')->default('MUDA');
            $table->string('jenis_kel')->default('LAKI-LAKI');
            $table->string('status_aktif')->default('AKTIF');
            $table->string('comt_anggota')->default('-');
            $table->string('addr_anggota')->default('-');
            $table->integer('id_kec')->default(0);
            $table->integer('id_kel')->default(0);
            $table->string('email_anggota')->default('-');
            $table->string('telp_anggota')->default('-');
            $table->integer('id_pandusku')->default(0);
            $table->integer('jum_skk')->default(0);
            $table->integer('tahun_masuk')->default(2026);
            $table->string('unit_tugas')->default('');
            $table->string('sertifikasi')->default('-');
            $table->string('masa_bakti')->default('-');
            $table->integer('id_user')->default(0);
            $table->timestamp('tgl_data')->nullable();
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
