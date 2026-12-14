<?php

namespace App\Http\Controllers;

use App\Models\Kwarran;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman masuk khusus Portal e-Pusda.
     */
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        if (! session()->has('scout_captcha')) {
            session(['scout_captcha' => strval(rand(1000, 9999))]);
        }

        $captchaCode = (string) session('scout_captcha');
        $totalKwarran = Schema::hasTable('kwarrans') ? Kwarran::count() : 0;
        $totalGudep = Schema::hasTable('kwarrans') ? (int) Kwarran::sum('jumlah_gudep') : 0;

        if ($totalKwarran === 0 || $totalGudep === 0) {
            $connection = $this->resolveLegacyConnection();
            if ($connection) {
                if ($totalKwarran === 0 && Schema::connection($connection)->hasTable('app_md_instansi')) {
                    $totalKwarran = DB::connection($connection)
                        ->table('app_md_instansi')
                        ->where('flag_del', 0)
                        ->where('cat_instansi', 'KWARRAN')
                        ->count();
                }
                if ($totalGudep === 0 && Schema::connection($connection)->hasTable('app_md_gudep')) {
                    $totalGudep = DB::connection($connection)
                        ->table('app_md_gudep')
                        ->where('flag_del', 0)
                        ->count();
                }
            }
        }

        $portalSummary = [
            'total_kwarran' => $totalKwarran,
            'total_gudep' => $totalGudep,
        ];

        $accountsByRole = $this->getLoginAccountsByRole();

        return view('auth.login', compact('captchaCode', 'portalSummary', 'accountsByRole'));
    }

    /**
     * Proses Login ke Portal e-Pusda.
     * Mendukung autentikasi dari tabel `users` maupun sinkronisasi langsung
     * dengan tabel `app_md_user` pada database localhost.
     */
    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', 'string', 'in:kwarcab,kwarran,gudep,satudata,pembina'],
            'identifier' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
            'captcha' => ['required', 'string'],
        ], [
            'identifier.required' => 'Username, NIA, atau Email wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
            'captcha.required' => 'Kode keamanan captcha wajib diisi.',
            'role.required' => 'Pilih tingkatan hak akses.',
        ]);

        // Verifikasi Captcha
        $sessionCaptcha = session('scout_captcha');
        if (! $sessionCaptcha || trim($request->captcha) !== trim($sessionCaptcha)) {
            session(['scout_captcha' => strval(rand(1000, 9999))]);

            return back()->withInput()->withErrors([
                'captcha' => 'Kode keamanan (Captcha) salah atau kadaluarsa. Silakan coba lagi.',
            ]);
        }

        session(['scout_captcha' => strval(rand(1000, 9999))]);

        $identifier = trim($validated['identifier']);
        $password = $validated['password'];

        if ($validated['role'] === 'satudata') {
            $satuDataUser = $this->attemptSatuDataInstansiAuth($identifier, $password);

            if (! $satuDataUser) {
                return back()->withInput()->withErrors([
                    'identifier' => 'Kwartir atau Kata Sandi Satu Data tidak cocok.',
                ]);
            }

            Auth::login($satuDataUser, $request->boolean('remember'));
            $request->session()->regenerate();

            return redirect()->route('dashboard')->with('success', 'Selamat datang di Portal Satu Data, '.$satuDataUser->instansi.'!');
        }

        $user = User::where(function ($query) use ($identifier): void {
            $query->where('username', $identifier)
                ->orWhere('email', $identifier)
                ->orWhere('nia', $identifier);
        })->first();

        if (! $user || ! Hash::check($password, $user->password)) {
            $syncedUser = $this->attemptLegacyUserSync($identifier, $password);

            if (! $syncedUser) {
                return back()->withInput()->withErrors([
                    'identifier' => 'Kombinasi Username/NIA/Email dan Kata Sandi tidak cocok.',
                ]);
            }

            $user = $syncedUser;
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success', 'Selamat datang kembali, Kak '.$user->name.'! Anda berhasil masuk ke Portal e-Pandu.');
    }

    /**
     * Tampilan Dashboard Internal e-Pandu (Setelah Login).
     */
    public function dashboard(): View|RedirectResponse
    {
        if (! Auth::check()) {
            return redirect()->route('portal.login.form')->with('info', 'Silakan masuk terlebih dahulu untuk mengakses dashboard e-Pandu.');
        }

        $user = Auth::user();

        if ($user->role === 'kwarran') {
            $kwarranData = $this->buildKwarranDashboardData($user);

            return view('dashboard-kwarran', [
                'user' => $user,
                ...$kwarranData,
            ]);
        }

        if ($user->role === 'kwarcab' && $this->resolveLegacyConnection() !== null) {
            return app(AdminController::class)->index($user);
        }

        if ($user->role === 'satudata') {
            return app(SatuDataController::class)->index($user);
        }

        return view('dashboard', compact('user'));
    }

    /**
     * Logout dari Portal e-Pusda.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah berhasil keluar dari Portal e-Pandu.');
    }

    /**
     * Ambil daftar akun dikelompokkan per role dari `app_md_user` (jika tersedia) dan `users`.
     *
     * @return array<string, list<array{identifier: string, label: string}>>
     */
    private function getLoginAccountsByRole(): array
    {
        $grouped = [
            'kwarcab' => [],
            'kwarran' => [],
            'gudep' => [],
            'satudata' => [],
        ];

        $excludedKwarcabLogins = ['superadmin', 'admin', 'adminkwarcab'];
        $excludedKwarranLogins = ['enikwaran'];
        $seen = [];
        $connection = $this->resolveLegacyConnection();

        if ($connection) {
            $legacyUsers = DB::connection($connection)
                ->table('app_md_user')
                ->where('flag_del', 0)
                ->orderBy('level_user')
                ->orderBy('name_user')
                ->get(['name_user', 'login_user', 'level_user']);

            foreach ($legacyUsers as $legacyUser) {
                $loginUser = trim((string) ($legacyUser->login_user ?? ''));
                if ($loginUser === '') {
                    continue;
                }

                $role = $this->mapLegacyLevelToRole((int) ($legacyUser->level_user ?? 0));
                if ($role === 'gudep' || $role === 'satudata' || $role === 'pembina') {
                    continue;
                }
                if ($role === 'kwarcab' && in_array(strtolower($loginUser), $excludedKwarcabLogins, true)) {
                    continue;
                }
                if ($role === 'kwarran' && in_array(strtolower($loginUser), $excludedKwarranLogins, true)) {
                    continue;
                }

                $seen[$role.'|'.$loginUser] = true;

                $grouped[$role][] = [
                    'identifier' => $loginUser,
                    'label' => trim((string) $legacyUser->name_user).' ('.$loginUser.')',
                ];
            }
        }

        $localUsers = User::orderBy('name')->get(['name', 'username', 'email', 'role']);
        foreach ($localUsers as $localUser) {
            $role = array_key_exists($localUser->role, $grouped) ? $localUser->role : 'satudata';
            if ($role === 'gudep' || $role === 'satudata') {
                continue;
            }
            $identifier = $localUser->username ?: $localUser->email;
            if (! $identifier || isset($seen[$role.'|'.$identifier])) {
                continue;
            }
            if ($role === 'kwarcab' && (in_array(strtolower((string) $localUser->username), $excludedKwarcabLogins, true) || strtolower((string) $localUser->email) === 'admin@pramukakabbogor.or.id')) {
                continue;
            }
            if ($role === 'kwarran' && in_array(strtolower((string) $localUser->username), $excludedKwarranLogins, true)) {
                continue;
            }

            $grouped[$role][] = [
                'identifier' => $identifier,
                'label' => $localUser->name.' ('.$identifier.')',
            ];
        }

        if ($connection && Schema::connection($connection)->hasTable('app_md_instansi')) {
            $instansiList = DB::connection($connection)
                ->table('app_md_instansi')
                ->where('flag_del', 0)
                ->whereIn('cat_instansi', ['KWARCAB', 'KWARRAN'])
                ->whereNotIn('id_instansi', [1, 3])
                ->orderByRaw("CASE WHEN cat_instansi = 'KWARCAB' THEN 0 ELSE 1 END, name_instansi ASC")
                ->get(['id_instansi', 'name_instansi']);

            foreach ($instansiList as $inst) {
                $grouped['satudata'][] = [
                    'identifier' => (string) $inst->id_instansi,
                    'label' => trim((string) $inst->name_instansi),
                ];
            }
        }

        return $grouped;
    }

    /**
     * Autentikasi akun Satu Data menggunakan `app_md_instansi` (`st_pswd` MD5).
     */
    private function attemptSatuDataInstansiAuth(string $identifier, string $password): ?User
    {
        $connection = $this->resolveLegacyConnection();
        if (! $connection || ! Schema::connection($connection)->hasTable('app_md_instansi')) {
            return null;
        }

        $instansi = DB::connection($connection)
            ->table('app_md_instansi')
            ->where('flag_del', 0)
            ->whereIn('cat_instansi', ['KWARCAB', 'KWARRAN'])
            ->where(function ($q) use ($identifier): void {
                if (is_numeric($identifier)) {
                    $q->where('id_instansi', (int) $identifier);
                } else {
                    $q->where('name_instansi', $identifier);
                }
            })
            ->first();

        if (! $instansi || ! is_string($instansi->st_pswd ?? null) || $instansi->st_pswd === '') {
            return null;
        }

        if (! hash_equals(strtolower($instansi->st_pswd), md5($password))) {
            return null;
        }

        $username = 'satudata.'.$instansi->id_instansi;
        $email = 'satudata.'.$instansi->id_instansi.'@pramukakabbogor.or.id';

        return User::updateOrCreate(
            ['username' => $username],
            [
                'name' => 'Satu Data '.$instansi->name_instansi,
                'email' => $email,
                'role' => 'satudata',
                'instansi' => $instansi->name_instansi,
                'password' => $password,
            ]
        );
    }

    private function mapLegacyLevelToRole(int $level): string
    {
        return match ($level) {
            6 => 'kwarran',
            7 => 'gudep',
            1, 2, 3, 4, 5 => 'kwarcab',
            default => 'pembina',
        };
    }

    /**
     * Cocokkan kredensial dengan tabel `app_md_user` di database lokal lalu sinkronkan ke `users`.
     */
    private function attemptLegacyUserSync(string $identifier, string $password): ?User
    {
        $connection = $this->resolveLegacyConnection();

        if (! $connection) {
            return null;
        }

        $legacyUser = DB::connection($connection)
            ->table('app_md_user')
            ->where('flag_del', 0)
            ->where(function ($query) use ($identifier): void {
                $query->where('login_user', $identifier)
                    ->orWhere('email_user', $identifier);
            })
            ->first();

        if (! $legacyUser || ! is_string($legacyUser->pswd ?? null)) {
            return null;
        }

        if (! hash_equals(strtolower($legacyUser->pswd), md5($password))) {
            return null;
        }

        $instansiName = null;
        if (! empty($legacyUser->id_instansi) && Schema::connection($connection)->hasTable('app_md_instansi')) {
            $instansiName = DB::connection($connection)
                ->table('app_md_instansi')
                ->where('id_instansi', $legacyUser->id_instansi)
                ->where('flag_del', 0)
                ->value('name_instansi');
        }

        $mappedRole = $this->mapLegacyLevelToRole((int) ($legacyUser->level_user ?? 0));

        $rawEmail = trim((string) ($legacyUser->email_user ?? ''));
        $isGenericEmail = $rawEmail === '' || $rawEmail === '-' || $rawEmail === 'user@mail.com';
        $safeEmail = $isGenericEmail
            ? strtolower($legacyUser->login_user).'@pramukakabbogor.or.id'
            : $rawEmail;

        $existingByUsername = User::where('username', $legacyUser->login_user)->first();

        if ($existingByUsername) {
            $existingByUsername->forceFill([
                'name' => $legacyUser->name_user,
                'role' => $mappedRole,
                'instansi' => $instansiName ?? $existingByUsername->instansi,
                'password' => $password,
            ])->save();

            return $existingByUsername;
        }

        $emailOwner = User::where('email', $safeEmail)->first();
        if ($emailOwner) {
            $safeEmail = strtolower($legacyUser->login_user).'.'.$legacyUser->id_user.'@pramukakabbogor.or.id';
        }

        return User::create([
            'name' => $legacyUser->name_user,
            'email' => $safeEmail,
            'username' => $legacyUser->login_user,
            'role' => $mappedRole,
            'instansi' => $instansiName ?? 'Gerakan Pramuka Kabupaten Bogor',
            'password' => $password,
        ]);
    }

    /**
     * Kumpulkan data real Kwarran dari database untuk halaman desk Kwarran.
     *
     * @return array<string, mixed>
     */
    private function buildKwarranDashboardData(User $user): array
    {
        $connection = $this->resolveLegacyConnection();
        $instansi = null;
        $gudeps = collect();
        $pengurusKwartir = collect();
        $pengurusGudep = collect();
        $anggotaList = collect();

        $kwarranName = $this->extractKwarranName($user);
        $kwarranRecord = Kwarran::where('nama', 'like', '%'.$kwarranName.'%')->first();

        if ($connection) {
            $instansi = $this->findLegacyInstansi($connection, $user, $kwarranName);

            if ($instansi) {
                if (Schema::connection($connection)->hasTable('app_md_gudep')) {
                    $gdCols = Schema::connection($connection)->getColumnListing('app_md_gudep');
                    $gdSelects = [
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
                        'g.npsn_pangkalan',
                        'g.gps_lat',
                        'g.gps_long',
                        'g.jum_pembina',
                        'g.jum_pelatih',
                        'g.jum_siswa',
                        'j.name_gudepjenjang as jenjang',
                    ];
                    foreach (['media_fb', 'media_ig', 'media_yt', 'media_x', 'media_tiktok', 'foto'] as $col) {
                        if (in_array($col, $gdCols, true)) {
                            $gdSelects[] = "g.{$col}";
                        }
                    }
                    $gudeps = DB::connection($connection)
                        ->table('app_md_gudep as g')
                        ->leftJoin('app_md_gudepjenjang as j', 'g.id_gudepjenjang', '=', 'j.id_gudepjenjang')
                        ->where('g.flag_del', 0)
                        ->where('g.id_instansi', $instansi->id_instansi)
                        ->orderBy('g.name_gudep')
                        ->select($gdSelects)
                        ->get();
                    $gudeps = $this->attachGudepPembinaPelatihCounts($connection, $gudeps);
                }

                if (Schema::connection($connection)->hasTable('app_md_kwartirsdm')) {
                    $pkCols = Schema::connection($connection)->getColumnListing('app_md_kwartirsdm');
                    $pkSelects = [
                        's.id_kwartirsdm',
                        's.id_pandujab',
                        's.name_kwartirsdm as nama',
                        's.no_nia as nia',
                        's.order_kwartirsdm as urutan',
                        'p.name_pandujab as jabatan',
                    ];
                    if (in_array('id_anggota', $pkCols, true)) {
                        $pkSelects[] = 's.id_anggota';
                    }
                    if (in_array('foto', $pkCols, true)) {
                        $pkSelects[] = 's.foto';
                    }
                    $pengurusKwartir = DB::connection($connection)
                        ->table('app_md_kwartirsdm as s')
                        ->leftJoin('app_md_pandujab as p', 's.id_pandujab', '=', 'p.id_pandujab')
                        ->where('s.flag_del', 0)
                        ->where('s.id_instansi', $instansi->id_instansi)
                        ->orderBy('s.order_kwartirsdm')
                        ->select($pkSelects)
                        ->get();
                }

                if (Schema::connection($connection)->hasTable('app_md_gudepsdm') && Schema::connection($connection)->hasTable('app_md_gudep')) {
                    $pgCols = Schema::connection($connection)->getColumnListing('app_md_gudepsdm');
                    $pgSelects = [
                        's.id_gudepsdm',
                        's.id_gudep',
                        's.id_pandujab',
                        'g.name_gudep as gudep',
                        'p.name_pandujab as jabatan',
                        's.no_nia as nia',
                        's.name_gudepsdm as nama',
                        's.order_gudepsdm as urutan',
                    ];
                    if (in_array('id_anggota', $pgCols, true)) {
                        $pgSelects[] = 's.id_anggota';
                    }
                    if (in_array('comt_gudepsdm', $pgCols, true)) {
                        $pgSelects[] = 's.comt_gudepsdm as keterangan';
                    }
                    if (in_array('foto', $pgCols, true)) {
                        $pgSelects[] = 's.foto';
                    }
                    $pengurusGudep = DB::connection($connection)
                        ->table('app_md_gudepsdm as s')
                        ->join('app_md_gudep as g', 's.id_gudep', '=', 'g.id_gudep')
                        ->leftJoin('app_md_pandujab as p', 's.id_pandujab', '=', 'p.id_pandujab')
                        ->where('s.flag_del', 0)
                        ->where('g.flag_del', 0)
                        ->where('g.id_instansi', $instansi->id_instansi)
                        ->orderBy('g.name_gudep')
                        ->orderBy('s.order_gudepsdm')
                        ->select($pgSelects)
                        ->get();
                }

                if (Schema::connection($connection)->hasTable('app_md_anggota')) {
                    $anggotaList = DB::connection($connection)
                        ->table('app_md_anggota as a')
                        ->leftJoin('app_md_gudep as g', 'a.id_gudep', '=', 'g.id_gudep')
                        ->leftJoin('app_md_pandulevel as l', 'a.id_pandulevel', '=', 'l.id_pandulevel')
                        ->where('a.flag_del', 0)
                        ->where(function ($query) use ($instansi): void {
                            $query->where('a.id_instansi', $instansi->id_instansi)
                                ->orWhere('g.id_instansi', $instansi->id_instansi);
                        })
                        ->orderBy('a.name_anggota')
                        ->select([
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
                        ->get();
                }
            }
        }

        $totalGudep = $gudeps->count() > 0 ? $gudeps->count() : (int) ($kwarranRecord?->jumlah_gudep ?? 0);
        $gudepAktif = $gudeps->filter(fn (object $item): bool => strtoupper((string) ($item->st_aktif ?? '')) === 'AKTIF')->count();
        $gudepTidakAktif = max(0, $gudeps->count() - $gudepAktif);

        $anggotaAktif = $anggotaList->filter(fn (object $item): bool => strtoupper((string) ($item->status_aktif ?? '')) === 'AKTIF')->count();
        $anggotaTidakAktif = max(0, $anggotaList->count() - $anggotaAktif);

        $anggotaMuda = $anggotaList->filter(fn (object $item): bool => $this->isAnggotaMuda($item))->values();
        $anggotaDewasa = $anggotaList->filter(fn (object $item): bool => ! $this->isAnggotaMuda($item))->values();

        $jabatanOptions = ($connection && Schema::connection($connection)->hasTable('app_md_pandujab'))
            ? DB::connection($connection)->table('app_md_pandujab')->where('flag_del', 0)->orderBy('order_pandujab')->get(['id_pandujab', 'name_pandujab'])
            : collect();

        $gudepJenjangOptions = ($connection && Schema::connection($connection)->hasTable('app_md_gudepjenjang'))
            ? DB::connection($connection)->table('app_md_gudepjenjang')->orderBy('id_gudepjenjang')->get(['id_gudepjenjang', 'name_gudepjenjang'])
            : collect();

        $levelOptions = ($connection && Schema::connection($connection)->hasTable('app_md_pandulevel'))
            ? DB::connection($connection)->table('app_md_pandulevel')->where('flag_del', 0)->orderBy('id_pandulevel')->get(['id_pandulevel', 'name_pandulevel'])
            : collect();

        $skuOptions = ($connection && Schema::connection($connection)->hasTable('app_md_pandusku'))
            ? DB::connection($connection)->table('app_md_pandusku')->where('flag_del', 0)->orderBy('id_pandusku')->get(['id_pandusku', 'name_pandusku'])
            : collect();

        return [
            'kwarranName' => $kwarranName,
            'kwarranRecord' => $kwarranRecord,
            'instansi' => $instansi,
            'gudeps' => $gudeps,
            'pengurusKwartir' => $pengurusKwartir,
            'pengurusGudep' => $pengurusGudep,
            'jabatanOptions' => $jabatanOptions,
            'gudepJenjangOptions' => $gudepJenjangOptions,
            'levelOptions' => $levelOptions,
            'skuOptions' => $skuOptions,
            'anggotaMuda' => $anggotaMuda,
            'anggotaDewasa' => $anggotaDewasa,
            'stats' => [
                'total_kwarran' => 1,
                'kwarran_aktif' => strtoupper((string) ($instansi->status_aktif ?? 'AKTIF')) === 'AKTIF' ? 1 : 0,
                'kwarran_tidak_aktif' => strtoupper((string) ($instansi->status_aktif ?? 'AKTIF')) === 'AKTIF' ? 0 : 1,
                'total_gudep' => $totalGudep,
                'gudep_aktif' => $gudepAktif,
                'gudep_tidak_aktif' => $gudepTidakAktif,
                'gudep_aktif_pct' => $totalGudep > 0 ? round(($gudepAktif / $totalGudep) * 100, 2) : 0,
                'gudep_tidak_aktif_pct' => $totalGudep > 0 ? round(($gudepTidakAktif / $totalGudep) * 100, 2) : 0,
                'total_anggota' => $anggotaList->count(),
                'anggota_aktif' => $anggotaAktif,
                'anggota_tidak_aktif' => $anggotaTidakAktif,
                'laki_total' => $this->countGender($anggotaList, 'L'),
                'perempuan_total' => $this->countGender($anggotaList, 'P'),
                'laki_muda' => $this->countGender($anggotaMuda, 'L'),
                'perempuan_muda' => $this->countGender($anggotaMuda, 'P'),
                'laki_dewasa' => $this->countGender($anggotaDewasa, 'L'),
                'perempuan_dewasa' => $this->countGender($anggotaDewasa, 'P'),
                'siaga' => $this->countLevelOrKeyword($anggotaList, 1, 'siaga'),
                'penggalang' => $this->countLevelOrKeyword($anggotaList, 2, 'penggalang'),
                'penegak' => $this->countLevelOrKeyword($anggotaList, 3, 'penegak'),
                'pandega' => $this->countLevelOrKeyword($anggotaList, 4, 'pandega'),
                'andalan' => $this->countLevelOrKeyword($anggotaList, 5, 'andalan'),
                'pembina' => $this->countLevelOrKeyword($anggotaList, 6, 'pembina'),
                'pelatih' => $this->countLevelOrKeyword($anggotaList, 7, 'pelatih'),
                'mabi' => $this->countLevelOrKeyword($anggotaList, 8, 'mabi'),
            ],
        ];
    }

    private function isAnggotaMuda(object $item): bool
    {
        $jenis = strtoupper(trim((string) ($item->jenis_anggota ?? '')));
        if ($jenis === 'MUDA') {
            return true;
        }
        if ($jenis === 'DEWASA') {
            return false;
        }

        $haystack = strtolower(trim((string) ($item->jenis_anggota ?? '').' '.(string) ($item->unit_tugas ?? '')));

        return str_contains($haystack, 'siaga')
            || str_contains($haystack, 'penggalang')
            || str_contains($haystack, 'penegak')
            || str_contains($haystack, 'pandega')
            || str_contains($haystack, 'muda');
    }

    /**
     * @param  Collection<int, object>  $items
     */
    private function countGender(Collection $items, string $prefix): int
    {
        return $items->filter(fn (object $item): bool => str_starts_with(strtoupper(trim((string) ($item->jenis_kel ?? ''))), $prefix))->count();
    }

    /**
     * @param  Collection<int, object>  $items
     */
    private function countLevelOrKeyword(Collection $items, int $levelId, string $keyword): int
    {
        return $items->filter(function (object $item) use ($levelId, $keyword): bool {
            if ((int) ($item->id_pandulevel ?? 0) === $levelId) {
                return true;
            }

            $haystack = strtolower(trim(
                (string) ($item->golongan_label ?? '').' '.(string) ($item->jenis_anggota ?? '').' '.(string) ($item->unit_tugas ?? '')
            ));

            return str_contains($haystack, $keyword);
        })->count();
    }

    private function resolveLegacyConnection(): ?string
    {
        foreach ([config('database.default'), 'legacy'] as $connectionName) {
            if (! is_string($connectionName) || $connectionName === '') {
                continue;
            }

            try {
                if (Schema::connection($connectionName)->hasTable('app_md_user')) {
                    return $connectionName;
                }
            } catch (\Throwable) {
                continue;
            }
        }

        return null;
    }

    private function extractKwarranName(User $user): string
    {
        $source = $user->instansi ?: $user->name;
        $cleaned = preg_replace('/^(admin\s+)?(kwartir\s+ranting|kwarran)\s+(kecamatan\s+)?/i', '', trim((string) $source));

        if ($cleaned !== null && $cleaned !== '') {
            return trim($cleaned);
        }

        if ($user->username && str_contains($user->username, '.')) {
            return trim(explode('.', $user->username, 2)[1]);
        }

        return 'Cibinong';
    }

    private function findLegacyInstansi(string $connection, User $user, string $kwarranName): ?object
    {
        if (! Schema::connection($connection)->hasTable('app_md_instansi')) {
            return null;
        }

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

        return DB::connection($connection)
            ->table('app_md_instansi')
            ->where('cat_instansi', 'KWARRAN')
            ->where('flag_del', 0)
            ->where('name_instansi', 'like', '%'.$kwarranName.'%')
            ->first();
    }
}
