<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    @php
        $jurusanCount = $jurusans->count();
        $uniqueCodes = $jurusans->pluck('kode_jurusan')->unique()->count();
        $latestJurusan = $jurusans->sortByDesc('updated_at')->first();
    @endphp

    <div class="">
        <div class="space-y-8">
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#0E329B] to-[#1937B8] text-white p-8 shadow-2xl">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                    <div>
                        <p class="uppercase tracking-[0.4em] text-white/60 text-xs font-semibold">Arsip Jurusan</p>
                        <h1 class="mt-4 text-3xl font-bold">Pengelolaan Data Jurusan</h1>
                        <p class="mt-2 text-white/80 text-sm max-w-2xl">
                            Seluruh jurusan yang terdaftar di sekolah tercatat rapi di sini.
                        </p>
                    </div>
                    <a href="{{ route('jurusan.create') }}" class="inline-flex items-center gap-2 rounded-2xl bg-[#f48c06] px-5 py-3 text-sm font-semibold shadow-lg shadow-[#000]/20 hover:bg-[#dc7b04] transition">
                        <i class="fa-solid fa-plus"></i> Tambah Jurusan
                    </a>
                </div>
                <div class="absolute -right-10 -bottom-10 w-48 h-48 rounded-full bg-white/10 blur-3xl"></div>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <div class="rounded-2xl border border-white/50 bg-white shadow-lg p-5 flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#0E329B]/10 text-[#0E329B]">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-widest text-[#0E329B]/70 font-semibold">Total Jurusan</p>
                        <p class="text-3xl font-bold text-[#0E329B]">{{ $jurusanCount }}</p>
                    </div>
                </div>

                <div class="rounded-2xl border border-white/50 bg-white shadow-lg p-5 flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#1937B8]/10 text-[#1937B8]">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-widest text-[#1937B8]/70 font-semibold">Pembaruan Terakhir</p>
                        <p class="text-lg font-semibold text-[#1937B8]">
                            {{ optional($latestJurusan?->updated_at)->translatedFormat('d M Y') ?? 'Belum ada data' }}
                        </p>
                        <p class="text-xs text-slate-500">
                            {{ $latestJurusan?->nama_jurusan ?? 'Menunggu entri pertama' }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-3xl border border-white/60 shadow-xl">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-6 py-4">
                    <h3 class="text-xl font-bold text-[#0E329B]">Data Jurusan</h3>
                </div>

                <div class="px-6 py-4 border-b border-slate-200 bg-[#f9fafc]">
                    <form method="GET" class="flex flex-col gap-3 sm:flex-row sm:items-center sm:gap-4">
                        <div class="flex-1">
                            <label for="search-jurusan" class="text-xs font-semibold text-[#0E329B] uppercase tracking-widest">Cari Kode / Nama Jurusan</label>
                            <input
                                id="search-jurusan"
                                name="search"
                                type="text"
                                value="{{ request('search') }}"
                                placeholder="Ketik kode atau nama jurusan"
                                class="mt-2 w-full rounded-2xl border border-[#0E329B]/20 px-4 py-3 text-sm text-slate-700 placeholder-slate-400 focus:border-[#0E329B] focus:ring-2 focus:ring-[#0E329B]/30"
                            >
                        </div>
                        <div class="flex gap-2 sm:self-end">
                            <button type="submit" class="inline-flex items-center gap-2 rounded-full bg-[#0E329B] px-4 py-2 text-xs font-semibold text-white shadow-lg shadow-[#0E329B]/30 hover:-translate-y-0.5 transition">
                                <i class="fa-solid fa-magnifying-glass text-[11px]"></i> Cari
                            </button>
                            <a href="{{ route('jurusan.index') }}" class="inline-flex items-center gap-2 rounded-full border border-[#0E329B]/20 px-4 py-2 text-xs font-semibold text-[#0E329B] hover:bg-[#0E329B]/5 transition">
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
                                <th scope="col" class="px-6 py-4 text-left">Kode Jurusan</th>
                                <th scope="col" class="px-6 py-4 text-left">Nama Jurusan</th>
                                <th scope="col" class="px-6 py-4 text-left">Terdaftar</th>
                                <th scope="col" class="px-6 py-4 text-left">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($jurusans as $j)
                                <tr class="border-b border-slate-100 last:border-0 hover:bg-[#f9fafc] transition">
                                    <td class="px-6 py-4 font-semibold text-slate-800">{{ $loop->iteration }}</td>
                                    <td class="px-6 py-4 font-mono text-[#0E329B]">{{ $j->kode_jurusan }}</td>
                                    <td class="px-6 py-4 text-slate-700">{{ $j->nama_jurusan }}</td>
                                    <td class="px-6 py-4 text-slate-500">
                                        {{ optional($j->created_at)->translatedFormat('d M Y') ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 flex-row flex gap-2">
                                        <a href="{{ route('jurusan.show', $j->id) }}" class="inline-flex items-center gap-2 rounded-full border border-[#0E329B]/20 px-4 py-2 text-xs font-semibold text-[#0E329B] hover:bg-[#0E329B]/5 transition">
                                            <i class="fa-solid fa-eye text-[11px]"></i> Detail
                                        </a>
                                        <a href="{{ route('jurusan.edit', $j->id) }}" class="inline-flex items-center gap-2 rounded-full border border-[#0E329B]/20 px-4 py-2 text-xs font-semibold text-[#0E329B] hover:bg-[#0E329B]/5 transition">
                                            <i class="fa-solid fa-pen-to-square text-[11px]"></i> Edit
                                        </a>

                                        <form action="{{ route('jurusan.destroy', $j->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="inline-flex items-center gap-2 rounded-full border border-[#0E329B]/20 px-4 py-2 text-xs font-semibold text-[#0E329B] hover:bg-[#0E329B]/5 transition">
                                                <i class="fa-solid fa-trash text-[11px]"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                        
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                                        Belum ada jurusan yang diarsipkan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
