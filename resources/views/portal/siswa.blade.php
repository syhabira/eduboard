<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Data Siswa (Ringkas)
        </h2>
    </x-slot>

    <div class="space-y-8">
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#0E329B] to-[#1937B8] text-white p-8 shadow-2xl">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                <div>
                    <p class="uppercase tracking-[0.4em] text-white/60 text-xs font-semibold">Akses Terbatas</p>
                    <h1 class="mt-4 text-3xl font-bold">Informasi Siswa</h1>
                    <p class="mt-2 text-white/80 text-sm max-w-2xl">
                        Tampilan ringkas untuk pengguna non-admin. Hanya menampilkan informasi umum tanpa data pribadi sensitif.
                    </p>
                </div>
                <div class="rounded-2xl bg-white/10 px-5 py-4 text-sm font-semibold">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-white/20"><i class="fa-solid fa-eye-slash"></i></span>
                        <div class="text-left">
                            <p class="text-xs uppercase tracking-[0.3em] text-white/70">Privasi</p>
                            <p>Tidak menampilkan NISN, alamat, atau detail pribadi.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="absolute -right-10 -bottom-10 w-48 h-48 rounded-full bg-white/10 blur-3xl"></div>
        </div>

        <div class="bg-white rounded-3xl border border-white/60 shadow-xl">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-6 py-4">
                <div>
                    <p class="text-xs uppercase tracking-[0.4em] text-[#0E329B]/60 font-semibold">Filter</p>
                    <h3 class="text-xl font-bold text-[#0E329B]">Cari Siswa</h3>
                </div>
            </div>

            <div class="px-6 py-4 border-b border-slate-200 bg-[#f9fafc]">
                <form method="GET" class="grid gap-3 md:grid-cols-4 items-end">
                    <div class="md:col-span-2">
                        <label for="search" class="text-xs font-semibold text-[#0E329B] uppercase tracking-widest">Cari Nama</label>
                        <input
                            id="search"
                            name="search"
                            type="text"
                            value="{{ request('search') }}"
                            placeholder="Ketik nama siswa"
                            class="mt-2 w-full rounded-2xl border border-[#0E329B]/20 px-4 py-3 text-sm text-slate-700 placeholder-slate-400 focus:border-[#0E329B] focus:ring-2 focus:ring-[#0E329B]/30"
                        >
                    </div>
                    <div>
                        <label for="jurusan_id" class="text-xs font-semibold text-[#0E329B] uppercase tracking-widest">Jurusan</label>
                        <select
                            id="jurusan_id"
                            name="jurusan_id"
                            class="mt-2 w-full rounded-2xl border border-[#0E329B]/20 px-4 py-3 text-sm text-slate-700 focus:border-[#0E329B] focus:ring-2 focus:ring-[#0E329B]/30 bg-white"
                        >
                            <option value="">Semua</option>
                            @foreach ($jurusans as $j)
                                <option value="{{ $j->id }}" {{ request('jurusan_id') == $j->id ? 'selected' : '' }}>
                                    {{ $j->nama_jurusan }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="kelas_id" class="text-xs font-semibold text-[#0E329B] uppercase tracking-widest">Kelas Aktif</label>
                        <select
                            id="kelas_id"
                            name="kelas_id"
                            class="mt-2 w-full rounded-2xl border border-[#0E329B]/20 px-4 py-3 text-sm text-slate-700 focus:border-[#0E329B] focus:ring-2 focus:ring-[#0E329B]/30 bg-white"
                        >
                            <option value="">Semua</option>
                            @foreach ($kelas as $k)
                                <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex gap-2 md:justify-end">
                        <button type="submit" class="inline-flex items-center gap-2 rounded-full bg-[#0E329B] px-4 py-2 text-xs font-semibold text-white shadow-lg shadow-[#0E329B]/30 hover:-translate-y-0.5 transition">
                            <i class="fa-solid fa-magnifying-glass text-[11px]"></i> Filter
                        </button>
                        <a href="{{ route('portal.siswa') }}" class="inline-flex items-center gap-2 rounded-full border border-[#0E329B]/20 px-4 py-2 text-xs font-semibold text-[#0E329B] hover:bg-[#0E329B]/5 transition">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <div class="relative overflow-x-auto">
                <table class="w-full text-sm text-slate-600">
                    <thead class="bg-[#0E329B]/5 text-[#0E329B] text-xs uppercase tracking-widest">
                        <tr>
                            <th scope="col" class="px-6 py-4 text-left">No</th>
                            <th scope="col" class="px-6 py-4 text-left">Nama</th>
                            <th scope="col" class="px-6 py-4 text-left">Jurusan</th>
                            <th scope="col" class="px-6 py-4 text-left">Tahun Ajar</th>
                            <th scope="col" class="px-6 py-4 text-left">Kelas Aktif</th>
                            <th scope="col" class="px-6 py-4 text-left">Gender</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($siswas as $s)
                            <tr class="border-b border-slate-100 last:border-0 hover:bg-[#f9fafc] transition">
                                <td class="px-6 py-4 font-semibold text-slate-800">{{ ($siswas->currentPage() - 1) * $siswas->perPage() + $loop->iteration }}</td>
                                <td class="px-6 py-4 text-slate-700">{{ $s->nama }}</td>
                                <td class="px-6 py-4 text-slate-700">
                                    {{ optional($s->jurusan)->nama_jurusan ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-slate-700">
                                    {{ optional($s->tahunAjar)->nama_tahun ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-slate-700">
                                    {{ optional(optional($s->activeKelasDetail)->kelas)->nama_kelas ?? '-' }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center gap-2 rounded-full bg-[#0E329B]/5 px-3 py-1 text-xs font-semibold text-[#0E329B]">
                                        <span class="inline-block h-2 w-2 rounded-full {{ $s->jenis_kelamin === 'L' ? 'bg-[#0E329B]' : 'bg-[#f48c06]' }}"></span>
                                        {{ $s->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-slate-500">
                                    Belum ada data yang dapat ditampilkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4">
                {{ $siswas->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
