<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Jurusan
        </h2>
    </x-slot>

    @php
        $kelasCount = $kelas->count();
        $siswaCount = $siswas->count();
    @endphp

    <div class="">
        <div class="space-y-8">
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#0E329B] to-[#1937B8] text-white p-8 shadow-2xl">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                    <div>
                        <p class="uppercase tracking-[0.4em] text-white/60 text-xs font-semibold">Profil Jurusan</p>
                        <h1 class="mt-3 text-3xl font-bold">{{ $jurusan->nama_jurusan }}</h1>
                        <div class="mt-3 flex flex-wrap items-center gap-2 text-sm font-semibold text-white/80">
                            <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1">
                                <span class="inline-block h-2 w-2 rounded-full bg-white"></span>
                                Kode: {{ $jurusan->kode_jurusan }}
                            </span>
                            <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1">
                                <i class="fa-solid fa-user-group text-xs"></i>
                                {{ $kelasCount }} kelas
                            </span>
                            <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1">
                                <i class="fa-solid fa-user-graduate text-xs"></i>
                                {{ $siswaCount }} siswa
                            </span>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('jurusan.edit', $jurusan->id) }}" class="inline-flex items-center gap-2 rounded-2xl bg-white/15 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-[#000]/20 hover:bg-white/25 transition">
                            <i class="fa-solid fa-pen-to-square text-xs"></i> Edit Jurusan
                        </a>
                        <a href="{{ route('jurusan.index') }}" class="inline-flex items-center gap-2 rounded-2xl bg-white/10 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-[#000]/20 hover:bg-white/20 transition">
                            <i class="fa-solid fa-arrow-left text-xs"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="absolute -right-10 -bottom-10 w-48 h-48 rounded-full bg-white/10 blur-3xl"></div>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <div class="rounded-2xl border border-white/50 bg-white shadow-lg p-5 flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#0E329B]/10 text-[#0E329B]">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-widest text-[#0E329B]/70 font-semibold">Total Kelas</p>
                        <p class="text-3xl font-bold text-[#0E329B]">{{ $kelasCount }}</p>
                        <p class="text-xs text-slate-500">Kelas terhubung</p>
                    </div>
                </div>
                <div class="rounded-2xl border border-white/50 bg-white shadow-lg p-5 flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#f48c06]/10 text-[#f48c06]">
                        <i class="fa-solid fa-user-graduate"></i>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-widest text-[#f48c06]/70 font-semibold">Total Siswa</p>
                        <p class="text-3xl font-bold text-[#f48c06]">{{ $siswaCount }}</p>
                        <p class="text-xs text-slate-500">Siswa terhubung</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-3xl border border-white/60 shadow-xl">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-6 py-4">
                    <div>
                        <p class="text-xs uppercase tracking-[0.4em] text-[#0E329B]/60 font-semibold">Kelas</p>
                        <h3 class="text-xl font-bold text-[#0E329B]">Daftar Kelas</h3>
                    </div>
                </div>

                <div class="relative overflow-x-auto">
                    <table class="w-full text-sm text-slate-600">
                        <thead class="bg-[#0E329B]/5 text-[#0E329B] text-xs uppercase tracking-widest">
                            <tr>
                                <th scope="col" class="px-6 py-4 text-left">No</th>
                                <th scope="col" class="px-6 py-4 text-left">Nama Kelas</th>
                                <th scope="col" class="px-6 py-4 text-left">Tingkat</th>
                                <th scope="col" class="px-6 py-4 text-left">Tahun Ajar</th>
                                <th scope="col" class="px-6 py-4 text-left">Siswa Aktif</th>
                                <th scope="col" class="px-6 py-4 text-left">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($kelas as $k)
                                <tr class="border-b border-slate-100 last:border-0 hover:bg-[#f9fafc] transition">
                                    <td class="px-6 py-4 font-semibold text-slate-800">{{ $loop->iteration }}</td>
                                    <td class="px-6 py-4 text-slate-700">{{ $k->nama_kelas }}</td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center gap-2 rounded-full bg-[#f48c06]/5 px-3 py-1 text-xs font-semibold text-[#f48c06]">
                                            <span class="inline-block h-2 w-2 rounded-full bg-[#f48c06]"></span>
                                            {{ $k->level_kelas }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-slate-700">
                                        {{ optional($k->tahunAjar)->nama_tahun ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 text-slate-800 font-semibold">
                                        {{ $k->active_members_count ?? 0 }}
                                    </td>
                                    <td class="px-6 py-4 flex flex-wrap gap-2">
                                        <a href="{{ route('kelas.show', $k->id) }}" class="inline-flex items-center gap-2 rounded-full border border-[#0E329B]/20 px-4 py-2 text-xs font-semibold text-[#0E329B] hover:bg-[#0E329B]/5 transition">
                                            <i class="fa-solid fa-eye text-[11px]"></i> Detail
                                        </a>
                                        <a href="{{ route('kelas.edit', $k->id) }}" class="inline-flex items-center gap-2 rounded-full border border-[#0E329B]/20 px-4 py-2 text-xs font-semibold text-[#0E329B] hover:bg-[#0E329B]/5 transition">
                                            <i class="fa-solid fa-pen-to-square text-[11px]"></i> Edit
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-slate-500">
                                        Belum ada kelas pada jurusan ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white rounded-3xl border border-white/60 shadow-xl">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-6 py-4">
                    <div>
                        <p class="text-xs uppercase tracking-[0.4em] text-[#0E329B]/60 font-semibold">Siswa</p>
                        <h3 class="text-xl font-bold text-[#0E329B]">Daftar Siswa</h3>
                    </div>
                </div>

                <div class="relative overflow-x-auto">
                    <table class="w-full text-sm text-slate-600">
                        <thead class="bg-[#0E329B]/5 text-[#0E329B] text-xs uppercase tracking-widest">
                            <tr>
                                <th scope="col" class="px-6 py-4 text-left">No</th>
                                <th scope="col" class="px-6 py-4 text-left">NISN</th>
                                <th scope="col" class="px-6 py-4 text-left">Nama</th>
                                <th scope="col" class="px-6 py-4 text-left">Gender</th>
                                <th scope="col" class="px-6 py-4 text-left">Tahun Ajar</th>
                                <th scope="col" class="px-6 py-4 text-left">Kelas Aktif</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($siswas as $s)
                                @php
                                    $gender = $s->jenis_kelamin;
                                    $genderLabel = $gender === 'L' ? 'Laki-laki' : ($gender === 'P' ? 'Perempuan' : '-');
                                    $genderColor = $gender === 'L' ? 'bg-[#0E329B]' : ($gender === 'P' ? 'bg-[#f48c06]' : 'bg-slate-400');
                                @endphp
                                <tr class="border-b border-slate-100 last:border-0 hover:bg-[#f9fafc] transition">
                                    <td class="px-6 py-4 font-semibold text-slate-800">{{ $loop->iteration }}</td>
                                    <td class="px-6 py-4 font-mono text-[#0E329B]">{{ $s->nisn }}</td>
                                    <td class="px-6 py-4 text-slate-700">{{ $s->nama }}</td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center gap-2 rounded-full bg-[#0E329B]/5 px-3 py-1 text-xs font-semibold text-[#0E329B]">
                                            <span class="inline-block h-2 w-2 rounded-full {{ $genderColor }}"></span>
                                            {{ $genderLabel }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-slate-700">
                                        {{ optional($s->tahunAjar)->nama_tahun ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 text-slate-700">
                                        {{ optional(optional($s->activeKelasDetail)->kelas)->nama_kelas ?? '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-slate-500">
                                        Belum ada siswa pada jurusan ini.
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
