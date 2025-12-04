<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700" rel="stylesheet" />
        @vite('resources/css/app.css')
    </head>
    <body class="bg-gradient-to-b from-[#dde5ff] via-[#f1f1f1] to-white text-slate-900 selection:bg-[#1937B8]/20 selection:text-[#1937B8]">
        <div class="min-h-screen flex flex-col">
            <section class="relative flex-1 flex items-center justify-center px-4 py-12 overflow-hidden">
                <div class="absolute inset-0 pointer-events-none">
                    <div class="absolute -top-16 right-8 w-72 h-72 bg-[#1937B8]/20 blur-[140px] rounded-full"></div>
                    <div class="absolute bottom-0 left-0 w-64 h-64 bg-[#FEAA00]/30 blur-[140px] rounded-full"></div>
                    <div class="absolute top-10 left-32 w-40 h-40 bg-[#1937B8]/15 blur-[90px] rounded-full"></div>
                </div>

                <div class="relative w-full max-w-[85rem]">
                    <div class="grid gap-[8rem] lg:grid-cols-2 items-center px-6 sm:px-10 lg:px-16 py-12 ">
                        <div class="space-y-8">
                            
                            <div class="bg-white rounded-[30px] px-8 py-10 shadow-[0_25px_70px_rgba(25,55,184,0.15)] border border-[#1937B8]/5 text-center">
                                <p class="text-xs uppercase tracking-[0.5em] text-[#FEAA00] font-semibold">Welcome</p>
                                <h2 class="mt-3 text-4xl font-bold text-[#1937B8]">Mulai Perjalananmu</h2>
                                <p class="mt-4 text-sm text-slate-500">Akses dasbor pembelajaran dengan akun yang sudah ada, atau buat akun baru untuk bergabung bersama komunitas kami.</p>

                                <div class="mt-8 space-y-4">
                                    @if (Route::has('login'))
                                        @auth
                                            <a href="{{ url('/dashboard') }}" class="inline-flex w-full justify-center rounded-full bg-[#1937B8] text-white font-semibold py-3 shadow-lg shadow-[#1937B8]/40 hover:-translate-y-0.5 transition">Buka Dashboard</a>
                                        @else
                                            <a href="{{ route('login') }}" class="inline-flex w-full justify-center rounded-full bg-[#1937B8] text-white font-semibold py-3 shadow-lg shadow-[#1937B8]/40 hover:-translate-y-0.5 transition">Login</a>
                                        @endauth
                                    @endif
                                </div>
                            </div>
                            <p class="text-sm text-slate-500 text-center">Tetap semangat mengejar mimpi, kami siap menemani setiap langkahmu.</p>
                        </div>

                        <div class="relative flex justify-center">
                            <div class="absolute -top-6 left-0 right-0 mx-auto h-48 bg-gradient-to-tr from-[#1937B8]/25 to-white rounded-[40px] blur-[60px]"></div>
                            <img src="{{ asset('img/person.png') }}" alt="Hero Illustration" class="relative w-full max-w-md drop-shadow-[0_35px_60px_rgba(0,0,0,0.25)]">
                            <div class="absolute -bottom-10 right-6 lg:right-12 bg-white rounded-full px-6 py-1 shadow-xl flex items-center ">
                                <img src="/img/logo.png" alt="" class="w-14">
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </body>
</html>
