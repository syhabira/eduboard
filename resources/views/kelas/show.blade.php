<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Kelas
        </h2>
    </x-slot>

    @php
        $memberCount = $members->count();
    @endphp

    <div class="">
        <div class="space-y-8">
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#0E329B] to-[#1937B8] text-white p-8 shadow-2xl">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                    <div>
                        <p class="uppercase tracking-[0.4em] text-white/60 text-xs font-semibold">Profil Kelas</p>
                        <h1 class="mt-3 text-3xl font-bold">{{ $kelas->nama_kelas }}</h1>
                        <div class="mt-3 flex flex-wrap items-center gap-2 text-sm font-semibold text-white/80">
                            <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1">
                                <span class="inline-block h-2 w-2 rounded-full bg-white"></span>
                                Tingkat {{ $kelas->level_kelas }}
                            </span>
                            <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1">
                                <i class="fa-solid fa-diagram-project text-xs"></i>
                                {{ optional($kelas->jurusan)->nama_jurusan ?? 'Tanpa jurusan' }}
                            </span>
                            <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1">
                                <i class="fa-solid fa-calendar-days text-xs"></i>
                                {{ optional($kelas->tahunAjar)->nama_tahun ?? '-' }}
                            </span>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('kelas.edit', $kelas->id) }}" class="inline-flex items-center gap-2 rounded-2xl bg-white/15 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-[#000]/20 hover:bg-white/25 transition">
                            <i class="fa-solid fa-pen-to-square text-xs"></i> Edit Kelas
                        </a>
                        <a href="{{ route('kelas.index') }}" class="inline-flex items-center gap-2 rounded-2xl bg-white/10 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-[#000]/20 hover:bg-white/20 transition">
                            <i class="fa-solid fa-arrow-left text-xs"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="absolute -right-10 -bottom-10 w-48 h-48 rounded-full bg-white/10 blur-3xl"></div>
            </div>


            <div class="bg-white rounded-3xl border border-white/60 shadow-xl">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-6 py-4">
                        <h3 class="text-xl font-bold text-[#0E329B]">Siswa Di Kelas Ini</h3>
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
                                <th scope="col" class="px-6 py-4 text-left">Status</th>
                                <th scope="col" class="px-6 py-4 text-left">Bergabung</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($members as $detail)
                                <tr class="border-b border-slate-100 last:border-0 hover:bg-[#f9fafc] transition">
                                    <td class="px-6 py-4 font-semibold text-slate-800">{{ $loop->iteration }}</td>
                                    <td class="px-6 py-4 font-mono text-[#0E329B]">{{ optional($detail->siswa)->nisn ?? '-' }}</td>
                                    <td class="px-6 py-4 text-slate-700">{{ optional($detail->siswa)->nama ?? '-' }}</td>
                                    <td class="px-6 py-4">
                                        @php
                                            $gender = optional($detail->siswa)->jenis_kelamin;
                                            $genderLabel = $gender === 'L' ? 'Laki-laki' : ($gender === 'P' ? 'Perempuan' : '-');
                                            $genderColor = $gender === 'L' ? 'bg-[#0E329B]' : ($gender === 'P' ? 'bg-[#f48c06]' : 'bg-slate-400');
                                        @endphp
                                        <span class="inline-flex items-center gap-2 rounded-full bg-[#0E329B]/5 px-3 py-1 text-xs font-semibold text-[#0E329B]">
                                            <span class="inline-block h-2 w-2 rounded-full {{ $genderColor }}"></span>
                                            {{ $genderLabel }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-slate-700">
                                        {{ optional($detail->tahunAjar)->nama_tahun ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center gap-2 rounded-full {{ $detail->status === 'aktif' ? 'bg-[#0E329B]/10 text-[#0E329B]' : 'bg-slate-100 text-slate-500' }} px-3 py-1 text-xs font-semibold">
                                            <span class="inline-block h-2 w-2 rounded-full {{ $detail->status === 'aktif' ? 'bg-[#0E329B]' : 'bg-slate-400' }}"></span>
                                            {{ ucfirst($detail->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-slate-500">
                                        {{ optional($detail->created_at)->translatedFormat('d M Y') ?? '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-8 text-center text-slate-500">
                                        Belum ada anggota pada kelas ini.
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
