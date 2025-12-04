<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }} - Tambah Siswa</title>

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
                    <p class="text-xs uppercase tracking-[0.5em] text-[#FEAA00] font-semibold">Data Siswa</p>
                    <h1 class="text-4xl font-bold text-[#1937B8] leading-tight">Tambah Siswa Baru</h1>
                    <p class="text-sm text-slate-600">Lengkapi informasi siswa berikut untuk mencatat data siswa baru dengan cepat dan mudah.</p>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl border border-[#1937B8]/10 bg-white/70 px-5 py-4">
                            <p class="text-sm font-semibold text-[#1937B8]">Profil Lengkap</p>
                            <p class="text-xs text-slate-500 mt-1">Catat identitas dan penempatan jurusan siswa.</p>
                        </div>
                        <div class="rounded-2xl border border-[#1937B8]/10 bg-white/70 px-5 py-4">
                            <p class="text-sm font-semibold text-[#1937B8]">Terhubung Tahun Ajar</p>
                            <p class="text-xs text-slate-500 mt-1">Pastikan siswa tercatat di tahun ajar yang aktif.</p>
                        </div>
                    </div>
                </div>

                <div class="relative">
                    <div class="bg-white rounded-[30px] px-8 py-10 shadow-[0_25px_70px_rgba(25,55,184,0.15)] border border-[#1937B8]/5">
                        <div class="text-center">
                            <p class="text-xs uppercase tracking-[0.4em] text-[#FEAA00] font-semibold">Tambah Siswa</p>
                            <h2 class="mt-3 text-3xl font-bold text-[#1937B8]">Formulir Data</h2>
                            <p class="mt-2 text-sm text-slate-500">Isi data berikut untuk menambah siswa.</p>
                        </div>

                        <form method="POST" action="{{ route('siswa.store') }}" class="mt-8 space-y-6" enctype="multipart/form-data">
                            @csrf

                            <div>
                                <label for="nisn" class="text-sm font-semibold text-[#1937B8]">NISN</label>
                                <input
                                    id="nisn"
                                    name="nisn"
                                    type="text"
                                    required
                                    value="{{ old('nisn') }}"
                                    placeholder="Masukkan NISN"
                                    class="mt-2 w-full rounded-2xl border border-[#1937B8]/20 px-4 py-3 text-sm text-slate-700 placeholder-slate-400 focus:border-[#1937B8] focus:ring-2 focus:ring-[#1937B8]/40"
                                >
                                @error('nisn')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="nama" class="text-sm font-semibold text-[#1937B8]">Nama Lengkap</label>
                                <input
                                    id="nama"
                                    name="nama"
                                    type="text"
                                    required
                                    value="{{ old('nama') }}"
                                    placeholder="Nama lengkap siswa"
                                    class="mt-2 w-full rounded-2xl border border-[#1937B8]/20 px-4 py-3 text-sm text-slate-700 placeholder-slate-400 focus:border-[#1937B8] focus:ring-2 focus:ring-[#1937B8]/40"
                                >
                                @error('nama')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="jenis_kelamin" class="text-sm font-semibold text-[#1937B8]">Jenis Kelamin</label>
                                    <select
                                        id="jenis_kelamin"
                                        name="jenis_kelamin"
                                        required
                                    class="mt-2 w-full rounded-2xl border border-[#1937B8]/20 px-4 py-3 text-sm text-slate-700 focus:border-[#1937B8] focus:ring-2 focus:ring-[#1937B8]/40 bg-white"
                                    >
                                        <option value="" disabled {{ old('jenis_kelamin') ? '' : 'selected' }}>Pilih jenis kelamin</option>
                                        <option value="L" {{ old('jenis_kelamin') === 'L' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="P" {{ old('jenis_kelamin') === 'P' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                    @error('jenis_kelamin')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="tanggal_lahir" class="text-sm font-semibold text-[#1937B8]">Tanggal Lahir</label>
                                    <input
                                        id="tanggal_lahir"
                                        name="tanggal_lahir"
                                        type="date"
                                        value="{{ old('tanggal_lahir') }}"
                                        class="mt-2 w-full rounded-2xl border border-[#1937B8]/20 px-4 py-3 text-sm text-slate-700 focus:border-[#1937B8] focus:ring-2 focus:ring-[#1937B8]/40"
                                    >
                                    @error('tanggal_lahir')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div>
                                <label for="alamat" class="text-sm font-semibold text-[#1937B8]">Alamat</label>
                                <textarea
                                    id="alamat"
                                    name="alamat"
                                    rows="3"
                                    placeholder="Alamat lengkap"
                                    class="mt-2 w-full rounded-2xl border border-[#1937B8]/20 px-4 py-3 text-sm text-slate-700 placeholder-slate-400 focus:border-[#1937B8] focus:ring-2 focus:ring-[#1937B8]/40"
                                    >{{ old('alamat') }}</textarea>
                                @error('alamat')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="jurusan_id" class="text-sm font-semibold text-[#1937B8]">Jurusan</label>
                                    <select
                                        id="jurusan_id"
                                        name="jurusan_id"
                                        class="mt-2 w-full rounded-2xl border border-[#1937B8]/20 px-4 py-3 text-sm text-slate-700 focus:border-[#1937B8] focus:ring-2 focus:ring-[#1937B8]/40 bg-white"
                                    >
                                        <option value="" {{ old('jurusan_id') ? '' : 'selected' }}>Pilih jurusan</option>
                                        @foreach ($jurusans as $j)
                                            <option value="{{ $j->id }}" {{ (string) old('jurusan_id') === (string) $j->id ? 'selected' : '' }}>{{ $j->nama_jurusan }}</option>
                                        @endforeach
                                    </select>
                                    @error('jurusan_id')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="tahun_ajar_id" class="text-sm font-semibold text-[#1937B8]">Tahun Ajar</label>
                                    <select
                                        id="tahun_ajar_id"
                                        name="tahun_ajar_id"
                                        class="mt-2 w-full rounded-2xl border border-[#1937B8]/20 px-4 py-3 text-sm text-slate-700 focus:border-[#1937B8] focus:ring-2 focus:ring-[#1937B8]/40 bg-white"
                                    >
                                        <option value="" {{ old('tahun_ajar_id') ? '' : 'selected' }}>Pilih tahun ajar</option>
                                        @foreach ($tahunajar as $t)
                                            <option value="{{ $t->id }}" {{ (string) old('tahun_ajar_id') === (string) $t->id ? 'selected' : '' }}>{{ $t->nama_tahun }}</option>
                                        @endforeach
                                    </select>
                                @error('tahun_ajar_id')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="kelas_id" class="text-sm font-semibold text-[#1937B8]">Kelas Aktif</label>
                                <select
                                    id="kelas_id"
                                    name="kelas_id"
                                    class="mt-2 w-full rounded-2xl border border-[#1937B8]/20 px-4 py-3 text-sm text-slate-700 focus:border-[#1937B8] focus:ring-2 focus:ring-[#1937B8]/40 bg-white"
                                >
                                    <option value="">Pilih kelas</option>
                                    @foreach ($kelas as $k)
                                        <option value="{{ $k->id }}" {{ (string) old('kelas_id') === (string) $k->id ? 'selected' : '' }}>
                                            {{ $k->nama_kelas }}
                                        </option>
                                    @endforeach
                                </select>
                                <p class="mt-1 text-[11px] text-slate-500">Jika diisi, siswa otomatis tercatat di kelas tersebut.</p>
                                @error('kelas_id')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            </div>

                            <div>
                                <label for="foto" class="text-sm font-semibold text-[#1937B8]">Foto (opsional)</label>
                                <input
                                    id="foto"
                                    name="foto"
                                    type="file"
                                    accept="image/*"
                                    class="mt-2 w-full rounded-2xl border border-[#1937B8]/20 px-4 py-3 text-sm text-slate-700 focus:border-[#1937B8] focus:ring-2 focus:ring-[#1937B8]/40 bg-white"
                                >
                                @error('foto')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit" class="inline-flex w-full justify-center rounded-full bg-[#1937B8] text-white font-semibold py-3 shadow-lg shadow-[#1937B8]/40 hover:-translate-y-0.5 transition">
                                Tambah
                            </button>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
