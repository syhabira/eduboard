<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }} - Register</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gradient-to-b from-[#dde5ff] via-[#f1f1f1] to-white text-slate-900 selection:bg-[#1937B8]/20 selection:text-[#1937B8] antialiased">
        <div class="min-h-screen flex items-center justify-center px-4 py-12 relative overflow-hidden">
            <div class="absolute inset-0 pointer-events-none">
                <div class="absolute -top-16 right-8 w-72 h-72 bg-[#1937B8]/20 blur-[140px] rounded-full"></div>
                <div class="absolute bottom-0 left-0 w-64 h-64 bg-[#FEAA00]/30 blur-[140px] rounded-full"></div>
                <div class="absolute top-10 left-32 w-40 h-40 bg-[#1937B8]/15 blur-[90px] rounded-full"></div>
            </div>

            <div class="relative w-full max-w-6xl grid gap-12 lg:grid-cols-2 items-center bg-white/70 lg:bg-transparent rounded-[36px] lg:rounded-none px-6 sm:px-10 lg:px-0">
                <div class="space-y-6 lg:pr-12">
                    <p class="text-xs uppercase tracking-[0.5em] text-[#FEAA00] font-semibold">Halo Calon Siswa</p>
                    <h1 class="text-4xl font-bold text-[#1937B8] leading-tight">Gabung dan Nikmati Pengalaman Pendataan Terbaik</h1>
                    <p class="text-sm text-slate-600">Buat akun baru dan rasakan tampilan modern bernuansa putih, oranye, dan navy yang senada dengan halaman utama. Semua proses pendaftaran siswa menjadi lebih mudah.</p>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl border border-[#1937B8]/10 bg-white/70 px-5 py-4">
                            <p class="text-sm font-semibold text-[#1937B8]">Data Aman</p>
                            <p class="text-xs text-slate-500 mt-1">Seluruh informasi siswa tersimpan aman dengan enkripsi.</p>
                        </div>
                        <div class="rounded-2xl border border-[#1937B8]/10 bg-white/70 px-5 py-4">
                            <p class="text-sm font-semibold text-[#1937B8]">Mudah Diakses</p>
                            <p class="text-xs text-slate-500 mt-1">Pantau data kapan saja melalui dashboard yang responsif.</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-full border border-[#1937B8]/30 text-[#1937B8] font-semibold px-6 py-3 hover:bg-[#FEAA00]/10 transition">
                                Sudah punya akun?
                            </a>
                        @endif
                        <a href="{{ url('/') }}" class="inline-flex items-center gap-2 rounded-full bg-[#FEAA00] text-[#1937B8] font-semibold px-6 py-3 shadow-md shadow-[#FEAA00]/40 hover:-translate-y-0.5 transition">
                            Kembali ke Beranda
                        </a>
                    </div>
                </div>

                <div class="relative">
                    <div class="bg-white rounded-[30px] px-8 py-10 shadow-[0_25px_70px_rgba(25,55,184,0.15)] border border-[#1937B8]/5">
                        <div class="text-center">
                            <p class="text-xs uppercase tracking-[0.4em] text-[#FEAA00] font-semibold">Register</p>
                            <h2 class="mt-3 text-3xl font-bold text-[#1937B8]">Buat Akun Baru</h2>
                            <p class="mt-2 text-sm text-slate-500">Isi data berikut untuk mulai menggunakan aplikasi.</p>
                        </div>

                        <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-6">
                            @csrf

                            <div>
                                <label for="name" class="text-sm font-semibold text-[#1937B8]">Nama Lengkap</label>
                                <input
                                    id="name"
                                    name="name"
                                    type="text"
                                    value="{{ old('name') }}"
                                    required
                                    autofocus
                                    autocomplete="name"
                                    placeholder="Nama lengkap"
                                    class="mt-2 w-full rounded-2xl border border-[#1937B8]/20 px-4 py-3 text-sm text-slate-700 placeholder-slate-400 focus:border-[#1937B8] focus:ring-2 focus:ring-[#1937B8]/40"
                                >
                                @error('name')
                                    <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="text-sm font-semibold text-[#1937B8]">Email</label>
                                <input
                                    id="email"
                                    name="email"
                                    type="email"
                                    value="{{ old('email') }}"
                                    required
                                    autocomplete="username"
                                    placeholder="nama@email.com"
                                    class="mt-2 w-full rounded-2xl border border-[#1937B8]/20 px-4 py-3 text-sm text-slate-700 placeholder-slate-400 focus:border-[#1937B8] focus:ring-2 focus:ring-[#1937B8]/40"
                                >
                                @error('email')
                                    <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="password" class="text-sm font-semibold text-[#1937B8]">Password</label>
                                <input
                                    id="password"
                                    name="password"
                                    type="password"
                                    required
                                    autocomplete="new-password"
                                    placeholder="********"
                                    class="mt-2 w-full rounded-2xl border border-[#1937B8]/20 px-4 py-3 text-sm text-slate-700 placeholder-slate-400 focus:border-[#1937B8] focus:ring-2 focus:ring-[#1937B8]/40"
                                >
                                @error('password')
                                    <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="password_confirmation" class="text-sm font-semibold text-[#1937B8]">Konfirmasi Password</label>
                                <input
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    type="password"
                                    required
                                    autocomplete="new-password"
                                    placeholder="********"
                                    class="mt-2 w-full rounded-2xl border border-[#1937B8]/20 px-4 py-3 text-sm text-slate-700 placeholder-slate-400 focus:border-[#1937B8] focus:ring-2 focus:ring-[#1937B8]/40"
                                >
                                @error('password_confirmation')
                                    <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit" class="inline-flex w-full justify-center rounded-full bg-[#1937B8] text-white font-semibold py-3 shadow-lg shadow-[#1937B8]/40 hover:-translate-y-0.5 transition">
                                Daftar
                            </button>

                            @if (Route::has('login'))
                                <p class="text-center text-sm text-slate-500">
                                    Sudah punya akun?
                                    <a href="{{ route('login') }}" class="font-semibold text-[#1937B8] hover:text-[#FEAA00] transition">Masuk sekarang</a>
                                </p>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
