<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Siswa
        </h2>
    </x-slot>

    <div class="">
        <div class="space-y-8">
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#0E329B] to-[#1937B8] text-white p-8 shadow-2xl">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                    <div>
                        <p class="uppercase tracking-[0.4em] text-white/60 text-xs font-semibold">Profil Siswa</p>
                        <h1 class="mt-4 text-3xl font-bold">{{ $siswa->nama }}</h1>
                        <p class="mt-2 text-white/80 text-sm max-w-2xl">
                            NISN {{ $siswa->nisn }} • {{ $siswa->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                        </p>
                    </div>
                    <div class="flex items-center gap-4">
                        @if ($siswa->foto_path)
                            <div class="h-24 w-24 rounded-3xl overflow-hidden bg-white/10 border border-white/20">
                                <img src="{{ asset('storage/'.$siswa->foto_path) }}" alt="Foto Siswa" class="h-full w-full object-cover">
                            </div>
                        @endif
                        <div class="rounded-2xl bg-white/10 px-5 py-4 text-sm font-semibold">
                            <div class="flex items-center gap-3">
                                <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-white/20"><i class="fa-solid fa-building-columns"></i></span>
                                <div class="text-left">
                                    <p class="text-xs uppercase tracking-[0.3em] text-white/70">Jurusan</p>
                                    <p>{{ optional($siswa->jurusan)->nama_jurusan ?? '-' }}</p>
                                </div>
                            </div>
                            <div class="mt-3 flex items-center gap-3">
                                <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-white/20"><i class="fa-solid fa-calendar-days"></i></span>
                                <div class="text-left">
                                    <p class="text-xs uppercase tracking-[0.3em] text-white/70">Tahun Ajar</p>
                                    <p>{{ optional($siswa->tahunAjar)->nama_tahun ?? '-' }}</p>
                                </div>
                            </div>
                            <div class="mt-3 flex items-center gap-3">
                                <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-white/20"><i class="fa-solid fa-house-chimney"></i></span>
                                <div class="text-left">
                                    <p class="text-xs uppercase tracking-[0.3em] text-white/70">Kelas Aktif</p>
                                    <p>{{ optional(optional($siswa->activeKelasDetail)->kelas)->nama_kelas ?? '-' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="absolute -right-10 -bottom-10 w-48 h-48 rounded-full bg-white/10 blur-3xl"></div>
            </div>

            <div class="grid gap-6 lg:grid-cols-3">
                <div class="lg:col-span-2 bg-white rounded-3xl border border-white/60 shadow-xl">
                    <div class="flex items-center justify-between gap-3 border-b border-slate-200 px-6 py-4">
                        <div>
                            <p class="text-xs uppercase tracking-[0.4em] text-[#0E329B]/60 font-semibold">Riwayat Kelas</p>
                            <h3 class="text-xl font-bold text-[#0E329B]">Histori Penempatan</h3>
                        </div>
                    </div>
                    <div class="relative overflow-x-auto">
                        <table class="w-full text-sm text-slate-600">
                            <thead class="bg-[#0E329B]/5 text-[#0E329B] text-xs uppercase tracking-widest">
                                <tr>
                                    <th class="px-6 py-4 text-left">No</th>
                                    <th class="px-6 py-4 text-left">Kelas</th>
                                    <th class="px-6 py-4 text-left">Tahun Ajar</th>
                                    <th class="px-6 py-4 text-left">Status</th>
                                    <th class="px-6 py-4 text-left">Dibuat</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($siswa->kelasDetails->sortByDesc('created_at') as $detail)
                                    <tr class="border-b border-slate-100 last:border-0 hover:bg-[#f9fafc] transition">
                                        <td class="px-6 py-4 font-semibold text-slate-800">{{ $loop->iteration }}</td>
                                        <td class="px-6 py-4 text-slate-700">{{ optional($detail->kelas)->nama_kelas ?? '-' }}</td>
                                        <td class="px-6 py-4 text-slate-700">{{ optional($detail->tahunAjar)->nama_tahun ?? '-' }}</td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold {{ $detail->status === 'aktif' ? 'bg-[#0E329B]/5 text-[#0E329B]' : 'bg-[#f48c06]/10 text-[#f48c06]' }}">
                                                <span class="inline-block h-2 w-2 rounded-full {{ $detail->status === 'aktif' ? 'bg-[#0E329B]' : 'bg-[#f48c06]' }}"></span>
                                                {{ ucfirst($detail->status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-slate-500">{{ optional($detail->created_at)->translatedFormat('d M Y') ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-8 text-center text-slate-500">Belum ada riwayat kelas.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-white rounded-3xl border border-white/60 shadow-xl">
                    <div class="border-b border-slate-200 px-6 py-4">
                        <p class="text-xs uppercase tracking-[0.4em] text-[#0E329B]/60 font-semibold">Pindah / Promosi</p>
                        <h3 class="text-xl font-bold text-[#0E329B]">Pindahkan Kelas</h3>
                    </div>
                    <div class="p-6">
                        <form method="POST" action="{{ route('siswa.moveClass', $siswa->id) }}" class="space-y-4">
                            @csrf
                            <div>
                                <label for="kelas_id" class="text-sm font-semibold text-[#1937B8]">Kelas Baru</label>
                                <select
                                    id="kelas_id"
                                    name="kelas_id"
                                    required
                                    class="mt-2 w-full rounded-2xl border border-[#1937B8]/20 px-4 py-3 text-sm text-slate-700 focus:border-[#1937B8] focus:ring-2 focus:ring-[#1937B8]/40 bg-white"
                                >
                                    <option value="" disabled selected>Pilih kelas</option>
                                    @foreach ($kelas as $k)
                                        <option value="{{ $k->id }}">{{ $k->nama_kelas }} ({{ optional($k->tahunAjar)->nama_tahun ?? '-' }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="tahun_ajar_id" class="text-sm font-semibold text-[#1937B8]">Tahun Ajar</label>
                                <select
                                    id="tahun_ajar_id"
                                    name="tahun_ajar_id"
                                    required
                                    class="mt-2 w-full rounded-2xl border border-[#1937B8]/20 px-4 py-3 text-sm text-slate-700 focus:border-[#1937B8] focus:ring-2 focus:ring-[#1937B8]/40 bg-white"
                                >
                                    <option value="" disabled selected>Pilih tahun ajar</option>
                                    @foreach ($tahunajar as $t)
                                        <option value="{{ $t->id }}">{{ $t->nama_tahun }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <p class="text-xs text-slate-500">Saat dipindah, riwayat aktif sebelumnya akan otomatis dinonaktifkan.</p>
                            <button type="submit" class="inline-flex w-full justify-center rounded-full bg-[#1937B8] text-white font-semibold py-3 shadow-lg shadow-[#1937B8]/40 hover:-translate-y-0.5 transition">
                                Simpan Perpindahan
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-3xl border border-white/60 shadow-xl">
                <div class="border-b border-slate-200 px-6 py-4">
                    <p class="text-xs uppercase tracking-[0.4em] text-[#0E329B]/60 font-semibold">Biodata</p>
                    <h3 class="text-xl font-bold text-[#0E329B]">Informasi Siswa</h3>
                </div>
                <div class="p-6 grid gap-4 sm:grid-cols-2">
                    <div>
                        <p class="text-xs uppercase tracking-[0.3em] text-[#0E329B]/60 font-semibold">Nama</p>
                        <p class="text-sm text-slate-800">{{ $siswa->nama }}</p>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-[0.3em] text-[#0E329B]/60 font-semibold">NISN</p>
                        <p class="text-sm text-slate-800 font-mono">{{ $siswa->nisn }}</p>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-[0.3em] text-[#0E329B]/60 font-semibold">Jenis Kelamin</p>
                        <p class="text-sm text-slate-800">{{ $siswa->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-[0.3em] text-[#0E329B]/60 font-semibold">Tanggal Lahir</p>
                        <p class="text-sm text-slate-800">{{ $siswa->tanggal_lahir ? \Carbon\Carbon::parse($siswa->tanggal_lahir)->translatedFormat('d M Y') : '-' }}</p>
                    </div>
                    <div class="sm:col-span-2">
                        <p class="text-xs uppercase tracking-[0.3em] text-[#0E329B]/60 font-semibold">Alamat</p>
                        <p class="text-sm text-slate-800">{{ $siswa->alamat ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
