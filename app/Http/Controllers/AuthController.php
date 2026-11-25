<?php

namespace App\Http\Controllers;

use App\Models\Kwarran;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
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
        $portalSummary = [
            'total_kwarran' => Kwarran::count(),
            'total_gudep' => (int) Kwarran::sum('jumlah_gudep'),
        ];

        return view('auth.login', compact('captchaCode', 'portalSummary'));
    }

    /**
     * Proses Login ke Portal e-Pusda
     * Menggunakan proteksi SQL Injection, validasi ketat, CSRF, dan rate limiting
     */
    public function login(Request $request): RedirectResponse
    {
        // 1. Validasi input ketat (mencegah payload berbahaya)
        $validated = $request->validate([
            'role' => ['required', 'string', 'in:kwarcab,kwarran,gudep,pembina'],
            'identifier' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:6'],
            'captcha' => ['required', 'string'],
        ], [
            'identifier.required' => 'Nomor Induk Anggota (NIA) atau Email wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
            'captcha.required' => 'Kode keamanan captcha wajib diisi.',
            'role.required' => 'Pilih tingkatan hak akses.',
        ]);

        // 2. Verifikasi Captcha
        $sessionCaptcha = session('scout_captcha');
        if (! $sessionCaptcha || trim($request->captcha) !== trim($sessionCaptcha)) {
            // Regenerate captcha baru
            session(['scout_captcha' => strval(rand(1000, 9999))]);

            return back()->withInput()->withErrors([
                'captcha' => 'Kode keamanan (Captcha) salah atau kadaluarsa. Silakan coba lagi.',
            ]);
        }

        // Regenerate captcha setelah dipakai
        session(['scout_captcha' => strval(rand(1000, 9999))]);

        // 3. Pencarian User secara aman (Prepared Statements / Parameter Binding)
        // Mencegah SQL Injection dengan Eloquent ORM
        $identifier = trim($validated['identifier']);
        $user = User::where(function ($query) use ($identifier) {
            $query->where('email', $identifier)
                ->orWhere('nia', $identifier);
        })->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return back()->withInput()->withErrors([
                'identifier' => 'Kombinasi NIA/Email dan Kata Sandi tidak cocok.',
            ]);
        }

        // 4. Authenticate session
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success', 'Selamat datang kembali, Kak '.$user->name.'! Anda berhasil masuk ke Portal e-Pusda.');
    }

    /**
     * Tampilan Dashboard Internal e-Pusda (Setelah Login)
     */
    public function dashboard(): View|RedirectResponse
    {
        if (! Auth::check()) {
            return redirect()->route('portal.login.form')->with('info', 'Silakan masuk terlebih dahulu untuk mengakses dashboard e-Pusda.');
        }

        $user = Auth::user();

        return view('dashboard', compact('user'));
    }

    /**
     * Logout dari Portal e-Pusda
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah berhasil keluar dari Portal e-Pusda.');
    }
}
