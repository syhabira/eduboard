<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Kelas
        </h2>
    </x-slot>

    @php
        $detailCount = $kelasDetails->count();
        $aktifCount = $kelasDetails->where('status', 'aktif')->count();
        $kelasUnique = $kelasDetails->pluck('kelas_id')->unique()->count();
        $latestDetail = $kelasDetails->sortByDesc('updated_at')->first();
    @endphp

    <div class="">
        <div class="space-y-8">
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#0E329B] to-[#1937B8] text-white p-8 shadow-2xl">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                    <div>
                        <p class="uppercase tracking-[0.4em] text-white/60 text-xs font-semibold">Riwayat Kelas</p>
                        <h1 class="mt-4 text-3xl font-bold">Pengelolaan Detail Kelas</h1>
                        <p class="mt-2 text-white/80 text-sm max-w-2xl">
                            Kelola penempatan siswa di tiap kelas beserta statusnya. Pantau tahun ajar dan status keaktifan dalam satu tampilan.
                        </p>
                    </div>
                    <a href="{{ route('detailkelas.create') }}" class="inline-flex items-center gap-2 rounded-2xl bg-[#f48c06] px-5 py-3 text-sm font-semibold shadow-lg shadow-[#000]/20 hover:bg-[#dc7b04] transition">
                        <i class="fa-solid fa-plus"></i> Tambah Detail Kelas
                    </a>
                </div>
                <div class="absolute -right-10 -bottom-10 w-48 h-48 rounded-full bg-white/10 blur-3xl"></div>
            </div>

            <div class="grid gap-6 md:grid-cols-3">
                <div class="rounded-2xl border border-white/50 bg-white shadow-lg p-5 flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#0E329B]/10 text-[#0E329B]">
                        <i class="fa-solid fa-clipboard-list"></i>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-widest text-[#0E329B]/70 font-semibold">Total Entri</p>
                        <p class="text-3xl font-bold text-[#0E329B]">{{ $detailCount }}</p>
                        <p class="text-xs text-slate-500">Detail kelas tersimpan</p>
                    </div>
                </div>

                <div class="rounded-2xl border border-white/50 bg-white shadow-lg p-5 flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#f48c06]/10 text-[#f48c06]">
                        <i class="fa-solid fa-signal"></i>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-widest text-[#f48c06]/70 font-semibold">Status Aktif</p>
                        <p class="text-3xl font-bold text-[#f48c06]">{{ $aktifCount }}</p>
                        <p class="text-xs text-slate-500">Sedang aktif</p>
                    </div>
                </div>

                <div class="rounded-2xl border border-white/50 bg-white shadow-lg p-5 flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#1937B8]/10 text-[#1937B8]">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-widest text-[#1937B8]/70 font-semibold">Kelas Dicatat</p>
                        <p class="text-3xl font-bold text-[#1937B8]">{{ $kelasUnique }}</p>
                        <p class="text-xs text-slate-500">Total kelas berbeda</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-3xl border border-white/60 shadow-xl">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-6 py-4">
                    <div>
                        <p class="text-xs uppercase tracking-[0.4em] text-[#0E329B]/60 font-semibold">Daftar Arsip</p>
                        <h3 class="text-xl font-bold text-[#0E329B]">Data Detail Kelas</h3>
                    </div>
                    <div class="flex items-center gap-4 text-sm text-slate-500">
                        <span class="inline-flex items-center gap-2 rounded-full bg-[#0E329B]/5 px-3 py-1 text-[#0E329B] font-semibold">
                            <span class="inline-block h-2 w-2 rounded-full bg-[#0E329B]"></span>
                            {{ optional($latestDetail?->updated_at)->diffForHumans() ?? 'Belum ada aktivitas' }}
                        </span>
                    </div>
                </div>

                <div class="relative overflow-x-auto">
                    <table class="w-full text-sm text-slate-600">
                        <thead class="bg-[#0E329B]/5 text-[#0E329B] text-xs uppercase tracking-widest">
                            <tr>
                                <th scope="col" class="px-6 py-4 text-left">No</th>
                                <th scope="col" class="px-6 py-4 text-left">Siswa</th>
                                <th scope="col" class="px-6 py-4 text-left">Kelas</th>
                                <th scope="col" class="px-6 py-4 text-left">Tahun Ajar</th>
                                <th scope="col" class="px-6 py-4 text-left">Status</th>
                                <th scope="col" class="px-6 py-4 text-left">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($kelasDetails as $detail)
                                <tr class="border-b border-slate-100 last:border-0 hover:bg-[#f9fafc] transition">
                                    <td class="px-6 py-4 font-semibold text-slate-800">{{ $loop->iteration }}</td>
                                    <td class="px-6 py-4 text-slate-700">
                                        {{ optional($detail->siswa)->nama ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 text-slate-700">
                                        {{ optional($detail->kelas)->nama_kelas ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 text-slate-700">
                                        {{ optional($detail->tahunAjar)->nama_tahun ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold {{ $detail->status === 'aktif' ? 'bg-[#0E329B]/5 text-[#0E329B]' : 'bg-[#f48c06]/10 text-[#f48c06]' }}">
                                            <span class="inline-block h-2 w-2 rounded-full {{ $detail->status === 'aktif' ? 'bg-[#0E329B]' : 'bg-[#f48c06]' }}"></span>
                                            {{ ucfirst($detail->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 flex flex-wrap gap-2">
                                        <a href="{{ route('detailkelas.edit', $detail->id) }}" class="inline-flex items-center gap-2 rounded-full border border-[#0E329B]/20 px-4 py-2 text-xs font-semibold text-[#0E329B] hover:bg-[#0E329B]/5 transition">
                                            <i class="fa-solid fa-pen-to-square text-[11px]"></i> Edit
                                        </a>

                                        <form action="{{ route('detailkelas.destroy', $detail->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data?');">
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
                                    <td colspan="6" class="px-6 py-8 text-center text-slate-500">
                                        Belum ada detail kelas yang diarsipkan.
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
