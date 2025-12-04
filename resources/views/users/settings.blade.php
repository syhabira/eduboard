<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Pengaturan Akun Admin
        </h2>
    </x-slot>

    <div class="space-y-8">
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#0E329B] to-[#1937B8] text-white p-8 shadow-2xl">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                <div>
                    <p class="uppercase tracking-[0.4em] text-white/60 text-xs font-semibold">Kelola Hak Akses</p>
                    <h1 class="mt-4 text-3xl font-bold">Akun Administrator</h1>
                    <p class="mt-2 text-white/80 text-sm max-w-2xl">
                        Tambah, ubah, atau hapus akun admin yang punya akses penuh ke sistem.
                    </p>
                </div>
                <div class="rounded-2xl bg-white/10 px-5 py-4 text-sm font-semibold">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-white/20"><i class="fa-solid fa-shield-halved"></i></span>
                        <div class="text-left">
                            <p class="text-xs uppercase tracking-[0.3em] text-white/70">Total Admin</p>
                            <p class="text-lg">{{ $totalAdmins }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="absolute -right-10 -bottom-10 w-48 h-48 rounded-full bg-white/10 blur-3xl"></div>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="lg:col-span-1 bg-white rounded-3xl border border-white/60 shadow-xl">
                <div class="border-b border-slate-200 px-6 py-4">
                    <h3 class="text-xl font-bold text-[#0E329B]">Buat Akun Baru</h3>
                </div>
                <div class="p-6">
                    <form method="POST" action="{{ route('users.store') }}" class="space-y-4">
                        @csrf
                        <div>
                            <label for="name" class="text-sm font-semibold text-[#1937B8]">Nama</label>
                            <input
                                id="name"
                                name="name"
                                type="text"
                                required
                                value="{{ old('name') }}"
                                class="mt-2 w-full rounded-2xl border border-[#1937B8]/20 px-4 py-3 text-sm text-slate-700 placeholder-slate-400 focus:border-[#1937B8] focus:ring-2 focus:ring-[#1937B8]/40"
                            >
                            @error('name')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="text-sm font-semibold text-[#1937B8]">Email</label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                required
                                value="{{ old('email') }}"
                                class="mt-2 w-full rounded-2xl border border-[#1937B8]/20 px-4 py-3 text-sm text-slate-700 placeholder-slate-400 focus:border-[#1937B8] focus:ring-2 focus:ring-[#1937B8]/40"
                            >
                            @error('email')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="text-sm font-semibold text-[#1937B8]">Password</label>
                            <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                class="mt-2 w-full rounded-2xl border border-[#1937B8]/20 px-4 py-3 text-sm text-slate-700 placeholder-slate-400 focus:border-[#1937B8] focus:ring-2 focus:ring-[#1937B8]/40"
                            >
                            @error('password')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="text-sm font-semibold text-[#1937B8]">Konfirmasi Password</label>
                            <input
                                id="password_confirmation"
                                name="password_confirmation"
                                type="password"
                                required
                                class="mt-2 w-full rounded-2xl border border-[#1937B8]/20 px-4 py-3 text-sm text-slate-700 placeholder-slate-400 focus:border-[#1937B8] focus:ring-2 focus:ring-[#1937B8]/40"
                            >
                        </div>

                        <input type="hidden" name="role" value="admin">

                        <button type="submit" class="inline-flex w-full justify-center rounded-full bg-[#1937B8] text-white font-semibold py-3 shadow-lg shadow-[#1937B8]/40 hover:-translate-y-0.5 transition">
                            Tambah Admin
                        </button>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-2 bg-white rounded-3xl border border-white/60 shadow-xl">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-6 py-4">
                    <div>
                        <h3 class="text-xl font-bold text-[#0E329B]">User Terdaftar</h3>
                    </div>
                    <a href="{{ route('users.create') }}" class="inline-flex items-center gap-2 rounded-full border border-[#0E329B]/20 px-4 py-2 text-xs font-semibold text-[#0E329B] hover:bg-[#0E329B]/5 transition">
                        <i class="fa-solid fa-arrow-up-right-from-square text-[11px]"></i> Buka Halaman Lengkap
                    </a>
                </div>

                <div class="relative overflow-x-auto">
                    <table class="w-full text-sm text-slate-600">
                        <thead class="bg-[#0E329B]/5 text-[#0E329B] text-xs uppercase tracking-widest">
                            <tr>
                                <th class="px-6 py-4 text-left">No</th>
                                <th class="px-6 py-4 text-left">Nama</th>
                                <th class="px-6 py-4 text-left">Email</th>
                                <th class="px-6 py-4 text-left">Dibuat</th>
                                <th class="px-6 py-4 text-left">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $user)
                                <tr class="border-b border-slate-100 last:border-0 hover:bg-[#f9fafc] transition">
                                    <td class="px-6 py-4 font-semibold text-slate-800">{{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}</td>
                                    <td class="px-6 py-4 text-slate-700">{{ $user->name }}</td>
                                    <td class="px-6 py-4 text-slate-700">{{ $user->email }}</td>
                                    <td class="px-6 py-4 text-slate-500">{{ optional($user->created_at)->translatedFormat('d M Y') ?? '-' }}</td>
                                    <td class="px-6 py-4 flex flex-wrap gap-2">
                                        <a href="{{ route('users.edit', $user->id) }}" class="inline-flex items-center gap-2 rounded-full border border-[#0E329B]/20 px-4 py-2 text-xs font-semibold text-[#0E329B] hover:bg-[#0E329B]/5 transition">
                                            <i class="fa-solid fa-pen-to-square text-[11px]"></i> Edit
                                        </a>
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="inline-flex items-center gap-2 rounded-full border border-[#0E329B]/20 px-4 py-2 text-xs font-semibold text-[#0E329B] hover:bg-[#0E329B]/5 transition">
                                                <i class="fa-solid fa-trash text-[11px]"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-slate-500">Belum ada admin terdaftar.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-6 py-4">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
