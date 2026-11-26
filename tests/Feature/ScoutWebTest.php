<?php

namespace Tests\Feature;

use App\Models\Kwarran;
use App\Models\Leader;
use App\Models\User;
use Database\Seeders\ScoutDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScoutWebTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ScoutDataSeeder::class);
    }

    /**
     * Test public home page loads correctly as default route
     */
    public function test_home_page_is_public_default_and_renders_correctly(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Smart', false);
        $response->assertSee('Scout', false);
        $response->assertSee('Pimpinan Gerakan Pramuka Kabupaten Bogor', false);
        $response->assertSee('DATA 40 KECAMATAN', false);
        $response->assertSee('Satu Data Pramuka Kabupaten Bogor', false);
        $response->assertSee('Portal e-Pusda Kwarcab Kabupaten Bogor', false);
        $response->assertSee('Lokasi & Kontak Kwarcab', false);
        $response->assertSee('WILAYAH I', false);
        $response->assertSee('WILAYAH IV', false);
        $response->assertDontSee('WILAYAH 5', false);
        $response->assertSee('Data anggota per golongan (Siaga/Penggalang/Penegak/Pandega) belum tersedia dari database legacy', false);
        $response->assertSee(route('portal.login.form'), false);
        $response->assertSee('hero-pramuka-bogor.jpg', false);
        $response->assertSee('hero-pramuka-kemah.jpg', false);
        $response->assertSee('hero-pramuka-bakti.jpg', false);
        $response->assertSee('images/leaders/ka_mabicab.png', false);
        $response->assertSee('images/leaders/ka_kwarcab.png', false);
        $response->assertSee('data-route-veil="login"', false);
        $response->assertSee('scoutMapRuntime', false);
        $response->assertSee('isPointInGeometry', false);
        $response->assertDontSee('Api Unggun Pramuka', false);
        $response->assertDontSee('epusda-login-modal-title', false);

        // Footer should not duplicate the CSV download button from Satu Data
        $html = $response->getContent();
        $footerPos = strpos($html, '<footer');
        $this->assertNotFalse($footerPos);
        $footerHtml = substr($html, $footerPos);
        $this->assertStringNotContainsString(route('export.csv'), $footerHtml);
    }

    /**
     * Test dedicated Portal e-Pusda login page renders cleanly and handles redirects
     */
    public function test_dedicated_portal_login_page_renders_and_handles_redirects(): void
    {
        $guestDashboard = $this->get('/portal/dashboard');
        $guestDashboard->assertRedirect(route('portal.login.form'));

        $loginPage = $this->get('/portal/login?role=kwarran');
        $loginPage->assertStatus(200);
        $loginPage->assertSee('Masuk ke Portal e-Pusda', false);
        $loginPage->assertSee('Kode Keamanan (4 Digit)', false);
        $loginPage->assertSee('data-route-veil="home"', false);
        $loginPage->assertSee('kwarran', false);
        $this->assertNotEmpty(session('scout_captcha'));

        $user = User::where('email', 'admin@pramukakabbogor.or.id')->firstOrFail();
        $authenticatedLoginPage = $this->actingAs($user)->get('/portal/login');
        $authenticatedLoginPage->assertRedirect(route('dashboard'));
    }

    /**
     * Test API returns 40 kwarrans and filters Roman Wilayah I-IV correctly
     */
    public function test_api_kwarrans_returns_data(): void
    {
        $response = $this->get('/api/kwarrans');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'status',
            'count',
            'data' => [
                '*' => [
                    'id',
                    'kode_kwarran',
                    'nama',
                    'wilayah',
                    'ketua',
                    'jumlah_gudep',
                    'siaga',
                    'penggalang',
                    'penegak',
                    'pandega',
                    'total_anggota',
                    'latitude',
                    'longitude',
                ],
            ],
        ]);
        $this->assertEquals(40, $response->json('count'));

        $wilayahOne = $this->get('/api/kwarrans?wilayah=Wilayah%20I');
        $wilayahOne->assertStatus(200);
        $this->assertSame(10, $wilayahOne->json('count'));

        $removedWilayahFive = $this->get('/api/kwarrans?wilayah=Wilayah%205');
        $removedWilayahFive->assertStatus(200);
        $this->assertSame(0, $removedWilayahFive->json('count'));
    }

    /**
     * Test CSV export stream
     */
    public function test_export_csv_downloads_file(): void
    {
        $response = $this->get('/export/csv');

        $response->assertStatus(200);
        $this->assertTrue(str_contains($response->headers->get('content-type'), 'text/csv'));
    }

    /**
     * Test SQL injection prevention & invalid login
     */
    public function test_login_with_malicious_input_fails_safely(): void
    {
        session(['scout_captcha' => '1234']);

        // Testing typical SQL injection payloads
        $response = $this->post('/portal/login', [
            'role' => 'kwarcab',
            'identifier' => "' OR '1'='1",
            'password' => "' OR '1'='1",
            'captcha' => '1234',
        ]);

        $response->assertStatus(302);
        $response->assertSessionHasErrors(['identifier']);
        $this->assertGuest();
    }

    /**
     * Test login with valid credentials succeeds
     */
    public function test_login_with_valid_credentials_redirects_to_dashboard(): void
    {
        session(['scout_captcha' => '9999']);

        $response = $this->post('/portal/login', [
            'role' => 'kwarcab',
            'identifier' => 'admin@pramukakabbogor.or.id',
            'password' => 'scout2530@15cbo',
            'captcha' => '9999',
        ]);

        $response->assertStatus(302);
        $response->assertRedirect('/portal/dashboard');
        $this->assertAuthenticated();

        // Check dashboard access
        $dashboardResponse = $this->get('/portal/dashboard');
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSee('Portal e-Pusda', false);
    }

    /**
     * Test Kwarran login with username redirects to Desk Kwarran page
     */
    public function test_kwarran_login_with_username_renders_kwarran_desk(): void
    {
        session(['scout_captcha' => '8888']);

        $response = $this->post('/portal/login', [
            'role' => 'kwarran',
            'identifier' => 'kwaran.cibinong',
            'password' => 'scout2530@15cbo',
            'captcha' => '8888',
        ]);

        $response->assertStatus(302);
        $response->assertRedirect('/portal/dashboard');
        $this->assertAuthenticated();

        $dashboardResponse = $this->get('/portal/dashboard');
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSee('INFORMASI PRAMUKA', false);
        $dashboardResponse->assertSee('DATABASE KWARTIR', false);
        $dashboardResponse->assertSee('PENGURUS KWARTIR', false);
        $dashboardResponse->assertSee('DATABASE GUDEP', false);
        $dashboardResponse->assertSee('PENGURUS GUDEP', false);
        $dashboardResponse->assertSee('ANGGOTA MUDA', false);
        $dashboardResponse->assertSee('ANGGOTA DEWASA', false);
        $dashboardResponse->assertSee('Kwartir Ranting Cibinong', false);
    }

    /**
     * Test ScoutDataSeeder is idempotent and enforces 40 kwarrans / 4,440 gudep / 6 leaders
     */
    public function test_scout_data_seeder_is_idempotent(): void
    {
        $this->seed(ScoutDataSeeder::class);

        $this->assertSame(6, Leader::count());
        $this->assertSame(40, Kwarran::count());
        $this->assertSame(4440, (int) Kwarran::sum('jumlah_gudep'));
        $this->assertSame(0, (int) Kwarran::sum('total_anggota'));
        $this->assertSame(3, User::count());
    }
}
