@extends('layouts.app')

@section('title', 'Masuk Portal e-Pandu - Smart Scout Kwarcab Kabupaten Bogor')

@php
    $allowedRoles = ['kwarcab', 'kwarran', 'gudep', 'satudata'];
    $requestedRole = request()->query('role');
    $initialRole = old('role', in_array($requestedRole, $allowedRoles, true) ? $requestedRole : 'kwarcab');

    $roleOptions = [
        ['value' => 'kwarcab', 'label' => 'Kwarcab', 'hint' => 'Tingkat Kabupaten'],
        ['value' => 'kwarran', 'label' => 'Kwarran', 'hint' => 'Tingkat Kecamatan'],
        ['value' => 'gudep', 'label' => 'Gugus Depan', 'hint' => 'Pangkalan Sekolah'],
        ['value' => 'satudata', 'label' => 'Satu Data', 'hint' => 'Portal Satu Data'],
    ];
@endphp

@section('content')
<div
    x-data="portalLoginApp({{ \Illuminate\Support\Js::from($accountsByRole ?? []) }})"
    class="min-h-[100dvh] grid grid-cols-1 lg:grid-cols-12 bg-canvas"
>
    <!-- ================= LEFT FULL-BLEED EDITORIAL CANVAS (DESKTOP) ================= -->
    <aside class="hidden lg:flex lg:col-span-5 xl:col-span-6 relative bg-scout-950 text-white overflow-hidden flex-col justify-between p-10 xl:p-14">
        <div class="absolute inset-0 pointer-events-none select-none" aria-hidden="true">
            <img
                src="{{ asset('images/hero-pramuka-bogor.jpg') }}"
                alt=""
                width="1920"
                height="883"
                fetchpriority="high"
                decoding="async"
                class="w-full h-full object-cover object-center"
            >
            <div class="login-scout-scrim absolute inset-0"></div>
        </div>

        <!-- Top Brand Lockup + Back Link -->
        <div class="relative z-10 flex items-center justify-between gap-4">
            <a
                href="{{ route('home') }}"
                data-route-veil="home"
                data-veil-title="Smart Scout"
                data-veil-subtitle="Kembali ke halaman utama Kabupaten Bogor..."
                class="flex items-center gap-3 group focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amberScout-400 rounded-xl"
            >
                <img
                    src="{{ asset('images/logo-smart-scout.png') }}"
                    alt="Logo Smart Scout"
                    width="56"
                    height="88"
                    class="h-14 sm:h-16 w-auto object-contain flex-shrink-0 drop-shadow-[0_6px_16px_rgba(0,0,0,0.45)]"
                >
                <div class="leading-tight">
                    <div class="flex items-baseline gap-1">
                        <span class="text-base font-extrabold tracking-[-0.025em] text-white">Smart</span>
                        <span class="text-base font-extrabold tracking-[-0.025em] text-amberScout-400">Scout</span>
                    </div>
                    <p class="text-[11px] font-semibold text-white/75">Diskominfo &middot; Kwarcab Kab. Bogor</p>
                </div>
            </a>

            <a
                href="{{ route('home') }}"
                data-route-veil="home"
                data-veil-title="Beranda Smart Scout"
                data-veil-subtitle="Kembali ke halaman utama Kabupaten Bogor..."
                class="inline-flex items-center gap-2 min-h-[40px] px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 backdrop-blur-md border border-white/20 text-xs font-bold text-white transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amberScout-400"
            >
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                <span>Beranda</span>
            </a>
        </div>

        <!-- Middle Editorial Authority Statement -->
        <div class="relative z-10 max-w-md space-y-6 my-auto py-12">
            <div class="border-l-2 border-amberScout-400 pl-3.5">
                <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-amberScout-200">
                    Sistem Informasi Internal Pengurus
                </p>
            </div>

            <div class="space-y-3">
                <h2 class="text-4xl xl:text-[2.75rem] font-extrabold text-white display-tight leading-[1.08] text-balance">
                    Portal e-Pandu Kabupaten Bogor
                </h2>
                <p class="text-sm text-scout-200 leading-relaxed">
                    Ruang administrasi dan koordinasi data kepramukaan resmi bagi pengurus Kwartir Cabang, Kwartir Ranting, Gugus Depan, serta Pembina.
                </p>
            </div>

            <!-- Live Verified Coverage Ledger (Zero Fake Claims) -->
            <dl class="pt-6 border-t border-white/15 grid grid-cols-2 gap-6">
                <div>
                    <dt class="text-[11px] font-semibold text-scout-300">Kwartir Ranting</dt>
                    <dd class="mt-1 text-2xl font-extrabold text-white tabular-nums">{{ number_format($portalSummary['total_kwarran']) }} Kecamatan</dd>
                </div>
                <div>
                    <dt class="text-[11px] font-semibold text-scout-300">Pangkalan Tercatat</dt>
                    <dd class="mt-1 text-2xl font-extrabold text-amberScout-400 tabular-nums">{{ number_format($portalSummary['total_gudep']) }} Gudep</dd>
                </div>
            </dl>
        </div>

        <!-- Bottom Quiet Institutional Line -->
        <div class="relative z-10 pt-5 border-t border-white/15 flex items-center justify-between gap-4 text-xs text-scout-300">
            <span>Gedung Graha Pandu, Komplek Pemkab Bogor</span>
            <a href="{{ route('home') }}#kontak" class="font-bold text-amberScout-200 hover:text-white underline underline-offset-4">
                Bantuan Sekretariat
            </a>
        </div>
    </aside>

    <!-- ================= RIGHT FOCUSED AUTHENTICATION WORKSPACE ================= -->
    <main id="main-content" class="scout-sheet-safe lg:col-span-7 xl:col-span-6 flex flex-col justify-between px-4 sm:px-8 lg:px-14 pt-5 sm:pt-8 lg:py-10">

        <!-- Mobile & Tablet Header (< lg) -->
        <div class="lg:hidden space-y-4">
            <div class="flex items-center justify-between gap-3 pb-4 border-b border-scout-200/80">
                <a
                    href="{{ route('home') }}"
                    data-route-veil="home"
                    data-veil-title="Beranda Smart Scout"
                    data-veil-subtitle="Kembali ke halaman utama Kabupaten Bogor..."
                    class="flex items-center gap-2.5 min-w-0"
                >
                    <div class="w-14 h-14 rounded-xl bg-white border border-scout-200 p-0.5 flex items-center justify-center flex-shrink-0">
                        <img
                            src="{{ asset('images/logo-smart-scout.png') }}"
                            alt="Logo Smart Scout"
                            width="48"
                            height="56"
                            class="w-full h-full object-contain"
                        >
                    </div>
                    <div class="leading-none min-w-0">
                        <div class="flex items-baseline gap-1">
                            <span class="text-sm font-extrabold tracking-tight text-scout-950">Smart</span>
                            <span class="text-sm font-extrabold tracking-tight text-scout-600">Scout</span>
                        </div>
                        <p class="text-[10px] font-semibold text-stone-500 mt-0.5 truncate">Portal e-Pandu Kab. Bogor</p>
                    </div>
                </a>

                <a
                    href="{{ route('home') }}"
                    data-route-veil="home"
                    data-veil-title="Beranda Smart Scout"
                    data-veil-subtitle="Kembali ke halaman utama Kabupaten Bogor..."
                    class="inline-flex items-center gap-1.5 min-h-[42px] px-3.5 py-2 rounded-xl bg-white border border-scout-200 text-xs font-bold text-scout-900 hover:bg-surface flex-shrink-0"
                >
                    <span>&larr; Beranda</span>
                </a>
            </div>

            <!-- Compact Tablet Institutional Context Strip (640px - 1023px) -->
            <div class="hidden sm:flex items-center justify-between gap-4 px-5 py-3.5 rounded-2xl bg-scout-950 text-white border border-scout-800 max-w-xl mx-auto w-full">
                <div class="min-w-0">
                    <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-amberScout-400">Akses Internal Pengurus</p>
                    <p class="text-sm font-extrabold tracking-tight truncate mt-0.5">Portal e-Pandu Kabupaten Bogor</p>
                </div>
                <div class="flex items-center gap-4 text-right flex-shrink-0 tabular-nums">
                    <div>
                        <div class="text-sm font-extrabold text-white">{{ number_format($portalSummary['total_kwarran']) }}</div>
                        <div class="text-[10px] text-scout-300">Kecamatan</div>
                    </div>
                    <div class="h-6 w-px bg-white/15" aria-hidden="true"></div>
                    <div>
                        <div class="text-sm font-extrabold text-amberScout-400">{{ number_format($portalSummary['total_gudep']) }}</div>
                        <div class="text-[10px] text-scout-300">Gudep</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Centered Form Container -->
        <div data-page-enter class="w-full max-w-[27.5rem] mx-auto my-auto py-6 sm:py-8 lg:py-10 space-y-5 sm:space-y-6">
            <div class="space-y-1.5 sm:space-y-2">
                <h1 class="text-2xl sm:text-3xl font-extrabold text-scout-950 heading-tight leading-tight">
                    Masuk ke Portal e-Pandu
                </h1>
                <p class="text-sm text-stone-600 leading-relaxed">
                    Pilih tingkatan hak akses dan masukkan Username, NIA, atau email resmi yang telah terdaftar.
                </p>
            </div>

            @if($errors->any())
                <div role="alert" class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-950 text-xs space-y-1">
                    <p class="font-extrabold">Gagal memverifikasi akses masuk</p>
                    <ul class="list-disc pl-4 space-y-0.5 text-rose-800">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                action="{{ route('portal.login') }}"
                method="POST"
                @submit="submitting = true"
                class="space-y-4"
            >
                @csrf

                <!-- Segmented 4-Tier Role Selector -->
                <fieldset class="space-y-2">
                    <legend class="block text-xs font-bold text-scout-950">
                        Tingkatan Hak Akses
                    </legend>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach($roleOptions as $option)
                            <label
                                :class="form.role === '{{ $option['value'] }}'
                                    ? 'bg-scout-950 text-white border-scout-950 shadow-sm'
                                    : 'bg-white text-scout-950 border-scout-200 hover:border-scout-400'"
                                class="relative flex flex-col justify-center min-h-[56px] px-3 sm:px-3.5 py-2.5 rounded-xl border cursor-pointer transition-all select-none focus-within:ring-2 focus-within:ring-scout-700 focus-within:ring-offset-1"
                            >
                                <input
                                    type="radio"
                                    name="role"
                                    value="{{ $option['value'] }}"
                                    x-model="form.role"
                                    @change="onRoleChange()"
                                    class="sr-only"
                                    required
                                >
                                <span class="text-xs font-extrabold leading-snug">{{ $option['label'] }}</span>
                                <span
                                    :class="form.role === '{{ $option['value'] }}' ? 'text-scout-300' : 'text-stone-500'"
                                    class="text-[11px] font-medium mt-0.5 leading-tight"
                                >{{ $option['hint'] }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('role')
                        <p class="text-xs font-semibold text-rose-700">{{ $message }}</p>
                    @enderror
                </fieldset>

                <!-- Username / Akun Dropdown per Role (16px Mobile Base -> Prevents iOS Auto-Zoom) -->
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between gap-2">
                        <label for="identifier" class="block text-xs font-bold text-scout-950">
                            <span x-text="accountsForRole.length > 0 && !manualIdentifier && !isManualOnlyRole ? 'Pilih Akun / Username (' + roleLabel + ')' : 'Username, NIA, atau Email'">Username, NIA, atau Email</span>
                        </label>
                        <button
                            type="button"
                            x-show="accountsForRole.length > 0 && !isManualOnlyRole"
                            @click="manualIdentifier = !manualIdentifier; if (!manualIdentifier && accountsForRole.length > 0 && !accountsForRole.some(a => a.identifier === form.identifier)) { form.identifier = accountsForRole[0].identifier; }"
                            class="text-[11px] font-bold text-scout-700 hover:text-scout-950 underline underline-offset-2"
                            x-text="manualIdentifier ? 'Pilih dari daftar akun' : 'Ketik manual NIA/Email'"
                        ></button>
                    </div>

                    <template x-if="accountsForRole.length > 0 && !manualIdentifier && !isManualOnlyRole">
                        <select
                            id="identifier"
                            name="identifier"
                            x-model="form.identifier"
                            required
                            class="w-full min-h-[48px] px-3.5 py-2.5 rounded-xl bg-white border border-scout-200 text-base sm:text-sm font-semibold text-scout-950 focus:border-scout-800 focus:ring-2 focus:ring-scout-800/15 focus:outline-none transition-colors"
                        >
                            <option value="">-- Pilih Akun --</option>
                            <template x-for="acc in accountsForRole" :key="acc.identifier">
                                <option :value="acc.identifier" x-text="acc.label"></option>
                            </template>
                        </select>
                    </template>

                    <template x-if="accountsForRole.length === 0 || manualIdentifier || isManualOnlyRole">
                        <input
                            type="text"
                            id="identifier"
                            name="identifier"
                            x-model="form.identifier"
                            autocomplete="username"
                            autocapitalize="none"
                            required
                            placeholder="Masukkan username, NIA, atau email"
                            class="w-full min-h-[48px] px-3.5 py-2.5 rounded-xl bg-white border border-scout-200 text-base sm:text-sm text-scout-950 placeholder:text-stone-400 focus:border-scout-800 focus:ring-2 focus:ring-scout-800/15 focus:outline-none transition-colors"
                        >
                    </template>
                    @error('identifier')
                        <p class="text-xs font-semibold text-rose-700">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kata Sandi -->
                <div class="space-y-1.5">
                    <label for="password" class="block text-xs font-bold text-scout-950">
                        Kata Sandi
                    </label>
                    <div class="relative">
                        <input
                            :type="showPassword ? 'text' : 'password'"
                            id="password"
                            name="password"
                            x-model="form.password"
                            autocomplete="current-password"
                            required
                            placeholder="Masukkan kata sandi akun Anda"
                            class="w-full min-h-[48px] pl-3.5 pr-12 py-2.5 rounded-xl bg-white border border-scout-200 text-base sm:text-sm text-scout-950 placeholder:text-stone-400 focus:border-scout-800 focus:ring-2 focus:ring-scout-800/15 focus:outline-none transition-colors"
                        >
                        <button
                            type="button"
                            @click="showPassword = !showPassword"
                            :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                            class="absolute right-1 top-1/2 -translate-y-1/2 w-10 h-10 flex items-center justify-center rounded-lg text-stone-500 hover:bg-surface hover:text-scout-950 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-scout-700"
                        >
                            <svg x-show="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            <svg x-show="showPassword" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"></path>
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-xs font-semibold text-rose-700">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Security Code Verification (Stacks Cleanly Below 360px) -->
                <div class="space-y-1.5">
                    <label for="captcha" class="block text-xs font-bold text-scout-950">
                        Kode Keamanan (4 Digit)
                    </label>
                    <div class="flex flex-col min-[360px]:flex-row items-stretch gap-2.5">
                        <div class="inline-flex items-center justify-between min-[360px]:justify-start gap-2.5 pl-4 pr-1.5 min-h-[48px] bg-scout-950 rounded-xl text-amberScout-200 border border-scout-800 select-none flex-shrink-0">
                            <span class="font-mono text-base font-bold tracking-[0.24em] tabular-nums" x-text="captchaCode">{{ $captchaCode }}</span>
                            <button
                                type="button"
                                @click="refreshCaptcha()"
                                :disabled="refreshingCaptcha"
                                aria-label="Muat ulang kode keamanan"
                                title="Muat ulang kode"
                                class="w-10 h-10 flex items-center justify-center rounded-lg text-amberScout-200 hover:bg-white/10 hover:text-white transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amberScout-400"
                            >
                                <svg
                                    :class="refreshingCaptcha ? 'animate-spin' : ''"
                                    class="w-4 h-4"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                    aria-hidden="true"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                </svg>
                            </button>
                        </div>

                        <input
                            type="text"
                            id="captcha"
                            name="captcha"
                            x-model="form.captcha"
                            inputmode="numeric"
                            autocomplete="off"
                            maxlength="6"
                            required
                            placeholder="Ketik 4 digit"
                            class="flex-1 min-w-0 min-h-[48px] px-3.5 py-2.5 rounded-xl bg-white border border-scout-200 text-base sm:text-sm font-mono font-semibold text-scout-950 placeholder:font-sans placeholder:font-normal placeholder:text-stone-400 focus:border-scout-800 focus:ring-2 focus:ring-scout-800/15 focus:outline-none transition-colors"
                        >
                    </div>
                    @error('captcha')
                        <p class="text-xs font-semibold text-rose-700">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember + Inline Recovery Disclosure -->
                <div class="flex flex-wrap items-center justify-between gap-2 pt-0.5 text-xs">
                    <label class="inline-flex items-center gap-2.5 min-h-[44px] text-stone-700 cursor-pointer font-medium">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-scout-300 text-scout-900 accent-scout-900 focus:ring-scout-700">
                        <span>Ingat sesi masuk saya</span>
                    </label>
                    <button
                        type="button"
                        @click="showResetHelp = !showResetHelp"
                        :aria-expanded="showResetHelp"
                        class="min-h-[44px] px-1 font-bold text-scout-800 hover:text-scout-950 underline underline-offset-4 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-scout-700 rounded"
                    >
                        Lupa Kata Sandi?
                    </button>
                </div>

                <div
                    x-show="showResetHelp"
                    x-cloak
                    x-transition
                    class="p-3.5 rounded-xl bg-surface border border-scout-200 text-xs text-scout-900 leading-relaxed"
                >
                    Pemulihan kata sandi mandiri belum diaktifkan pada portal ini. Hubungi Sekretariat Kwarcab Kabupaten Bogor melalui bagian
                    <a href="{{ route('home') }}#kontak" class="font-bold text-scout-950 underline underline-offset-2">Lokasi &amp; Kontak</a>.
                </div>

                <!-- Primary Submit CTA with Pending State -->
                <button
                    type="submit"
                    :disabled="submitting"
                    class="w-full min-h-[48px] px-5 py-3 rounded-xl bg-scout-950 hover:bg-scout-800 disabled:opacity-75 text-white font-extrabold text-sm tracking-tight shadow-md transition-all active:scale-[0.985] flex items-center justify-center gap-2.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-scout-700 focus-visible:ring-offset-2"
                >
                    <svg x-show="submitting" x-cloak class="w-4 h-4 animate-spin text-amberScout-400" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                    </svg>
                    <span x-text="submitting ? 'Memverifikasi Akses...' : 'Masuk e-Pandu'">Masuk e-Pandu</span>
                </button>
            </form>

            <!-- Discreet Collapsible Local Demo Accounts Tray (1-Col Phone, 3-Col Tablet/Desktop -> Zero Overflow) -->
            <div class="pt-4 border-t border-scout-200/90">
                <button
                    type="button"
                    @click="demoDrawerOpen = !demoDrawerOpen"
                    :aria-expanded="demoDrawerOpen"
                    class="w-full min-h-[44px] flex items-center justify-between gap-3 py-1.5 text-xs font-bold text-stone-600 hover:text-scout-950 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-scout-700 rounded-lg"
                >
                    <span>Akun Demo (Khusus Uji Coba Lokal)</span>
                    <svg
                        :class="demoDrawerOpen ? 'rotate-180 text-scout-950' : ''"
                        class="w-4 h-4 flex-shrink-0 transition-transform duration-200"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                        aria-hidden="true"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>

                <div
                    x-show="demoDrawerOpen"
                    x-cloak
                    x-transition
                    class="mt-2.5 p-3.5 rounded-xl bg-surface border border-scout-200 space-y-2.5"
                >
                    <p class="text-[11px] text-stone-600 leading-relaxed">
                        Bukan akun produksi. Pilih salah satu peran uji coba di bawah untuk mengisi formulir dan kode keamanan secara otomatis.
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                        <button
                            type="button"
                            @click="fillDemo('kwarcab', 'kwarcab.admin', 'scout2530@15cbo')"
                            :class="selectedDemo === 'kwarcab' ? 'bg-scout-950 text-white border-scout-950' : 'bg-white text-scout-950 border-scout-200 hover:border-scout-500'"
                            class="min-h-[44px] sm:min-h-[38px] px-3 py-2 rounded-lg border text-xs sm:text-[11px] font-bold transition-colors whitespace-nowrap"
                        >
                            Demo Kwarcab
                        </button>
                        <button
                            type="button"
                            @click="fillDemo('kwarran', 'kwaran.cibinong', 'scout2530@15cbo')"
                            :class="selectedDemo === 'kwarran' ? 'bg-scout-950 text-white border-scout-950' : 'bg-white text-scout-950 border-scout-200 hover:border-scout-500'"
                            class="min-h-[44px] sm:min-h-[38px] px-3 py-2 rounded-lg border text-xs sm:text-[11px] font-bold transition-colors whitespace-nowrap"
                        >
                            Demo Kwarran
                        </button>
                        <button
                            type="button"
                            @click="fillDemo('gudep', 'gudep.01001', 'scout2530@15cbo')"
                            :class="selectedDemo === 'gudep' ? 'bg-scout-950 text-white border-scout-950' : 'bg-white text-scout-950 border-scout-200 hover:border-scout-500'"
                            class="min-h-[44px] sm:min-h-[38px] px-3 py-2 rounded-lg border text-xs sm:text-[11px] font-bold transition-colors whitespace-nowrap"
                        >
                            Demo Pembina
                        </button>
                    </div>
                    <p x-show="selectedDemo !== ''" x-cloak class="text-[11px] font-semibold text-scout-800">
                        Kredensial uji coba dan kode keamanan telah diisikan. Klik tombol Masuk e-Pandu untuk melanjutkan.
                    </p>
                </div>
            </div>
        </div>

        <!-- Subtle Footer Note -->
        <p class="text-center lg:text-left text-[11px] text-stone-500 pt-4">
            &copy; {{ date('Y') }} Kwartir Cabang Gerakan Pramuka Kabupaten Bogor.
        </p>

    </main>
</div>

<script>
    function portalLoginApp(accountsByRole) {
        const grouped = accountsByRole || {};
        const initialRole = @json($initialRole);
        const oldIdentifier = @json(old('identifier', ''));
        const roleAccounts = Array.isArray(grouped[initialRole]) ? grouped[initialRole] : [];
        const defaultIdentifier = oldIdentifier !== ''
            ? oldIdentifier
            : (roleAccounts.length > 0 ? roleAccounts[0].identifier : '');

        return {
            accountsByRole: grouped,
            captchaCode: @json($captchaCode),
            showPassword: false,
            showResetHelp: false,
            demoDrawerOpen: false,
            selectedDemo: '',
            manualIdentifier: false,
            refreshingCaptcha: false,
            submitting: false,
            form: {
                role: initialRole,
                identifier: defaultIdentifier,
                password: '',
                captcha: '',
            },

            get isManualOnlyRole() {
                return this.form.role === 'gudep' || this.form.role === 'satudata';
            },

            get accountsForRole() {
                if (this.isManualOnlyRole) return [];
                return Array.isArray(this.accountsByRole[this.form.role])
                    ? this.accountsByRole[this.form.role]
                    : [];
            },

            get roleLabel() {
                const labels = {
                    kwarcab: 'Kwarcab',
                    kwarran: 'Kwarran',
                    gudep: 'Gugus Depan',
                    satudata: 'Satu Data',
                };
                return labels[this.form.role] || 'Akun';
            },

            onRoleChange() {
                this.manualIdentifier = this.isManualOnlyRole;
                const list = this.accountsForRole;
                this.form.identifier = (!this.isManualOnlyRole && list.length > 0) ? list[0].identifier : '';
            },

            fillDemo(role, identifier, password) {
                this.selectedDemo = role;
                this.manualIdentifier = false;
                this.form.role = role;
                this.form.identifier = identifier;
                this.form.password = password;
                this.form.captcha = this.captchaCode;
            },

            refreshCaptcha() {
                if (this.refreshingCaptcha) return;
                this.refreshingCaptcha = true;

                fetch("{{ route('api.refresh-captcha') }}")
                    .then((res) => res.json())
                    .then((data) => {
                        if (data.status === 'success' && data.code) {
                            this.captchaCode = data.code;
                            if (this.selectedDemo !== '') {
                                this.form.captcha = data.code;
                            }
                        }
                    })
                    .catch(() => {
                        // Keep existing session code intact on transient network failure
                    })
                    .finally(() => {
                        this.refreshingCaptcha = false;
                    });
            },
        };
    }
</script>
@endsection
