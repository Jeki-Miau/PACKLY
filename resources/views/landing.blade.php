<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Packly — Asisten Otomatis Cek &amp; Kumpul Proyek SKL Jurusan IT</title>
    <link rel="icon" type="image/png" href="{{ asset('images/packly-favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-[#09090B] antialiased overflow-x-clip">

    {{-- Top Electric-Lime Scroll Progress Bar --}}
    <div id="skl-scroll-progress" aria-hidden="true"></div>

    {{-- FIXED GLASSY TOP NAVBAR --}}
    <header class="fixed top-4 inset-x-0 z-50 px-4 sm:px-6 pointer-events-none">
        <nav class="pointer-events-auto max-w-6xl mx-auto rounded-full bg-[#040B24]/80 backdrop-blur-xl border border-white/15 ring-1 ring-inset ring-white/10 shadow-[0_14px_40px_rgba(4,11,36,0.38)] px-4 sm:px-6 h-14 flex items-center justify-between gap-3 transition duration-300">
            <a href="{{ route('landing') }}" class="inline-flex items-center shrink-0 group">
                <img src="{{ asset('images/packly-logo-dark.png') }}" alt="Packly" class="h-6 sm:h-7 w-auto transition duration-300 group-hover:scale-[1.04]">
            </a>

            <div class="hidden md:flex items-center gap-1 text-xs font-semibold text-slate-200">
                <a href="#simulator" class="px-3.5 py-1.5 rounded-full hover:bg-white/10 hover:text-[#CCFF00] transition" data-tip-title="Simulasi Pemeriksa" data-tip="Coba tes kelayakan link demo & video kamu sebelum benar-benar upload.">Coba Simulasi</a>
                <a href="#features" class="px-3.5 py-1.5 rounded-full hover:bg-white/10 hover:text-[#CCFF00] transition" data-tip-title="Kenapa Harus Packly?" data-tip="Pelajari alasan kenapa Packly dibuat dan masalah apa saja yang diselesaikan.">Kenapa Packly</a>
                <a href="#roles" class="px-3.5 py-1.5 rounded-full hover:bg-white/10 hover:text-[#CCFF00] transition" data-tip-title="Siapa Saja yang Pakai?" data-tip="Lihat bagaimana murid, guru penguji, dan Kaprog terhubung di satu sistem.">Cara Kerja</a>
                <a href="#revisions" class="px-3.5 py-1.5 rounded-full hover:bg-white/10 hover:text-[#CCFF00] transition" data-tip-title="Laporan Revisi Otomatis" data-tip="Fitur catatan revisi sidang yang langsung berubah jadi dokumen PDF & Word.">Revisi</a>
            </div>

            <div class="flex items-center gap-2">
                @auth
                    <a href="{{ route('projects.index') }}" class="btn-shimmer inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-[#CCFF00] text-[#09090B] text-xs font-extrabold hover:brightness-95 active:scale-95 transition shadow-[0_6px_18px_rgba(204,255,0,0.28)]"
                       data-tip-title="Ruang Kerja Proyek" data-tip="Masuk ke halaman utama tempat kamu upload file, cek link, dan download ZIP.">
                        <span>Workspace</span>
                        <x-icon name="arrow-up-right" class="w-3.5 h-3.5" />
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn-shimmer inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-white/10 border border-white/25 text-white hover:bg-[#CCFF00] hover:text-[#09090B] hover:border-[#CCFF00] active:scale-95 transition text-xs font-bold"
                       data-tip-title="Masuk Akun / Demo" data-tip="Klik untuk login atau langsung coba 1-klik akun demo Murid, Penguji, & Kaprog.">
                        <span>Masuk</span>
                        <x-icon name="arrow-up-right" class="w-3.5 h-3.5" />
                    </a>
                @endauth

                <button id="landing-menu-btn" type="button" aria-label="Buka menu navigasi"
                        class="md:hidden h-9 w-9 rounded-full bg-white/10 border border-white/20 text-white flex items-center justify-center hover:bg-white/20 active:scale-95 transition cursor-pointer">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                        <path d="M4 7h16"/><path d="M4 12h16"/><path d="M4 17h16"/>
                    </svg>
                </button>
            </div>
        </nav>

        {{-- Mobile / Tablet Glassy Dropdown Menu --}}
        <div id="landing-mobile-menu" class="hidden md:hidden pointer-events-auto max-w-6xl mx-auto mt-2 rounded-2xl bg-[#040B24]/92 backdrop-blur-xl border border-white/15 shadow-2xl p-3 grid grid-cols-2 gap-2 text-xs font-semibold text-slate-200 animate-toast-in">
            <a href="#simulator" class="mobile-nav-link px-3.5 py-2.5 rounded-xl bg-white/5 hover:bg-[#CCFF00] hover:text-[#09090B] transition">Coba Simulasi</a>
            <a href="#features" class="mobile-nav-link px-3.5 py-2.5 rounded-xl bg-white/5 hover:bg-[#CCFF00] hover:text-[#09090B] transition">Kenapa Packly</a>
            <a href="#roles" class="mobile-nav-link px-3.5 py-2.5 rounded-xl bg-white/5 hover:bg-[#CCFF00] hover:text-[#09090B] transition">Cara Kerja</a>
            <a href="#revisions" class="mobile-nav-link px-3.5 py-2.5 rounded-xl bg-white/5 hover:bg-[#CCFF00] hover:text-[#09090B] transition">Revisi</a>
        </div>
    </header>

    {{-- TOP NAVY HERO + LIME SIMULATOR SECTION --}}
    <section class="relative overflow-hidden bg-gradient-to-b from-[#04081A] via-[#071546] to-[#0E2EA8] text-white pb-20">
        {{-- Architectural Grid + Animated Aurora Orbs --}}
        <div class="pointer-events-none absolute inset-0 bg-grid-navy opacity-75"></div>
        <div class="pointer-events-none absolute -top-28 left-1/2 -translate-x-1/2 w-[820px] h-[440px] rounded-full bg-[#2563EB]/30 blur-3xl animate-aurora"></div>
        <div class="pointer-events-none absolute top-40 -left-24 w-[380px] h-[380px] rounded-full bg-[#CCFF00]/12 blur-3xl animate-aurora-delayed"></div>
        <div class="pointer-events-none absolute bottom-20 -right-20 w-[420px] h-[420px] rounded-full bg-[#38BDF8]/18 blur-3xl animate-aurora"></div>

        <div class="relative max-w-6xl mx-auto px-5 sm:px-8 pt-28 sm:pt-32">

            {{-- Hero Split Header --}}
            <div class="grid lg:grid-cols-12 gap-8 lg:gap-10 items-start">
                <div class="lg:col-span-8" data-reveal>
                    <span class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-white/[0.09] backdrop-blur border border-white/15 text-[11px] font-bold text-[#CCFF00] mb-5 shadow-inner">
                        <span class="beacon-dot h-2 w-2 rounded-full bg-[#CCFF00] text-[#CCFF00]"></span>
                        <span>Apa itu Packly? Asisten Kesiapan Sidang SKL</span>
                    </span>
                    <h1 class="text-4xl sm:text-5xl lg:text-[58px] font-extrabold tracking-[-0.035em] leading-[1.06] text-white">
                        Bereskan Berkas SKL<br>
                        <span class="bg-gradient-to-r from-[#CCFF00] via-[#E5FF7A] to-white bg-clip-text text-transparent">Tanpa Drama Teknis.</span>
                    </h1>

                    <div class="mt-7 flex flex-wrap items-center gap-4 sm:gap-5">
                        <a href="{{ auth()->check() ? route('projects.index') : route('login') }}"
                           data-tip-title="Mulai Sekarang"
                           data-tip="Buka ruang pengumpulan proyek SKL untuk cek link, upload video, dan bungkus ZIP otomatis."
                           class="btn-shimmer inline-flex items-center gap-3.5 pl-6 pr-2.5 py-2.5 rounded-full bg-[#CCFF00] text-[#09090B] hover:brightness-95 active:scale-[0.98] transition text-sm font-extrabold shadow-[0_14px_34px_rgba(204,255,0,0.28)] group">
                            <span>Coba Sekarang</span>
                            <span class="h-8 w-8 rounded-full bg-[#09090B] text-[#CCFF00] flex items-center justify-center transition duration-300 group-hover:rotate-12">
                                <x-icon name="arrow-up-right" class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-0.5 group-hover:-translate-y-0.5" />
                            </span>
                        </a>
                        <a href="#simulator"
                           class="inline-flex items-center gap-2 px-5 py-3 rounded-full border border-white/25 bg-white/[0.06] hover:bg-white/15 text-xs font-bold text-white transition active:scale-[0.98]">
                            <x-icon name="sparkles" class="w-3.5 h-3.5 text-[#CCFF00]" />
                            <span>Tes Simulasi Dulu</span>
                        </a>
                    </div>

                    <p class="mt-5 text-xs sm:text-sm text-slate-300/90 max-w-xl leading-relaxed">
                        Packly memeriksa link demo, suara &amp; durasi video, hingga merapikan nama file murid IT (RPL, TKJ, DKV) secara otomatis sebelum maju sidang.
                    </p>

                    {{-- 3-Column Metrics Strip in Glass Cards --}}
                    <div class="mt-9 grid grid-cols-3 gap-3 sm:gap-4 max-w-xl">
                        <div class="rounded-2xl bg-white/[0.07] backdrop-blur-md border border-white/12 p-3.5 sm:p-4 hover:bg-white/[0.11] hover:border-[#CCFF00]/40 transition" data-reveal data-reveal-delay="80">
                            <div class="text-xl sm:text-3xl font-black tracking-tight tabular-nums text-white"
                                 data-countup="{{ max(120, $stats['projects_count'] * 60) }}" data-count-suffix="+">
                                {{ max(120, $stats['projects_count'] * 60) }}+
                            </div>
                            <div class="mt-1 text-[10px] sm:text-[11px] text-slate-300 font-medium">Proyek SKL Tervalidasi</div>
                        </div>
                        <div class="rounded-2xl bg-white/[0.07] backdrop-blur-md border border-white/12 p-3.5 sm:p-4 hover:bg-white/[0.11] hover:border-[#CCFF00]/40 transition" data-reveal data-reveal-delay="160">
                            <div class="text-xl sm:text-3xl font-black tracking-tight tabular-nums text-[#CCFF00]"
                                 data-countup="{{ max(720, $stats['artifacts_count'] * 180) }}" data-count-suffix="p+">
                                {{ max(720, $stats['artifacts_count'] * 180) }}p+
                            </div>
                            <div class="mt-1 text-[10px] sm:text-[11px] text-slate-300 font-medium">Video &amp; Suara Tercek</div>
                        </div>
                        <div class="rounded-2xl bg-white/[0.07] backdrop-blur-md border border-white/12 p-3.5 sm:p-4 hover:bg-white/[0.11] hover:border-[#CCFF00]/40 transition" data-reveal data-reveal-delay="240">
                            <div class="text-xl sm:text-3xl font-black tracking-tight tabular-nums text-white">SHA-256</div>
                            <div class="mt-1 text-[10px] sm:text-[11px] text-slate-300 font-medium">Segel Keaslian Arsip</div>
                        </div>
                    </div>
                </div>

                {{-- Hero Right Vertical Interactive Checklist Card --}}
                <div class="lg:col-span-4 pt-2" data-reveal="right" data-reveal-delay="120">
                    <div class="rounded-[24px] bg-white/[0.06] backdrop-blur-xl border border-white/15 p-4 sm:p-5 shadow-[0_24px_54px_rgba(4,11,36,0.45)] space-y-2.5" data-spotlight>
                        <div class="flex items-center justify-between px-2 pb-2 border-b border-white/10">
                            <span class="text-[10px] font-extrabold uppercase tracking-widest text-slate-300">Pipeline Otomatis</span>
                            <span class="inline-flex items-center gap-1.5 text-[10px] font-mono font-bold text-[#CCFF00]">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#CCFF00] animate-ping"></span>
                                LIVE ENGINE
                            </span>
                        </div>
                        <div class="flex items-center gap-3 px-3 py-2.5 rounded-2xl bg-white/[0.04] hover:bg-white/10 border border-transparent hover:border-white/15 text-xs text-slate-200 cursor-help transition hover:translate-x-1"
                             data-tip-title="Cek Link Web & GitHub"
                             data-tip="Sistem mengecek langsung apakah web demo kamu aktif (HTTP 200 OK) dan tidak error saat dibuka penguji.">
                            <span class="h-6 w-6 rounded-full bg-white/10 border border-white/25 flex items-center justify-center shrink-0"><x-icon name="link" class="w-3 h-3 text-[#CCFF00]" /></span>
                            <span class="font-medium">Cek Link Web &amp; GitHub Otomatis</span>
                        </div>
                        <div class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl bg-[#CCFF00] text-[#09090B] text-xs font-extrabold shadow-[0_10px_28px_rgba(204,255,0,0.3)] cursor-help transition hover:scale-[1.02]"
                             data-tip-title="Upload Potongan per 2 MB"
                             data-tip="File besar dipecah per 2 MB supaya laptop spek rendah nggak nge-hang dan upload bisa dilanjutkan jika internet putus.">
                            <span class="h-6 w-6 rounded-full bg-[#09090B] text-[#CCFF00] flex items-center justify-center shrink-0"><x-icon name="upload" class="w-3 h-3" /></span>
                            <span>Upload Potongan 2 MB (Anti-Putus)</span>
                        </div>
                        <div class="flex items-center gap-3 px-3 py-2.5 rounded-2xl bg-white/[0.04] hover:bg-white/10 border border-transparent hover:border-white/15 text-xs text-slate-200 cursor-help transition hover:translate-x-1"
                             data-tip-title="Deteksi Video Bisu & Durasi"
                             data-tip="Mendeteksi apakah video demo punya suara (tidak bisu), resolusi minimal 720p, dan durasi sesuai aturan.">
                            <span class="h-6 w-6 rounded-full bg-white/10 border border-white/25 flex items-center justify-center shrink-0"><x-icon name="mic" class="w-3 h-3 text-[#CCFF00]" /></span>
                            <span class="font-medium">Deteksi Video Bisu &amp; Durasi</span>
                        </div>
                        <div class="flex items-center gap-3 px-3 py-2.5 rounded-2xl bg-white/[0.04] hover:bg-white/10 border border-transparent hover:border-white/15 text-xs text-slate-200 cursor-help transition hover:translate-x-1"
                             data-tip-title="Laporan Revisi Otomatis"
                             data-tip="Tarik catatan perubahan kode langsung dari GitHub lalu ekspor jadi dokumen PDF & Word siap cetak.">
                            <span class="h-6 w-6 rounded-full bg-white/10 border border-white/25 flex items-center justify-center shrink-0"><x-icon name="file-text" class="w-3 h-3 text-[#CCFF00]" /></span>
                            <span class="font-medium">Laporan Revisi Jadi PDF &amp; Word</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ELECTRIC ACID-LIME WORKBENCH HEADER CARD --}}
            <div id="simulator" data-reveal="zoom" class="scroll-mt-24 mt-14 relative overflow-hidden rounded-[28px] bg-[#CCFF00] bg-dots-lime text-[#09090B] px-6 sm:px-10 py-8 sm:py-10 shadow-[0_24px_60px_rgba(4,11,36,0.45)] border border-white/30">
                <div class="flex justify-center mb-3">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#09090B] text-[#CCFF00] text-[10px] font-extrabold uppercase tracking-wider">
                        <x-icon name="sparkles" class="w-3 h-3" />
                        <span>Interactive Pre-Flight Linter</span>
                    </span>
                </div>
                <h2 class="text-center text-2xl sm:text-3xl font-extrabold tracking-tight leading-snug max-w-xl mx-auto">
                    Coba Cek Kesiapan Proyekmu<br>Sebelum Dikumpulkan.
                </h2>
                <p class="mt-2 text-center text-xs text-[#09090B]/75 max-w-lg mx-auto">
                    Pilih jurusanmu, masukkan perkiraan ukuran &amp; durasi video, lalu lihat skor kelayakan sidang secara instan.
                </p>

                {{-- Pill Department Tabs --}}
                <div class="mt-6 flex flex-wrap items-center justify-center gap-2.5" id="dept-tabs">
                    @foreach($rules as $idx => $rule)
                        <button type="button"
                                data-dept="{{ $rule->department_code }}"
                                data-min-sec="{{ $rule->min_video_sec }}"
                                data-max-sec="{{ $rule->max_video_sec }}"
                                data-max-mb="{{ $rule->max_video_mb }}"
                                data-tip-title="Aturan Jurusan {{ $rule->department_code }}"
                                data-tip="Klik untuk simulasi aturan {{ $rule->department_name }} (Video {{ $rule->min_video_sec }}–{{ $rule->max_video_sec }} detik, maks {{ $rule->max_video_mb }} MB)."
                                class="dept-tab px-4 sm:px-5 py-2 rounded-full text-[11px] sm:text-xs font-extrabold transition duration-200 active:scale-95 cursor-pointer shadow-sm {{ $idx === 0 ? 'bg-[#09090B] text-[#CCFF00] shadow-md' : 'bg-white/95 text-[#09090B] hover:bg-white hover:-translate-y-0.5' }}">
                            {{ $rule->department_code }} · {{ \Illuminate\Support\Str::words($rule->department_name, 2, '') }}
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- DUAL WHITE SIMULATION & RESULT CARDS --}}
            <div class="mt-4 grid lg:grid-cols-12 gap-4">
                {{-- Left Card: Interactive Linter Pre-Check Form --}}
                <div class="lg:col-span-8 rounded-[26px] bg-white text-[#09090B] p-6 sm:p-7 shadow-[0_24px_60px_rgba(4,11,36,0.3)] border border-white/60" data-reveal="left" data-reveal-delay="80">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
                        <div>
                            <h3 class="text-base font-extrabold flex items-center gap-2">
                                <span class="h-7 w-7 rounded-xl bg-[#09090B] text-[#CCFF00] inline-flex items-center justify-center">
                                    <x-icon name="sliders" class="w-3.5 h-3.5" />
                                </span>
                                <span>Simulasi Pemeriksa Otomatis</span>
                            </h3>
                            <p class="text-[11px] text-slate-500 mt-0.5">Uji kelayakan link aplikasi, GitHub README, &amp; video kamu sebelum upload beneran.</p>
                        </div>
                        <select id="sim-dept" class="w-full sm:w-auto max-w-full text-xs font-bold border border-slate-300 rounded-full px-3.5 py-2 sm:py-1.5 bg-slate-50 hover:border-[#09090B] focus:outline-none focus:border-[#09090B] transition cursor-pointer">
                            @foreach($rules as $rule)
                                <option value="{{ $rule->department_code }}">{{ $rule->department_code }} — {{ $rule->department_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-3.5">
                        <label class="block rounded-2xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 focus-within:bg-white focus-within:border-[#09090B] focus-within:ring-4 focus-within:ring-[#CCFF00]/35 transition"
                               data-tip-title="Link Repositori GitHub"
                               data-tip="Tempel alamat GitHub proyekmu. Sistem akan mengecek apakah repo terbuka (Public) dan sudah ada file README.md.">
                            <span class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                <x-icon name="git-commit" class="w-3 h-3" />
                                <span>Link Repositori GitHub</span>
                            </span>
                            <input id="sim-repo" type="url" placeholder="https://github.com/laravel/laravel"
                                   class="w-full text-xs font-semibold text-[#09090B] focus:outline-none mt-1 bg-transparent">
                        </label>
                        <label class="block rounded-2xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 focus-within:bg-white focus-within:border-[#09090B] focus-within:ring-4 focus-within:ring-[#CCFF00]/35 transition"
                               data-tip-title="Link Website Demo"
                               data-tip="Tempel link aplikasi yang sudah online. Sistem akan mengecek apakah halamannya bisa dibuka normal (200 OK).">
                            <span class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                <x-icon name="link" class="w-3 h-3" />
                                <span>Link Website Demo</span>
                            </span>
                            <input id="sim-live" type="url" placeholder="https://example.com"
                                   class="w-full text-xs font-semibold text-[#09090B] focus:outline-none mt-1 bg-transparent">
                        </label>
                        <label class="block rounded-2xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 focus-within:bg-white focus-within:border-[#09090B] focus-within:ring-4 focus-within:ring-[#CCFF00]/35 transition"
                               data-tip-title="Simulasi Ukuran File Video"
                               data-tip="Masukkan perkiraan ukuran video (dalam MB) untuk melihat apakah masih di bawah batas maksimal jurusan.">
                            <span class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                <x-icon name="film" class="w-3 h-3" />
                                <span>Ukuran Video (MB)</span>
                            </span>
                            <input id="sim-size" type="number" value="48" min="1" max="500"
                                   class="w-full text-xs font-bold text-[#09090B] focus:outline-none mt-1 bg-transparent tabular-nums">
                        </label>
                        <label class="rounded-2xl border border-slate-200 bg-slate-50/50 hover:border-slate-300 px-3.5 py-2.5 flex items-center justify-between cursor-pointer transition"
                               data-tip-title="Cek Suara Video"
                               data-tip="Aktifkan jika video punya suara penjelasan. Video tanpa suara (bisu) otomatis ditolak oleh rubrik sekolah.">
                            <div>
                                <span class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                    <x-icon name="mic" class="w-3 h-3" />
                                    <span>Suara Video (Audio)</span>
                                </span>
                                <span id="sim-audio-label" class="block mt-0.5 text-xs font-extrabold text-[#09090B]">Suara Aktif</span>
                            </div>
                            <span class="relative inline-flex items-center">
                                <input id="sim-audio" type="checkbox" checked class="sr-only peer">
                                <span class="w-11 h-6 rounded-full bg-slate-300 peer-checked:bg-[#09090B] transition-colors after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white peer-checked:after:bg-[#CCFF00] peer-checked:after:translate-x-5 after:transition-all after:shadow"></span>
                            </span>
                        </label>
                    </div>

                    <div class="mt-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-2">
                        <div class="flex-1" data-tip-title="Geser Durasi Video" data-tip="Geser slider ini untuk mencoba apakah durasi videomu sudah masuk rentang waktu yang diizinkan jurusan.">
                            <div class="flex items-center justify-between text-xs font-bold mb-2">
                                <span class="text-slate-500">Durasi Video Demo</span>
                                <span id="sim-dur-val" class="px-2.5 py-0.5 rounded-full bg-[#09090B] text-[#CCFF00] text-[11px] font-extrabold tabular-nums">140 Detik</span>
                            </div>
                            <input id="sim-duration" type="range" min="15" max="420" value="140" class="w-full skl-slider">
                        </div>
                        <button id="sim-run-btn" type="button"
                                data-tip-title="Uji Simulasi Sekarang"
                                data-tip="Klik untuk menghitung perkiraan skor kelayakan (0–100) dari data yang kamu masukkan di sebelah kiri."
                                class="btn-shimmer w-full sm:w-auto shrink-0 inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-[#09090B] text-[#CCFF00] text-xs font-extrabold hover:opacity-95 active:scale-[0.98] transition cursor-pointer shadow-lg">
                            <span>Tes Kesiapan Sekarang</span>
                            <x-icon name="arrow-up-right" class="w-3.5 h-3.5" />
                        </button>
                    </div>
                </div>

                {{-- Right Card: Readiness Output with Animated Circular Gauge --}}
                <div class="lg:col-span-4 rounded-[26px] bg-white text-[#09090B] p-6 sm:p-7 shadow-[0_24px_60px_rgba(4,11,36,0.3)] border border-white/60 flex flex-col justify-between cursor-help"
                     data-reveal="right" data-reveal-delay="140"
                     data-tip-title="Hasil Skor Kesiapan"
                     data-tip="Menampilkan nilai simulasi (0–100), status layak sidang atau tidak, serta contoh nama file ZIP otomatis yang bakal dibuat.">
                    <div>
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Hasil Penilaian Sistem</p>
                                <div class="mt-1 flex items-baseline gap-1">
                                    <span id="sim-score" class="text-4xl font-black tracking-tight tabular-nums">95</span>
                                    <span class="text-xs font-bold text-slate-400">/ 100</span>
                                </div>
                            </div>
                            {{-- Animated SVG Circular Readiness Gauge --}}
                            <div class="relative h-20 w-20 shrink-0">
                                <svg class="h-20 w-20 -rotate-90" viewBox="0 0 100 100" aria-hidden="true">
                                    <circle cx="50" cy="50" r="40" fill="none" stroke="#E2E8F0" stroke-width="9" />
                                    <circle id="sim-gauge-arc" class="skl-gauge-arc" cx="50" cy="50" r="40" fill="none" stroke="#0E2EA8" stroke-width="9" stroke-linecap="round"
                                            stroke-dasharray="251.33" stroke-dashoffset="12.56" />
                                </svg>
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <span id="sim-gauge-badge" class="text-[11px] font-black text-[#09090B] tabular-nums">95%</span>
                                </div>
                            </div>
                        </div>

                        <div id="sim-verdict-pill" class="mt-3.5 rounded-2xl bg-[#09090B] text-white px-4 py-2.5 flex items-center justify-between shadow-md">
                            <span class="inline-flex items-center gap-2">
                                <span id="sim-verdict-dot" class="h-2 w-2 rounded-full bg-[#CCFF00]"></span>
                                <span id="sim-verdict" class="text-xs sm:text-sm font-extrabold text-[#CCFF00]">PASS — Layak Sidang</span>
                            </span>
                            <span id="sim-verdict-code" class="text-[10px] text-slate-400 font-mono">OK</span>
                        </div>

                        <div id="sim-checks" class="mt-4 space-y-2 text-[11px] text-slate-600">
                            <div class="flex items-center gap-2"><x-icon name="check" class="w-3.5 h-3.5 text-emerald-600 shrink-0" /><span>Durasi 140 detik sesuai aturan (60–300s)</span></div>
                            <div class="flex items-center gap-2"><x-icon name="check" class="w-3.5 h-3.5 text-emerald-600 shrink-0" /><span>Suara penjelasan di video aktif</span></div>
                            <div class="flex items-center gap-2"><x-icon name="check" class="w-3.5 h-3.5 text-emerald-600 shrink-0" /><span>Siap dibungkus ZIP &amp; disegel SHA-256</span></div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-t border-slate-100">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[10px] uppercase tracking-wider text-slate-400 font-bold">Contoh Nama File Otomatis</span>
                            <span class="text-[10px] font-bold text-[#0E2EA8]">Auto-Rename</span>
                        </div>
                        <code id="sim-naming" class="block mt-1 px-2.5 py-1.5 rounded-lg bg-slate-100 text-[10px] font-mono text-[#09090B] truncate">[0074819201]_RAFI_PRATAMA_SMART_CANTEEN.zip</code>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- WHITE SECTION 1: KENAPA HARUS PACKLY (BENTO GRID) --}}
    <section id="features" class="scroll-mt-20 py-20 bg-white relative">
        <div class="max-w-6xl mx-auto px-5 sm:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10" data-reveal>
                <div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#0E2EA8]/10 text-[#0E2EA8] text-[11px] font-extrabold uppercase tracking-wider">
                        <x-icon name="zap" class="w-3 h-3" />
                        <span>Kenapa Packly Dibuat?</span>
                    </span>
                    <h2 class="mt-2.5 text-3xl sm:text-4xl font-extrabold tracking-tight leading-tight">
                        Supaya Tugas Kerenmu<br>Nggak Gagal di Teknis.
                    </h2>
                </div>
                <p class="text-xs sm:text-sm text-slate-500 max-w-[330px] leading-relaxed">
                    Banyak murid sudah capek bikin aplikasi atau jaringan, tapi tertunda sidang cuma gara-gara salah nama file, video bisu, atau upload gagal di tengah jalan.
                </p>
            </div>

            <div class="grid lg:grid-cols-12 gap-4">
                {{-- Left 6 Feature Tiles (3x2) with 3D Tilt & Spotlight --}}
                <div class="lg:col-span-7 grid grid-cols-2 sm:grid-cols-3 gap-3.5">
                    <div data-reveal data-reveal-delay="0" data-tilt="7" data-spotlight
                         class="rounded-2xl bg-[#CCFF00] p-5 flex flex-col justify-between min-h-[142px] cursor-help shadow-sm hover:shadow-xl border border-[#09090B]/10 group"
                         data-tip-title="Ganti Nama & Bungkus ZIP"
                         data-tip="File yang namanya berantakan (seperti video_final2.mp4) otomatis dirapikan sesuai format sekolah lalu dibungkus jadi 1 ZIP.">
                        <div class="h-10 w-10 rounded-xl bg-[#09090B] text-[#CCFF00] flex items-center justify-center transition duration-300 group-hover:scale-110 group-hover:-rotate-6">
                            <x-icon name="zap" class="w-4 h-4" />
                        </div>
                        <div class="text-xs font-extrabold leading-snug text-[#09090B]">Rapikan Nama<br>&amp; Bungkus ZIP</div>
                    </div>
                    <div data-reveal data-reveal-delay="60" data-tilt="7" data-spotlight style="--spotlight-color: rgba(14, 46, 168, 0.12)"
                         class="rounded-2xl bg-[#F4F6FA] hover:bg-white p-5 flex flex-col justify-between min-h-[142px] cursor-help border border-slate-200/70 hover:border-[#09090B] hover:shadow-xl group"
                         data-tip-title="Tolak Video Bisu Sejak Awal"
                         data-tip="Memastikan video demo minimal resolusi 720p, durasinya pas, dan suaranya terdengar (bukan video bisu).">
                        <div class="h-10 w-10 rounded-xl bg-white shadow-sm border border-slate-200/80 flex items-center justify-center transition duration-300 group-hover:bg-[#09090B] group-hover:text-[#CCFF00] group-hover:scale-110">
                            <x-icon name="mic" class="w-4 h-4" />
                        </div>
                        <div class="text-xs font-extrabold leading-snug">Tolak Video<br>Bisu Sejak Awal</div>
                    </div>
                    <div data-reveal data-reveal-delay="120" data-tilt="7" data-spotlight style="--spotlight-color: rgba(14, 46, 168, 0.12)"
                         class="rounded-2xl bg-[#F4F6FA] hover:bg-white p-5 flex flex-col justify-between min-h-[142px] cursor-help border border-slate-200/70 hover:border-[#09090B] hover:shadow-xl group"
                         data-tip-title="Aman di Laptop Spek Rendah"
                         data-tip="File dikirim per 2 MB. Aman kalau sinyal putus-putus dan tidak bikin browser laptop nge-hang.">
                        <div class="h-10 w-10 rounded-xl bg-white shadow-sm border border-slate-200/80 flex items-center justify-center transition duration-300 group-hover:bg-[#09090B] group-hover:text-[#CCFF00] group-hover:scale-110">
                            <x-icon name="package" class="w-4 h-4" />
                        </div>
                        <div class="text-xs font-extrabold leading-snug">Aman di Laptop<br>Spek Rendah</div>
                    </div>
                    <div data-reveal data-reveal-delay="180" data-tilt="7" data-spotlight style="--spotlight-color: rgba(14, 46, 168, 0.12)"
                         class="rounded-2xl bg-[#F4F6FA] hover:bg-white p-5 flex flex-col justify-between min-h-[142px] cursor-help border border-slate-200/70 hover:border-[#09090B] hover:shadow-xl group"
                         data-tip-title="Cek GitHub & Link Demo"
                         data-tip="Mengecek otomatis apakah link proyek bisa dibuka (HTTP 200) dan repo GitHub sudah punya README.md.">
                        <div class="h-10 w-10 rounded-xl bg-white shadow-sm border border-slate-200/80 flex items-center justify-center transition duration-300 group-hover:bg-[#09090B] group-hover:text-[#CCFF00] group-hover:scale-110">
                            <x-icon name="link" class="w-4 h-4" />
                        </div>
                        <div class="text-xs font-extrabold leading-snug">Pastikan Web &amp;<br>GitHub Aktif</div>
                    </div>
                    <div data-reveal data-reveal-delay="240" data-tilt="7" data-spotlight style="--spotlight-color: rgba(14, 46, 168, 0.12)"
                         class="rounded-2xl bg-[#F4F6FA] hover:bg-white p-5 flex flex-col justify-between min-h-[142px] cursor-help border border-slate-200/70 hover:border-[#09090B] hover:shadow-xl group"
                         data-tip-title="Kompres & Watermark Server"
                         data-tip="Pemrosesan berat dijalankan di server + ditempel identitas NISN/Nama agar karya tidak bisa diklaim ulang.">
                        <div class="h-10 w-10 rounded-xl bg-white shadow-sm border border-slate-200/80 flex items-center justify-center transition duration-300 group-hover:bg-[#09090B] group-hover:text-[#CCFF00] group-hover:scale-110">
                            <x-icon name="film" class="w-4 h-4" />
                        </div>
                        <div class="text-xs font-extrabold leading-snug">Kompresi &amp; Label<br>Identitas NISN</div>
                    </div>
                    <div data-reveal data-reveal-delay="300" data-tilt="7" data-spotlight style="--spotlight-color: rgba(14, 46, 168, 0.12)"
                         class="rounded-2xl bg-[#F4F6FA] hover:bg-white p-5 flex flex-col justify-between min-h-[142px] cursor-help border border-slate-200/70 hover:border-[#09090B] hover:shadow-xl group"
                         data-tip-title="Segel Keaslian SHA-256 & QR"
                         data-tip="Setiap file diberi sidik jari digital SHA-256 dan Kartu QR Code agar keaslian tugas bisa diverifikasi penguji.">
                        <div class="h-10 w-10 rounded-xl bg-white shadow-sm border border-slate-200/80 flex items-center justify-center transition duration-300 group-hover:bg-[#09090B] group-hover:text-[#CCFF00] group-hover:scale-110">
                            <x-icon name="shield" class="w-4 h-4" />
                        </div>
                        <div class="text-xs font-extrabold leading-snug">Bukti Asli<br>SHA-256 &amp; QR</div>
                    </div>
                </div>

                {{-- Right Tall Jet-Black Card with Spotlight & Ambient Glow --}}
                <a href="{{ auth()->check() ? route('projects.index') : route('login') }}"
                   data-reveal="right" data-reveal-delay="120" data-spotlight data-tilt="4"
                   data-tip-title="Masuk ke Halaman Kerja"
                   data-tip="Klik kartu ini untuk langsung masuk dan mencoba upload, pengecekan link, serta pembuatan ZIP di akunmu."
                   class="lg:col-span-5 rounded-[26px] bg-gradient-to-br from-[#09090B] via-[#07133B] to-[#0E2EA8] text-white p-7 flex flex-col justify-between min-h-[296px] group shadow-xl border border-white/10">
                    <div class="pointer-events-none absolute inset-0 bg-grid-navy opacity-40"></div>
                    <div>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#CCFF00]/15 border border-[#CCFF00]/35 text-[10px] font-extrabold uppercase tracking-widest text-[#CCFF00]">
                            <x-icon name="activity" class="w-3 h-3" />
                            <span>Kenapa Seperti Ini?</span>
                        </span>
                        <h3 class="mt-4 text-2xl sm:text-3xl font-extrabold tracking-tight leading-snug">
                            Proses Berat Di Server,<br>Ringan Di<br>
                            <span class="text-[#CCFF00]">Laptopmu.</span>
                        </h3>
                        <p class="mt-3 text-xs text-slate-300 leading-relaxed max-w-xs">
                            Browser hanya memecah potongan 2 MB — inspeksi FFprobe, pengemasan ZIP, dan segel SHA-256 semuanya dieksekusi mulus di server.
                        </p>
                    </div>
                    <div class="flex items-center justify-between pt-6 border-t border-white/10">
                        <span class="text-xs font-semibold text-slate-300 group-hover:text-white transition">Coba langsung pakai akun demo 1-klik</span>
                        <span class="h-12 w-12 rounded-2xl border border-[#CCFF00]/60 bg-[#CCFF00]/10 text-[#CCFF00] flex items-center justify-center group-hover:bg-[#CCFF00] group-hover:text-[#09090B] transition duration-300">
                            <x-icon name="arrow-up-right" class="w-5 h-5 transition-transform duration-300 group-hover:translate-x-0.5 group-hover:-translate-y-0.5" />
                        </span>
                    </div>
                </a>
            </div>

            {{-- Infinite Smooth Marquee Capability Strip --}}
            <div class="mt-14 pt-8 border-t border-slate-100 skl-marquee" aria-label="Kapabilitas utama Packly">
                <div class="skl-marquee-track gap-4">
                    @for($loopCopy = 0; $loopCopy < 2; $loopCopy++)
                        <div class="flex items-center gap-4 pr-4">
                            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-slate-100 text-xs font-extrabold uppercase tracking-wider text-slate-700"><span class="h-2 w-2 rounded-full bg-[#0E2EA8]"></span>Cek Link 200 OK</span>
                            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#CCFF00]/35 text-xs font-extrabold uppercase tracking-wider text-[#09090B]"><span class="h-2 w-2 rounded-full bg-[#09090B]"></span>Upload Hemat RAM 2 MB</span>
                            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-slate-100 text-xs font-extrabold uppercase tracking-wider text-slate-700"><span class="h-2 w-2 rounded-full bg-[#0E2EA8]"></span>Deteksi Audio Video</span>
                            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-slate-100 text-xs font-extrabold uppercase tracking-wider text-slate-700"><span class="h-2 w-2 rounded-full bg-[#0E2EA8]"></span>Tarik Git Diff</span>
                            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#CCFF00]/35 text-xs font-extrabold uppercase tracking-wider text-[#09090B]"><span class="h-2 w-2 rounded-full bg-[#09090B]"></span>Laporan PDF &amp; DOCX</span>
                            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-slate-100 text-xs font-extrabold uppercase tracking-wider text-slate-700"><span class="h-2 w-2 rounded-full bg-[#0E2EA8]"></span>Kartu Sidang QR</span>
                        </div>
                    @endfor
                </div>
            </div>
        </div>
    </section>

    {{-- WHITE SECTION 2: 4-AVATAR COLLABORATION CLUSTER --}}
    <section id="roles" class="scroll-mt-20 py-18 bg-[#F6F8FB] bg-dots-light border-y border-slate-200/70">
        <div class="max-w-6xl mx-auto px-5 sm:px-8 grid md:grid-cols-12 gap-12 items-center">
            {{-- Left 2x2 Avatar Grid with Orbit Ring & Center Lime Star --}}
            <div class="md:col-span-5 flex justify-center" data-reveal="zoom">
                <div class="relative p-6">
                    {{-- Rotating Orbit Ring --}}
                    <div class="pointer-events-none absolute inset-1 rounded-full border border-dashed border-[#0E2EA8]/25 animate-spin-slow"></div>

                    <div class="relative grid grid-cols-2 gap-4">
                        <div class="h-28 w-28 sm:h-32 sm:w-32 rounded-full bg-white border border-slate-200 shadow-md flex flex-col items-center justify-center text-center p-2 cursor-help hover:border-[#07133B] hover:-translate-y-1 hover:shadow-xl transition duration-300"
                             data-tip-title="Peran: Murid RPL"
                             data-tip="Mengumpulkan aplikasi web/mobile, link repo GitHub, video demo 720p+, dan manual book PDF.">
                            <span class="text-xl font-black text-[#07133B]">RPL</span>
                            <span class="text-[10px] font-bold text-slate-500 mt-0.5">Murid Software</span>
                        </div>
                        <div class="h-28 w-28 sm:h-32 sm:w-32 rounded-full bg-white border border-slate-200 shadow-md flex flex-col items-center justify-center text-center p-2 cursor-help hover:border-[#07133B] hover:-translate-y-1 hover:shadow-xl transition duration-300"
                             data-tip-title="Peran: Murid TKJ"
                             data-tip="Mengumpulkan arsip konfigurasi jaringan, video demo failover bersuara, dan dokumentasi topologi.">
                            <span class="text-xl font-black text-[#07133B]">TKJ</span>
                            <span class="text-[10px] font-bold text-slate-500 mt-0.5">Murid Jaringan</span>
                        </div>
                        <div class="h-28 w-28 sm:h-32 sm:w-32 rounded-full bg-white border border-slate-200 shadow-md flex flex-col items-center justify-center text-center p-2 cursor-help hover:border-[#07133B] hover:-translate-y-1 hover:shadow-xl transition duration-300"
                             data-tip-title="Peran: Guru Penguji"
                             data-tip="Memeriksa skor kesiapan murid, menulis tiket revisi, dan memberi ACC Layak Sidang + Kartu QR.">
                            <span class="text-xl font-black text-[#07133B]">PENGUJI</span>
                            <span class="text-[10px] font-bold text-slate-500 mt-0.5">Guru Penilai</span>
                        </div>
                        <div class="h-28 w-28 sm:h-32 sm:w-32 rounded-full bg-white border border-slate-200 shadow-md flex flex-col items-center justify-center text-center p-2 cursor-help hover:border-[#07133B] hover:-translate-y-1 hover:shadow-xl transition duration-300"
                             data-tip-title="Peran: Kaprog / Admin"
                             data-tip="Mengatur syarat kelulusan tiap jurusan (durasi video, pola nama file, berkas wajib) di Rule Engine.">
                            <span class="text-xl font-black text-[#07133B]">KAPROG</span>
                            <span class="text-[10px] font-bold text-slate-500 mt-0.5">Pengatur Aturan</span>
                        </div>

                        {{-- Glowing Acid Lime 4-Point Star at Center --}}
                        <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                            <svg class="w-16 h-16 drop-shadow-[0_0_18px_rgba(204,255,0,0.95)] animate-spin-reverse" viewBox="0 0 64 64" fill="none">
                                <path d="M32 2C34 22 42 30 62 32C42 34 34 42 32 62C30 42 22 34 2 32C22 30 30 22 32 2Z" fill="#CCFF00"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Copy + 3-Step Visual Workflow --}}
            <div class="md:col-span-7" data-reveal="right">
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight leading-tight">
                    Satu Tempat Untuk Murid,<br>Penguji, dan Kaprog.
                </h2>
                <div class="mt-4 flex flex-wrap items-center gap-2.5">
                    <span class="px-3 py-1 rounded-full bg-[#CCFF00] text-[#09090B] text-xs font-extrabold shadow-sm">3 Peran Utama</span>
                    <span class="text-sm font-bold text-[#09090B]">Saling Terhubung Otomatis.</span>
                </div>
                <p class="mt-3 text-xs sm:text-sm text-slate-600 leading-relaxed max-w-lg">
                    Kaprog cukup mengatur syarat tiap jurusan sekali saja tanpa ubah kode. Murid mengikuti panduan cek otomatis sebelum upload, dan penguji tinggal ACC berdasarkan skor kesiapan serta Kartu QR.
                </p>

                <div class="mt-6 grid grid-cols-3 gap-2.5 max-w-lg">
                    <div class="rounded-2xl bg-white border border-slate-200 p-3 shadow-xs">
                        <span class="text-[10px] font-black text-[#0E2EA8]">01 · KAPROG</span>
                        <div class="mt-0.5 text-xs font-extrabold">Atur Rubrik</div>
                    </div>
                    <div class="rounded-2xl bg-white border border-slate-200 p-3 shadow-xs">
                        <span class="text-[10px] font-black text-[#0E2EA8]">02 · MURID</span>
                        <div class="mt-0.5 text-xs font-extrabold">Cek &amp; Upload</div>
                    </div>
                    <div class="rounded-2xl bg-[#09090B] text-white p-3 shadow-xs">
                        <span class="text-[10px] font-black text-[#CCFF00]">03 · PENGUJI</span>
                        <div class="mt-0.5 text-xs font-extrabold">ACC &amp; QR Card</div>
                    </div>
                </div>

                <a href="{{ auth()->check() ? route('examiner.index') : route('login') }}"
                   data-tip-title="Buka Halaman Kolaborasi"
                   data-tip="Klik untuk login atau langsung cek proyek dan status revisi di dasbor."
                   class="mt-6 inline-flex items-center justify-between gap-6 w-full sm:w-80 px-5 py-3 rounded-full bg-white border border-slate-300 text-xs font-extrabold hover:border-[#09090B] hover:bg-[#09090B] hover:text-[#CCFF00] active:scale-[0.98] transition shadow-xs group">
                    <span>Lihat Alur Kerja Penguji &amp; Murid</span>
                    <x-icon name="arrow-up-right" class="w-4 h-4 transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5" />
                </a>
            </div>
        </div>
    </section>

    {{-- WHITE SECTION 3: REVISION & TAG PILLS + LIME RING VISUAL --}}
    <section id="revisions" class="scroll-mt-20 py-20 bg-white">
        <div class="max-w-6xl mx-auto px-5 sm:px-8 grid md:grid-cols-12 gap-10 items-center">
            <div class="md:col-span-6" data-reveal="left">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#09090B] text-[#CCFF00] text-[10px] font-extrabold uppercase tracking-wider mb-3">
                    <x-icon name="git-commit" class="w-3 h-3" />
                    <span>Pasca-Sidang Tanpa Ribet</span>
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight leading-tight">
                    Revisi Sidang Jadi<br>Cepat &amp; Rapi.
                </h2>
                <p class="mt-3 text-xs sm:text-sm text-slate-500 leading-relaxed max-w-md">
                    Sering bingung menyusun laporan revisi setelah sidang? Upload saja foto sebelum dan sesudah perbaikan, masukkan Commit SHA GitHub, lalu langsung unduh laporan PDF &amp; Word (.docx) siap cetak.
                </p>
                <div class="mt-6 flex flex-wrap gap-2.5 max-w-md">
                    <span class="px-4 py-2 rounded-full border border-slate-200 bg-slate-50 text-xs font-bold cursor-help hover:border-[#09090B] hover:bg-[#CCFF00] hover:-translate-y-0.5 transition" data-tip-title="Foto Sebelum & Sesudah" data-tip="Upload foto tampilan aplikasi sebelum dan sesudah diperbaiki biar penguji langsung lihat perbedaannya.">Foto Before &amp; After</span>
                    <span class="px-4 py-2 rounded-full border border-slate-200 bg-slate-50 text-xs font-bold cursor-help hover:border-[#09090B] hover:bg-[#CCFF00] hover:-translate-y-0.5 transition" data-tip-title="Ambil Kode dari GitHub" data-tip="Cukup tempel Commit SHA, sistem otomatis menarik baris kode yang kamu ubah dari GitHub.">Tarik Kode GitHub</span>
                    <span class="px-4 py-2 rounded-full border border-slate-200 bg-slate-50 text-xs font-bold cursor-help hover:border-[#09090B] hover:bg-[#CCFF00] hover:-translate-y-0.5 transition" data-tip-title="Otomatis Jadi PDF" data-tip="Satu klik langsung jadi dokumen PDF rapi yang siap diprint atau dikirim ke penguji.">Otomatis Jadi PDF</span>
                    <span class="px-4 py-2 rounded-full border border-slate-200 bg-slate-50 text-xs font-bold cursor-help hover:border-[#09090B] hover:bg-[#CCFF00] hover:-translate-y-0.5 transition" data-tip-title="Otomatis Jadi Word (.DOCX)" data-tip="Satu klik langsung jadi file Microsoft Word kalau kamu masih ingin mengedit kata-katanya.">Otomatis Jadi Word</span>
                    <span class="px-4 py-2 rounded-full border border-slate-200 bg-slate-50 text-xs font-bold cursor-help hover:border-[#09090B] hover:bg-[#CCFF00] hover:-translate-y-0.5 transition" data-tip-title="Kartu Kelayakan Digital" data-tip="Bukti resmi ber-QR Code bahwa proyekmu sudah dicek dan layak ikut sidang.">Kartu Kelayakan QR</span>
                    <span class="px-4 py-2 rounded-full border border-slate-200 bg-slate-50 text-xs font-bold cursor-help hover:border-[#09090B] hover:bg-[#CCFF00] hover:-translate-y-0.5 transition" data-tip-title="Siap Akreditasi Sekolah" data-tip="Seluruh berkas dan manifest SHA-256 tersimpan rapi dalam satu arsip ZIP standar sekolah.">Siap Arsip Sekolah</span>
                </div>
            </div>

            <div class="md:col-span-6 flex justify-center" data-reveal="right">
                <div class="relative pb-20 sm:pb-16 sm:pr-10 pt-4">
                    {{-- Ambient glow behind orb --}}
                    <div class="pointer-events-none absolute top-4 left-4 w-60 h-60 sm:w-72 sm:h-72 rounded-full bg-[#CCFF00]/30 blur-3xl"></div>

                    {{-- Main 100% Readiness Orb --}}
                    <div class="relative w-60 h-60 sm:w-72 sm:h-72 rounded-full border-[10px] border-[#CCFF00] bg-gradient-to-br from-[#040B24] via-[#07133B] to-[#0E2EA8] flex flex-col items-center justify-start pt-9 sm:pt-12 px-5 sm:px-6 text-white shadow-[0_24px_60px_rgba(7,19,59,0.35)]">
                        <div class="text-center">
                            <div class="text-[11px] sm:text-xs uppercase tracking-widest text-[#CCFF00] font-extrabold">Kesiapan Berkas</div>
                            <div class="mt-1 text-4xl sm:text-5xl font-black tabular-nums" data-countup="100" data-count-suffix="%">100%</div>
                            <div class="mt-1.5 text-[10px] sm:text-[11px] text-slate-300">Terverifikasi &amp; Segel SHA-256</div>
                        </div>
                    </div>

                    {{-- Floating Top-Left Pill --}}
                    <div class="animate-float-delayed absolute -top-1 -left-4 rounded-full bg-[#09090B] text-white px-3.5 py-2 shadow-xl border border-[#CCFF00]/40 flex items-center gap-2 text-[10px] font-extrabold">
                        <span class="h-2 w-2 rounded-full bg-[#CCFF00]"></span>
                        <span class="font-mono text-[#CCFF00]">git diff</span>
                        <span>Synced</span>
                    </div>

                    {{-- Floating Status Card --}}
                    <div class="animate-float absolute bottom-0 right-0 w-52 sm:w-56 rounded-2xl bg-white shadow-[0_20px_50px_rgba(4,11,36,0.22)] border border-slate-100 overflow-hidden">
                        <div class="bg-[#09090B] text-white px-3.5 py-2.5 text-[10px] font-extrabold tracking-wider uppercase flex items-center justify-between">
                            <span>HASIL CEK SISTEM</span>
                            <span class="inline-flex items-center gap-1.5 text-[#CCFF00]">
                                <span class="beacon-dot h-2 w-2 rounded-full bg-[#CCFF00] text-[#CCFF00]"></span>
                                <span>SIAP</span>
                            </span>
                        </div>
                        <div class="p-3 space-y-2 text-[10px] font-extrabold text-[#09090B]">
                            <div class="flex items-center justify-between gap-2 bg-[#CCFF00] px-2.5 py-1.5 rounded-lg">
                                <span>Audio Video</span>
                                <span>Lolos 720p</span>
                            </div>
                            <div class="flex items-center justify-between gap-2 bg-[#CCFF00]/65 px-2.5 py-1.5 rounded-lg">
                                <span>Laporan Revisi</span>
                                <span>Auto PDF/Word</span>
                            </div>
                            <div class="flex items-center justify-between gap-2 bg-[#CCFF00]/35 px-2.5 py-1.5 rounded-lg">
                                <span>Arsip ZIP</span>
                                <span>Segel SHA-256</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- WIDE ELECTRIC LIME CTA BANNER --}}
    <section class="py-12 bg-white">
        <div class="max-w-6xl mx-auto px-5 sm:px-8" data-reveal="zoom">
            <a href="{{ auth()->check() ? route('projects.index') : route('login') }}"
               data-tip-title="Mulai Uji Proyekmu"
               data-tip="Klik kotak ini untuk masuk pakai akun demo atau akun sekolahmu dan mulai validasi berkas SKL."
               class="btn-shimmer rounded-[28px] bg-[#CCFF00] bg-dots-lime text-[#09090B] px-7 sm:px-10 py-9 flex flex-col sm:flex-row sm:items-center justify-between gap-6 group shadow-[0_20px_50px_rgba(204,255,0,0.3)] border border-[#09090B]/10 hover:-translate-y-0.5 transition duration-300">
                <div>
                    <span class="inline-block px-3 py-1 rounded-full bg-[#09090B] text-[#CCFF00] text-[10px] font-extrabold uppercase tracking-wider mb-2">1-Klik Demo Tersedia</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight leading-tight">
                        Siap Coba Packly<br>Sekarang?
                    </h2>
                </div>
                <p class="text-xs text-[#09090B]/80 max-w-[280px] leading-relaxed">
                    <strong class="block text-[#09090B] text-sm mb-0.5">Buka Akun Demo Gratis</strong>
                    Cobain langsung peran Murid RPL, Murid TKJ, Penguji, atau Kaprog hanya dalam 1 klik tanpa daftar ribet.
                </p>
                <div class="h-14 w-14 rounded-2xl bg-[#09090B] text-[#CCFF00] flex items-center justify-center group-hover:scale-110 group-hover:rotate-6 transition duration-300 shrink-0 shadow-lg">
                    <x-icon name="arrow-up-right" class="w-6 h-6" />
                </div>
            </a>
        </div>
    </section>

    {{-- MINIMAL CLEAN FOOTER --}}
    <footer class="border-t border-slate-100 py-12 bg-white">
        <div class="max-w-6xl mx-auto px-5 sm:px-8 grid sm:grid-cols-12 gap-8 text-xs">
            <div class="sm:col-span-5">
                <a href="{{ route('landing') }}" class="inline-flex items-center">
                    <img src="{{ asset('images/packly-logo-light.png') }}" alt="Packly" class="h-7 w-auto">
                </a>
                <p class="mt-2.5 text-slate-500 max-w-xs leading-relaxed">
                    Packly membantu murid jurusan IT menyiapkan, mengecek otomatis, dan membungkus berkas proyek akhir SKL/UKK agar lebih siap menghadapi sidang.
                </p>
            </div>
            <div class="sm:col-span-2 space-y-2 text-slate-600">
                <div class="font-extrabold text-[#09090B]">Navigasi</div>
                <a href="{{ route('login') }}" class="block hover:text-[#0E2EA8] transition">Masuk Akun</a>
                <a href="{{ route('projects.index') }}" class="block hover:text-[#0E2EA8] transition">Ruang Murid</a>
                <a href="{{ route('examiner.index') }}" class="block hover:text-[#0E2EA8] transition">Panel Penguji</a>
            </div>
            <div class="sm:col-span-3 space-y-2 text-slate-600">
                <div class="font-extrabold text-[#09090B]">Fitur Utama</div>
                <a href="#simulator" class="block hover:text-[#0E2EA8] transition">Simulasi Linter</a>
                <a href="{{ route('rules.index') }}" class="block hover:text-[#0E2EA8] transition">Aturan Kaprog</a>
                <a href="#revisions" class="block hover:text-[#0E2EA8] transition">Laporan PDF &amp; Word</a>
            </div>
            <div class="sm:col-span-2 space-y-2 text-slate-600">
                <div class="font-extrabold text-[#09090B]">Untuk Jurusan</div>
                <span class="block">RPL (Software)</span>
                <span class="block">TKJ (Jaringan)</span>
                <span class="block">DKV (Desain)</span>
            </div>
        </div>
    </footer>

    <script>
        (function () {
            const menuBtn = document.getElementById('landing-menu-btn');
            const mobileMenu = document.getElementById('landing-mobile-menu');
            menuBtn?.addEventListener('click', () => {
                mobileMenu?.classList.toggle('hidden');
            });
            document.querySelectorAll('.mobile-nav-link').forEach((link) => {
                link.addEventListener('click', () => mobileMenu?.classList.add('hidden'));
            });

            const tabs = document.querySelectorAll('.dept-tab');
            const deptSelect = document.getElementById('sim-dept');
            const durInput = document.getElementById('sim-duration');
            const durVal = document.getElementById('sim-dur-val');
            const audioCheckbox = document.getElementById('sim-audio');
            const audioLabel = document.getElementById('sim-audio-label');
            const runBtn = document.getElementById('sim-run-btn');
            const gaugeArc = document.getElementById('sim-gauge-arc');
            const gaugeBadge = document.getElementById('sim-gauge-badge');
            const scoreEl = document.getElementById('sim-score');
            const verdictDot = document.getElementById('sim-verdict-dot');
            const verdictCode = document.getElementById('sim-verdict-code');

            function updateGaugeVisual(score) {
                const clamped = Math.max(0, Math.min(100, Number(score) || 0));
                if (window.PacklyMotion && gaugeArc) {
                    window.PacklyMotion.setGauge(gaugeArc, clamped);
                } else if (gaugeArc) {
                    const c = 2 * Math.PI * 40;
                    gaugeArc.style.strokeDasharray = `${c}`;
                    gaugeArc.style.strokeDashoffset = `${c * (1 - clamped / 100)}`;
                }
                if (gaugeArc) {
                    gaugeArc.style.stroke = clamped >= 80 ? '#0E2EA8' : (clamped >= 60 ? '#F59E0B' : '#EF4444');
                }
                if (gaugeBadge) gaugeBadge.textContent = `${clamped}%`;
                if (verdictDot) {
                    verdictDot.className = `h-2 w-2 rounded-full ${clamped >= 80 ? 'bg-[#CCFF00]' : (clamped >= 60 ? 'bg-amber-400' : 'bg-red-500')}`;
                }
                if (verdictCode) verdictCode.textContent = clamped >= 80 ? 'OK' : 'WARN';
            }

            updateGaugeVisual(95);

            function syncTab(deptCode) {
                tabs.forEach((t) => {
                    const active = t.dataset.dept === deptCode;
                    t.classList.toggle('bg-[#09090B]', active);
                    t.classList.toggle('text-[#CCFF00]', active);
                    t.classList.toggle('shadow-md', active);
                    t.classList.toggle('bg-white/95', !active);
                    t.classList.toggle('text-[#09090B]', !active);
                });
                if (deptSelect) deptSelect.value = deptCode;
            }

            tabs.forEach((tab) => {
                tab.addEventListener('click', () => {
                    syncTab(tab.dataset.dept);
                    runSimulation();
                });
            });

            deptSelect?.addEventListener('change', (e) => {
                syncTab(e.target.value);
                runSimulation();
            });

            durInput?.addEventListener('input', () => {
                durVal.textContent = durInput.value + ' Detik';
            });

            audioCheckbox?.addEventListener('change', () => {
                audioLabel.textContent = audioCheckbox.checked ? 'Suara Aktif' : 'Tanpa Suara (Bisu)';
            });

            async function runSimulation() {
                runBtn.textContent = 'Memeriksa...';
                runBtn.disabled = true;
                try {
                    const res = await fetch('{{ route('api.simulate') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify({
                            department_code: deptSelect.value,
                            repo_url: document.getElementById('sim-repo').value || null,
                            live_url: document.getElementById('sim-live').value || null,
                            video_duration_sec: parseInt(durInput.value, 10),
                            video_size_mb: parseFloat(document.getElementById('sim-size').value || '48'),
                            has_audio: audioCheckbox.checked,
                        }),
                    });
                    const data = await res.json();
                    const nextScore = data.score ?? 0;
                    if (window.PacklyMotion && scoreEl) {
                        scoreEl.dataset.countFrom = scoreEl.textContent || '0';
                        window.PacklyMotion.animateNumber(scoreEl, nextScore, '', '', 520);
                    } else if (scoreEl) {
                        scoreEl.textContent = nextScore;
                    }
                    updateGaugeVisual(nextScore);

                    document.getElementById('sim-verdict').textContent = data.verdict ?? 'SELESAI';
                    document.getElementById('sim-naming').textContent = data.naming_preview ?? '';

                    const checkIcon = '<svg class="w-3.5 h-3.5 text-emerald-600 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg>';
                    const crossIcon = '<svg class="w-3.5 h-3.5 text-red-600 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6L6 18"/><path d="M6 6l12 12"/></svg>';

                    const checksBox = document.getElementById('sim-checks');
                    checksBox.innerHTML = (data.checks || []).map((c) => (
                        `<div class="flex items-start gap-2 animate-toast-in">
                            ${c.ok ? checkIcon : crossIcon}
                            <span>${c.label}</span>
                        </div>`
                    )).join('');
                } catch (err) {
                    console.error(err);
                } finally {
                    runBtn.innerHTML = '<span>Tes Kesiapan Sekarang</span><svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7"/><path d="M7 7h10v10"/></svg>';
                    runBtn.disabled = false;
                }
            }

            runBtn?.addEventListener('click', runSimulation);
        })();
    </script>
</body>
</html>
