<?php

namespace Tests\Feature;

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
    }

    /**
     * Test API returns 40 kwarrans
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
            'password' => 'password',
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
}
