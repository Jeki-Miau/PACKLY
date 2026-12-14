<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SKL-Validator — Packly')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/packly-favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F4F7FB] bg-dots-light text-[#09090B] antialiased min-h-screen flex flex-col overflow-x-clip">
    {{-- Sticky Glassmorphic Dark Navy Header --}}
    <header class="sticky top-0 z-40 bg-gradient-to-r from-[#040B24]/95 via-[#07133B]/95 to-[#0B1E66]/95 backdrop-blur-xl text-white border-b border-white/10 shadow-[0_10px_30px_rgba(4,11,36,0.18)] print:hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-7">
                <a href="{{ route('landing') }}" class="inline-flex items-center gap-2 shrink-0 group">
                    <img src="{{ asset('images/packly-logo-dark.png') }}" alt="Packly" class="h-7 w-auto transition duration-300 group-hover:scale-[1.04]">
                </a>
                @auth
                    <nav class="hidden md:flex items-center gap-1.5 text-xs font-semibold bg-white/[0.06] border border-white/10 rounded-full p-1">
                        <a href="{{ route('projects.index') }}"
                           class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full transition duration-200 {{ request()->routeIs('projects.*', 'revisions.*') ? 'bg-[#CCFF00] text-[#09090B] font-extrabold shadow-[0_0_20px_rgba(204,255,0,0.35)]' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                            <x-icon name="layers" class="w-3.5 h-3.5" />
                            <span>Proyek SKL</span>
                        </a>
                        @if(auth()->user()->isExaminer())
                            <a href="{{ route('examiner.index') }}"
                               class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full transition duration-200 {{ request()->routeIs('examiner.*') ? 'bg-[#CCFF00] text-[#09090B] font-extrabold shadow-[0_0_20px_rgba(204,255,0,0.35)]' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                                <x-icon name="award" class="w-3.5 h-3.5" />
                                <span>Panel Penguji</span>
                            </a>
                        @endif
                        <a href="{{ route('rules.index') }}"
                           class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full transition duration-200 {{ request()->routeIs('rules.*') ? 'bg-[#CCFF00] text-[#09090B] font-extrabold shadow-[0_0_20px_rgba(204,255,0,0.35)]' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                            <x-icon name="sliders" class="w-3.5 h-3.5" />
                            <span>Rule Engine</span>
                        </a>
                    </nav>
                @endauth
            </div>

            <div class="flex items-center gap-3">
                @auth
                    <div class="hidden sm:flex items-center gap-2.5 bg-white/[0.08] border border-white/15 rounded-full pl-2 pr-2 py-1 shadow-inner">
                        <span class="h-6 w-6 rounded-full bg-gradient-to-br from-[#CCFF00] to-[#38BDF8] text-[#09090B] text-[10px] font-black flex items-center justify-center uppercase">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        <span class="text-xs font-semibold text-slate-100">{{ auth()->user()->name }}</span>
                        <span class="text-[10px] font-extrabold uppercase px-2 py-0.5 rounded-full bg-[#CCFF00] text-[#09090B]">
                            {{ auth()->user()->role }}
                        </span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-xs font-semibold px-3.5 py-1.5 rounded-full border border-white/25 text-white hover:bg-white/15 hover:border-white/40 active:scale-95 transition cursor-pointer">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn-shimmer inline-flex items-center gap-1.5 text-xs font-extrabold px-4 py-2 rounded-full bg-[#CCFF00] text-[#09090B] hover:brightness-95 active:scale-95 transition shadow-[0_6px_18px_rgba(204,255,0,0.28)]">
                        <span>Masuk</span>
                        <x-icon name="arrow-up-right" class="w-3.5 h-3.5" />
                    </a>
                @endauth
            </div>
        </div>
        @auth
            <nav class="md:hidden border-t border-white/10 px-4 py-2.5 flex items-center gap-2 overflow-x-auto text-xs font-semibold">
                <a href="{{ route('projects.index') }}"
                   class="shrink-0 inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full transition {{ request()->routeIs('projects.*', 'revisions.*') ? 'bg-[#CCFF00] text-[#09090B] font-bold' : 'bg-white/10 text-slate-200' }}">
                    <x-icon name="layers" class="w-3.5 h-3.5" />
                    <span>Proyek SKL</span>
                </a>
                @if(auth()->user()->isExaminer())
                    <a href="{{ route('examiner.index') }}"
                       class="shrink-0 inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full transition {{ request()->routeIs('examiner.*') ? 'bg-[#CCFF00] text-[#09090B] font-bold' : 'bg-white/10 text-slate-200' }}">
                        <x-icon name="award" class="w-3.5 h-3.5" />
                        <span>Panel Penguji</span>
                    </a>
                @endif
                <a href="{{ route('rules.index') }}"
                   class="shrink-0 inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full transition {{ request()->routeIs('rules.*') ? 'bg-[#CCFF00] text-[#09090B] font-bold' : 'bg-white/10 text-slate-200' }}">
                    <x-icon name="sliders" class="w-3.5 h-3.5" />
                    <span>Rule Engine</span>
                </a>
            </nav>
        @endauth
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if(session('status'))
            <div class="animate-toast-in mb-6 rounded-2xl bg-gradient-to-r from-[#040B24] via-[#07133B] to-[#0B1E66] text-white px-5 py-3.5 flex items-center justify-between gap-4 border border-[#CCFF00]/45 shadow-[0_14px_34px_rgba(4,11,36,0.2)]">
                <div class="flex items-center gap-3">
                    <span class="beacon-dot h-2.5 w-2.5 rounded-full bg-[#CCFF00] text-[#CCFF00] shrink-0"></span>
                    <span class="text-sm font-medium">{{ session('status') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup notifikasi"
                        class="h-7 w-7 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-slate-200 transition cursor-pointer shrink-0">
                    <x-icon name="x" class="w-3.5 h-3.5" />
                </button>
            </div>
        @endif

        @if($errors->any())
            <div class="animate-toast-in mb-6 rounded-2xl bg-red-50/95 backdrop-blur border border-red-200 text-red-800 px-5 py-4 text-sm shadow-sm">
                <div class="flex items-center gap-2 font-extrabold text-red-700 mb-1.5 text-xs uppercase tracking-wider">
                    <x-icon name="x" class="w-4 h-4" />
                    <span>Periksa kembali input berikut</span>
                </div>
                <ul class="list-disc list-inside space-y-1 text-xs">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-slate-200/80 bg-white/85 backdrop-blur py-6 text-xs text-slate-500 print:hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <img src="{{ asset('images/packly-logo-light.png') }}" alt="Packly" class="h-5 w-auto">
                <span class="text-slate-500">— SKL-Validator Automated Multi-Artifact Linter &amp; Submission Hub</span>
            </div>
            <div class="flex flex-wrap items-center gap-2 text-[11px] font-semibold">
                <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600">Laravel 12</span>
                <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600">Chunked Upload 2 MB</span>
                <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600">FFprobe Linter</span>
                <span class="px-2.5 py-0.5 rounded-full bg-[#09090B] text-[#CCFF00]">SHA-256 Manifest</span>
            </div>
        </div>
    </footer>
</body>
</html>
