<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="space-y-8">
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#0E329B] to-[#1937B8] text-white p-8 shadow-2xl">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                <div>
                    <p class="uppercase tracking-[0.4em] text-white/60 text-xs font-semibold">DAshboard</p>
                    <h1 class="mt-2 text-3xl font-bold">EduBoard</h1>
                    <p class="mt-2 text-white/80 text-sm max-w-2xl">
                        Sistem Pendataan Siswa Berbasis Digital.
                    </p>
                </div>
            </div>
            <div class="absolute -right-10 -bottom-10 w-48 h-48 rounded-full bg-white/10 blur-3xl"></div>
        </div>

        <div class="grid gap-6 md:grid-cols-4">
            <div class="rounded-2xl border border-white/50 bg-white shadow-lg p-5 flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#0E329B]/10 text-[#0E329B]">
                    <i class="fa-solid fa-user-graduate"></i>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-widest text-[#0E329B]/70 font-semibold">Total Siswa</p>
                    <p class="text-3xl font-bold text-[#0E329B]">{{ $stats['siswa'] ?? 0 }}</p>
                </div>
            </div>
            <div class="rounded-2xl border border-white/50 bg-white shadow-lg p-5 flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#f48c06]/10 text-[#f48c06]">
                    <i class="fa-solid fa-building-columns"></i>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-widest text-[#f48c06]/70 font-semibold">Jurusan</p>
                    <p class="text-3xl font-bold text-[#f48c06]">{{ $stats['jurusan'] ?? 0 }}</p>
                </div>
            </div>
            <div class="rounded-2xl border border-white/50 bg-white shadow-lg p-5 flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#0E329B]/10 text-[#0E329B]">
                    <i class="fa-solid fa-house-chimney"></i>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-widest text-[#0E329B]/70 font-semibold">Kelas</p>
                    <p class="text-3xl font-bold text-[#0E329B]">{{ $stats['kelas'] ?? 0 }}</p>
                </div>
            </div>
            <div class="rounded-2xl border border-white/50 bg-white shadow-lg p-5 flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#1937B8]/10 text-[#1937B8]">
                    <i class="fa-solid fa-calendar-days"></i>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-widest text-[#1937B8]/70 font-semibold">Tahun Ajar</p>
                    <p class="text-3xl font-bold text-[#1937B8]">{{ $stats['tahunAjar'] ?? 0 }}</p>
                </div>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <div class="bg-white rounded-3xl border border-white/60 shadow-xl">
                <div class="flex items-center justify-between gap-3 border-b border-slate-200 px-6 py-4">
                    <div>
                        <p class="text-xs uppercase tracking-[0.4em] text-[#0E329B]/60 font-semibold">Data Terbaru</p>
                        <h3 class="text-xl font-bold text-[#0E329B]">Siswa Terdaftar</h3>
                    </div>
                    <a href="{{ route('siswa.index') }}" class="text-xs font-semibold text-[#0E329B] hover:underline">Lihat semua</a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($latestSiswa as $s)
                        <div class="px-6 py-4 flex items-center justify-between">
                            <div>
                                <p class="text-sm font-semibold text-slate-800">{{ $s->nama }}</p>
                                <p class="text-xs text-slate-500">NISN {{ $s->nisn }}</p>
                            </div>
                            <span class="inline-flex items-center gap-2 rounded-full bg-[#0E329B]/5 px-3 py-1 text-xs font-semibold text-[#0E329B]">
                                {{ optional($s->jurusan)->nama_jurusan ?? '-' }}
                            </span>
                        </div>
                    @empty
                        <div class="px-6 py-8 text-center text-slate-500">Belum ada data siswa.</div>
                    @endforelse
                </div>
            </div>

            <div class="bg-white rounded-3xl border border-white/60 shadow-xl">
                <div class="flex items-center justify-between gap-3 border-b border-slate-200 px-6 py-4">
                    <div>
                        <p class="text-xs uppercase tracking-[0.4em] text-[#0E329B]/60 font-semibold">Data Terbaru</p>
                        <h3 class="text-xl font-bold text-[#0E329B]">Kelas Terbaru</h3>
                    </div>
                    <a href="{{ route('kelas.index') }}" class="text-xs font-semibold text-[#0E329B] hover:underline">Lihat semua</a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($latestKelas as $k)
                        <div class="px-6 py-4 flex items-center justify-between">
                            <div>
                                <p class="text-sm font-semibold text-slate-800">{{ $k->nama_kelas }}</p>
                                <p class="text-xs text-slate-500">{{ $k->level_kelas }} • {{ optional($k->tahunAjar)->nama_tahun ?? '-' }}</p>
                            </div>
                            <span class="inline-flex items-center gap-2 rounded-full bg-[#f48c06]/10 px-3 py-1 text-xs font-semibold text-[#f48c06]">
                                {{ optional($k->jurusan)->nama_jurusan ?? '-' }}
                            </span>
                        </div>
                    @empty
                        <div class="px-6 py-8 text-center text-slate-500">Belum ada data kelas.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
