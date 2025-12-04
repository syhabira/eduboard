@php
    $appName = ('EduBoard');
    $user = Auth::user();
    $initial = mb_strtoupper(mb_substr($user->name ?? 'A', 0, 1));
    if ($user && $user->role === 'admin') {
        $links = [
            [
                'label' => 'Dashboard',
                'icon' => 'fa-solid fa-table-columns',
                'route' => 'dashboard',
                'active' => request()->routeIs('dashboard'),
            ],
            [
                'label' => 'Jurusan',
                'icon' => 'fa-solid fa-diagram-project',
                'route' => 'jurusan.index',
                'active' => request()->routeIs('jurusan.*'),
            ],
            [
                'label' => 'Tahun Ajar',
                'icon' => 'fa-solid fa-calendar-days',
                'route' => 'tahunajar.index',
                'active' => request()->routeIs('tahunajar.*'),
            ],
            [
                'label' => 'Data Siswa',
                'icon' => 'fa-solid fa-user-graduate',
                'route' => 'siswa.index',
                'active' => request()->routeIs('siswa.*'),
            ],
            [
                'label' => 'Data Kelas ',
                'icon' => 'fa-solid fa-chalkboard-user',
                'route' => 'kelas.index',
                'active' => request()->routeIs('kelas.*'),
            ],
            // [
            //     'label' => 'Detail Kelas',
            //     'icon' => 'fa-solid fa-clipboard-list',
            //     'route' => 'detailkelas.index',
            //     'active' => request()->routeIs('detailkelas.*'),
            // ],
            // [
            //     'label' => 'Pengaturan',
            //     'icon' => 'fa-solid fa-gear',
            //     'route' => 'profile.edit',
            //     'active' => request()->routeIs('profile.edit'),
            // ],
            [
                'label' => 'Admin',
                'icon' => 'fa-solid fa-user-shield',
                'route' => 'users.settings',
                'active' => request()->routeIs('users.*') || request()->routeIs('users.settings'),
            ],
        ];
    } else {
        $links = [];
    }
@endphp

<aside
    x-cloak
    class="fixed inset-y-0 left-0 z-40 w-[var(--sidebar-width)] max-w-xs transform bg-[#0E329B] text-white transition-transform duration-300 lg:sticky lg:top-0 lg:bottom-auto lg:h-screen lg:self-start lg:translate-x-0 lg:overflow-hidden"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
>
    <div class="flex h-full flex-col gap-8 px-7 py-8">
        <div class="shrink-0 flex items-center gap-3">
            <div class="flex flex-1 items-center gap-4 rounded-[24px] border border-white/10 bg-white/10 px-4 py-3 backdrop-blur">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/20">
                    <img src="{{ asset('img/logo.png') }}" alt="Logo" class="w-9 object-contain">
                </div>
                <div>
                    <p class="text-[10px] uppercase tracking-[0.45em] text-white/70">Dashboard</p>
                    <p class="text-base font-semibold leading-tight">{{ $appName }}</p>
                </div>
            </div>
            <button type="button" class="lg:hidden rounded-2xl border border-white/30 p-2 text-white" @click="sidebarOpen = false">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="flex flex-1 min-h-0 flex-col gap-6 overflow-hidden">

            <div class="flex-1 overflow-hidden rounded-[26px] border border-white/10 bg-white/5 p-3 shadow-[0_14px_38px_rgba(4,10,34,0.25)]">
                <nav class="sidebar-nav max-h-full space-y-2 overflow-y-auto pr-2">
                    @foreach ($links as $link)
                        @php
                            $isActive = $link['active'];
                        @endphp
                        <a href="{{ route($link['route']) }}"
                            class="group relative flex items-center gap-4 overflow-hidden rounded-[18px] border px-4 py-3 transition
                            {{ $isActive ? 'border-white/40 bg-white/10 text-white shadow-[0_18px_40px_rgba(4,10,34,0.35)]' : 'border-white/10 bg-white/5 text-white/75 hover:bg-white/10 hover:text-white' }}">
                            <span class="absolute inset-y-2 left-2 w-1 rounded-full bg-[#f48c06] transition
                                {{ $isActive ? 'opacity-100' : 'opacity-0 group-hover:opacity-60' }}"></span>
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/12 text-lg text-white">
                                <i class="{{ $link['icon'] }}"></i>
                            </span>
                            <div class="flex flex-1 items-center justify-between">
                                <span class="text-[15px] font-semibold leading-tight">{{ $link['label'] }}</span>
                            </div>
                        </a>
                    @endforeach
                </nav>
            </div>
        </div>

        <div class="mt-auto shrink-0 rounded-[30px] border border-white/15 bg-white/10 p-5 backdrop-blur">
            <div class="flex items-center gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/20 text-lg font-semibold text-white">
                    {{ $initial }}
                </div>
                <div>
                    <p class="text-sm font-semibold">{{ $user->name ?? 'Admin' }}</p>
                    <p class="text-xs text-white/80">{{ $user->email ?? 'admin@example.com' }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="mt-5">
                @csrf
                <button type="submit"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-2xl bg-[#f48c06] px-4 py-2 text-sm font-semibold text-white shadow transition hover:bg-[#dc7b04]">
                    <i class="fa-solid fa-arrow-right-from-bracket text-xs"></i> Keluar
                </button>
            </form>
        </div>
    </div>
</aside>
