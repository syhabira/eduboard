<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <script src="https://kit.fontawesome.com/02b1edd5b5.js" crossorigin="anonymous"></script>
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-XpD1IQfbtX8ePfrxGX2YeliYg+6TSGT+b/xGaxzwoMPmxjSPdZRhqUWLWyd4InENcy+XUG6uHgnbZQ0QjzJ0WA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

        <style>
            :root{
                --sidebar-width: 300px;
                --brand:#0E329B;
                --brand-dark:#1937B8;
                --accent:#f48c06;
                --surface:#f4f6ff;
            }
            *,*::before,*::after{box-sizing:border-box;}
            body{
                margin:0;
                font-family:'Plus Jakarta Sans',system-ui,-apple-system,'Segoe UI',sans-serif;
                background:linear-gradient(145deg,var(--brand),#0A276B);
                color:#0f1b45;
            }
            [x-cloak]{display:none!important;}
            .app-root{
                min-height:100vh;
                display:flex;
                position:relative;
                background:#0E329B;
            }
            .app-shell{
                flex:1;
                display:flex;
                flex-direction:column;
                min-height:100vh;
                position:relative;
            }
            .mobile-header{
                position:sticky;
                top:0;
                z-index:30;
                background:rgba(10,39,107,0.95);
                color:white;
                backdrop-filter:blur(18px);
                border-bottom:1px solid rgba(255,255,255,0.08);
            }
            .mobile-header .bar{
                display:flex;
                align-items:center;
                gap:1rem;
                padding:1rem 1.25rem;
            }
            .mobile-header .brand-icon{
                width:2.6rem;
                height:2.6rem;
                border-radius:1rem;
                background:rgba(255,255,255,0.15);
                display:flex;
                align-items:center;
                justify-content:center;
            }
            .workspace{
                flex:1;
                display:flex;
                justify-content:center;
                padding:2.5rem 1.4rem 3rem;
            }
            @media(min-width:1024px){
                .mobile-header{display:none;}
                .workspace{padding:3.5rem 3rem 4rem;}
            }
            .workspace-card{
                width:min(1180px,100%);
                background:var(--surface);
                border-radius:54px;
                padding:3rem clamp(1.75rem,3vw,3rem) 3.5rem;
                border:1px solid rgba(255,255,255,0.08);
                display:flex;
                flex-direction:column;
                gap:2.5rem;
            }
            .workspace-head{
                display:flex;
                flex-direction:column;
                gap:0.85rem;
            }
            .workspace-head .tag{
                text-transform:uppercase;
                letter-spacing:0.45em;
                font-size:0.7rem;
                color:rgba(15,27,69,0.55);
            }
            .workspace-head h1{
                margin:0;
                font-size:2.35rem;
                color:var(--brand);
                line-height:1.2;
            }
            .workspace-head p{
                margin:0;
                max-width:640px;
                color:#5e6075;
            }
            .workspace-meta{
                display:flex;
                flex-wrap:wrap;
                gap:0.75rem;
                margin-top:0.75rem;
            }
            .workspace-meta span{
                display:inline-flex;
                align-items:center;
                gap:0.45rem;
                padding:0.55rem 1.25rem;
                border-radius:999px;
                background:white;
                color:var(--brand);
                font-weight:600;
                font-size:0.85rem;
                box-shadow:0 10px 30px rgba(14,50,155,0.07);
            }
            .workspace-user{
                display:flex;
                align-items:center;
                justify-content:space-between;
                gap:1rem;
                flex-wrap:wrap;
                padding:1.5rem 1.75rem;
                border-radius:28px;
                background:white;
                box-shadow:0 15px 40px rgba(14,50,155,0.08);
            }
            .workspace-user .info{
                display:flex;
                align-items:center;
                gap:1rem;
            }
            .workspace-user .initial{
                width:50px;
                height:50px;
                border-radius:18px;
                background:var(--brand);
                color:white;
                display:flex;
                align-items:center;
                justify-content:center;
                font-size:1.2rem;
                font-weight:700;
            }
            .workspace-user .status{
                display:inline-flex;
                align-items:center;
                gap:0.4rem;
                padding:0.45rem 1.25rem;
                border-radius:999px;
                background:rgba(244,140,6,0.12);
                color:var(--accent);
                font-size:0.85rem;
                font-weight:600;
            }
            .sidebar-nav{
                max-height:100%;
                padding-right:0.15rem;
                scrollbar-width:thin;
                scrollbar-color:rgba(255,255,255,0.35) transparent;
            }
            .sidebar-nav::-webkit-scrollbar{
                width:6px;
            }
            .sidebar-nav::-webkit-scrollbar-thumb{
                background:rgba(255,255,255,0.35);
                border-radius:999px;
            }
            .sidebar-nav::-webkit-scrollbar-track{
                background:transparent;
            }
        </style>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    @php
        $user = Auth::user();
        $appName = 'EduBoard';
        $initial = mb_strtoupper(mb_substr($user->name ?? 'A', 0, 1));
    @endphp
    <body class="font-['Plus Jakarta Sans'] antialiased selection:bg-[#f48c06]/20 selection:text-[#0E329B]">
        <div x-data="{ sidebarOpen: false }" class="app-root">
            <div x-cloak x-show="sidebarOpen" class="fixed inset-0 z-30 bg-slate-900/50 backdrop-blur-sm lg:hidden" @click="sidebarOpen = false"></div>

            @include('layouts.navigation')

            <div class="app-shell">
                <header class="mobile-header lg:hidden">
                    <div class="bar">
                        <button type="button" class="inline-flex h-11 w-11 items-center justify-center rounded-2xl border border-white/30 bg-transparent text-white shadow-sm" @click="sidebarOpen = true">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M4 8h16M4 16h10" />
                            </svg>
                        </button>
                        <div class="flex items-center gap-3">
                            <div class="brand-icon">
                                <i class="fa-solid fa-school text-white"></i>
                            </div>
                            <div>
                                <p class="text-[11px] uppercase tracking-[0.4em] text-white/70">Dashboard</p>
                                <p class="text-base font-semibold">{{ $appName }}</p>
                            </div>
                        </div>
                        <div class="ml-auto flex items-center gap-4 rounded-3xl border border-white/30 bg-white/10 px-4 py-2 text-sm">
                            <div class="hidden text-right sm:block">
                                <p class="font-semibold">Halo, {{ $user->name ?? 'Admin' }}</p>
                                <p class="text-white/70 text-xs">{{ $user->email ?? 'admin@example.com' }}</p>
                            </div>
                            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/20 text-base font-semibold text-white">
                                {{ $initial }}
                            </div>
                        </div>
                    </div>
                </header>

                <main class="workspace">
                    <div class="workspace-card">


                        <div class="workspace-slot space-y-4">
                            @if (session('success'))
                                <div class="rounded-2xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                                    {{ session('success') }}
                                </div>
                            @endif
                            @if (session('error'))
                                <div class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                                    {{ session('error') }}
                                </div>
                            @endif
                            {{ $slot }}
                        </div>
                    </div>
                </main>
            </div>
        </div>
    </body>
</html>
