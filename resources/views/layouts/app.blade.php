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
<body class="bg-[#F6F8FB] text-[#09090B] antialiased min-h-screen flex flex-col overflow-x-clip">
    <header class="bg-gradient-to-r from-[#040B24] via-[#07133B] to-[#0B1E66] text-white border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-8">
                <a href="{{ route('landing') }}" class="inline-flex items-center shrink-0">
                    <img src="{{ asset('images/packly-logo-dark.png') }}" alt="Packly" class="h-7 w-auto">
                </a>
                @auth
                    <nav class="hidden md:flex items-center gap-1 text-sm font-medium">
                        <a href="{{ route('projects.index') }}"
                           class="px-3.5 py-1.5 rounded-full transition {{ request()->routeIs('projects.*', 'revisions.*') ? 'bg-[#CCFF00] text-[#09090B] font-semibold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                            Proyek SKL
                        </a>
                        @if(auth()->user()->isExaminer())
                            <a href="{{ route('examiner.index') }}"
                               class="px-3.5 py-1.5 rounded-full transition {{ request()->routeIs('examiner.*') ? 'bg-[#CCFF00] text-[#09090B] font-semibold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                                Panel Penguji
                            </a>
                        @endif
                        <a href="{{ route('rules.index') }}"
                           class="px-3.5 py-1.5 rounded-full transition {{ request()->routeIs('rules.*') ? 'bg-[#CCFF00] text-[#09090B] font-semibold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                            Rule Engine
                        </a>
                    </nav>
                @endauth
            </div>

            <div class="flex items-center gap-3">
                @auth
                    <div class="hidden sm:flex items-center gap-2.5 bg-white/10 border border-white/10 rounded-full pl-3 pr-2 py-1">
                        <span class="text-xs font-medium text-slate-200">{{ auth()->user()->name }}</span>
                        <span class="text-[11px] font-bold uppercase px-2 py-0.5 rounded-full bg-[#CCFF00] text-[#09090B]">
                            {{ auth()->user()->role }}
                        </span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-xs font-semibold px-3.5 py-1.5 rounded-full border border-white/25 text-white hover:bg-white/10 transition cursor-pointer">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-xs font-semibold px-4 py-2 rounded-full bg-[#CCFF00] text-[#09090B] hover:brightness-95 transition">
                        Masuk
                    </a>
                @endauth
            </div>
        </div>
        @auth
            <nav class="md:hidden border-t border-white/10 px-4 py-2.5 flex items-center gap-2 overflow-x-auto text-xs font-semibold">
                <a href="{{ route('projects.index') }}"
                   class="shrink-0 px-3.5 py-1.5 rounded-full transition {{ request()->routeIs('projects.*', 'revisions.*') ? 'bg-[#CCFF00] text-[#09090B] font-bold' : 'bg-white/10 text-slate-200' }}">
                    Proyek SKL
                </a>
                @if(auth()->user()->isExaminer())
                    <a href="{{ route('examiner.index') }}"
                       class="shrink-0 px-3.5 py-1.5 rounded-full transition {{ request()->routeIs('examiner.*') ? 'bg-[#CCFF00] text-[#09090B] font-bold' : 'bg-white/10 text-slate-200' }}">
                        Panel Penguji
                    </a>
                @endif
                <a href="{{ route('rules.index') }}"
                   class="shrink-0 px-3.5 py-1.5 rounded-full transition {{ request()->routeIs('rules.*') ? 'bg-[#CCFF00] text-[#09090B] font-bold' : 'bg-white/10 text-slate-200' }}">
                    Rule Engine
                </a>
            </nav>
        @endauth
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if(session('status'))
            <div class="mb-6 rounded-2xl bg-[#07133B] text-white px-5 py-3.5 flex items-center justify-between gap-4 border border-[#CCFF00]/40 shadow-sm">
                <div class="flex items-center gap-3">
                    <span class="h-2.5 w-2.5 rounded-full bg-[#CCFF00] shrink-0"></span>
                    <span class="text-sm font-medium">{{ session('status') }}</span>
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 rounded-2xl bg-red-50 border border-red-200 text-red-800 px-5 py-3.5 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-slate-200 bg-white py-6 text-xs text-slate-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2">
            <div class="flex items-center gap-2.5">
                <img src="{{ asset('images/packly-logo-light.png') }}" alt="Packly" class="h-5 w-auto">
                <span class="text-slate-500">— SKL-Validator Automated Multi-Artifact Linter &amp; Submission Hub</span>
            </div>
            <span>Laravel 12 · Chunked Upload · FFprobe Linter · SHA-256 Manifest</span>
        </div>
    </footer>
</body>
</html>
