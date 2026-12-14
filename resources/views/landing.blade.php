<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>packly. — SKL-Validator Automated Multi-Artifact Linter & Submission Hub</title>
    <link rel="icon" type="image/png" href="{{ asset('images/packly-favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-[#09090B] antialiased">

    {{-- FIXED GLASSY TOP NAVBAR --}}
    <header class="fixed top-4 inset-x-0 z-50 px-4 sm:px-6 pointer-events-none">
        <nav class="pointer-events-auto max-w-6xl mx-auto rounded-full bg-[#040B24]/70 backdrop-blur-xl border border-white/15 ring-1 ring-inset ring-white/10 shadow-[0_12px_36px_rgba(4,11,36,0.32)] px-5 sm:px-6 h-14 flex items-center justify-between gap-4">
            <a href="{{ route('landing') }}" class="inline-flex items-center shrink-0">
                <img src="{{ asset('images/packly-logo-dark.png') }}" alt="Packly" class="h-7 w-auto">
            </a>

            <div class="hidden md:flex items-center gap-7 text-xs font-medium text-slate-200">
                <a href="#simulator" class="hover:text-[#CCFF00] transition">Linter</a>
                <a href="#features" class="hover:text-[#CCFF00] transition">Pipeline</a>
                <a href="#roles" class="hover:text-[#CCFF00] transition">Kolaborasi</a>
                <a href="#revisions" class="hover:text-[#CCFF00] transition">Revisi</a>
            </div>

            <div class="flex items-center gap-2">
                @auth
                    <a href="{{ route('projects.index') }}" class="px-4 py-1.5 rounded-full bg-[#CCFF00] text-[#09090B] text-xs font-bold hover:brightness-95 transition">
                        Workspace
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-1.5 rounded-full bg-white/10 border border-white/25 text-white hover:bg-[#CCFF00] hover:text-[#09090B] hover:border-[#CCFF00] transition text-xs font-semibold">
                        Masuk
                    </a>
                @endauth
            </div>
        </nav>
    </header>

    {{-- TOP NAVY HERO + LIME SIMULATOR SECTION (Matching Reference Design) --}}
    <section class="relative overflow-hidden bg-gradient-to-b from-[#04081A] via-[#071546] to-[#0E2EA8] text-white pb-16">
        {{-- Subtle ambient glow --}}
        <div class="pointer-events-none absolute -top-24 left-1/2 -translate-x-1/2 w-[780px] h-[420px] rounded-full bg-[#1944D8]/25 blur-3xl"></div>

        <div class="relative max-w-6xl mx-auto px-5 sm:px-8 pt-28 sm:pt-32">

            {{-- Hero Split Header --}}
            <div class="grid lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-8">
                    <h1 class="text-4xl sm:text-5xl lg:text-[56px] font-bold tracking-[-0.03em] leading-[1.06] text-white">
                        Validate Your SKL<br>Artifacts Real.
                    </h1>

                    <div class="mt-8 flex flex-wrap items-center gap-5">
                        <a href="{{ auth()->check() ? route('projects.index') : route('login') }}"
                           class="inline-flex items-center gap-4 pl-5 pr-2 py-2 rounded-full border border-white/35 bg-white/5 hover:bg-[#CCFF00] hover:text-[#09090B] hover:border-[#CCFF00] transition text-sm font-semibold group">
                            <span>Get Started</span>
                            <span class="h-7 w-7 rounded-full border border-white/35 group-hover:border-[#09090B]/30 flex items-center justify-center">
                                <x-icon name="arrow-up-right" class="w-3.5 h-3.5" />
                            </span>
                        </a>
                        <p class="text-xs text-slate-300 max-w-[230px] leading-relaxed">
                            Automated CI/CD pipeline untuk validasi video demo, GitHub README, dan arsip ZIP SHA-256 murid IT.
                        </p>
                    </div>

                    {{-- 3-Column Metrics Strip --}}
                    <div class="mt-12 grid grid-cols-3 gap-6 max-w-xl">
                        <div>
                            <div class="text-2xl sm:text-3xl font-bold tracking-tight tabular-nums">{{ max(120, $stats['projects_count'] * 60) }}+</div>
                            <div class="mt-1 text-[11px] text-slate-300">Proyek SKL Tervalidasi</div>
                        </div>
                        <div>
                            <div class="text-2xl sm:text-3xl font-bold tracking-tight tabular-nums">{{ max(720, $stats['artifacts_count'] * 180) }}p+</div>
                            <div class="mt-1 text-[11px] text-slate-300">Video & Audio Probed</div>
                        </div>
                        <div>
                            <div class="text-2xl sm:text-3xl font-bold tracking-tight tabular-nums">SHA-256</div>
                            <div class="mt-1 text-[11px] text-slate-300">Integritas Arsip Akreditasi</div>
                        </div>
                    </div>
                </div>

                {{-- Hero Right Vertical Checklist (with Electric Lime Active Bar) --}}
                <div class="lg:col-span-4 space-y-2.5 pt-2">
                    <div class="flex items-center gap-3 px-3 py-1.5 text-xs text-slate-300">
                        <span class="h-4 w-4 rounded-full border border-white/30 flex items-center justify-center"><x-icon name="check" class="w-2.5 h-2.5" /></span>
                        <span>Automated Live-URL Check</span>
                    </div>
                    <div class="flex items-center gap-3 px-3.5 py-2 rounded-full bg-[#CCFF00] text-[#09090B] text-xs font-bold shadow-lg shadow-[#CCFF00]/20">
                        <span class="h-4 w-4 rounded-full bg-[#09090B] text-[#CCFF00] flex items-center justify-center"><x-icon name="check" class="w-2.5 h-2.5" /></span>
                        <span>Chunked Upload 2–5 MB</span>
                    </div>
                    <div class="flex items-center gap-3 px-3 py-1.5 text-xs text-slate-300">
                        <span class="h-4 w-4 rounded-full border border-white/30 flex items-center justify-center"><x-icon name="check" class="w-2.5 h-2.5" /></span>
                        <span>FFprobe Audio Stream Linter</span>
                    </div>
                    <div class="flex items-center gap-3 px-3 py-1.5 text-xs text-slate-300">
                        <span class="h-4 w-4 rounded-full border border-white/30 flex items-center justify-center"><x-icon name="check" class="w-2.5 h-2.5" /></span>
                        <span>Git Commit Diff &amp; DOCX/PDF</span>
                    </div>
                </div>
            </div>

            {{-- ELECTRIC ACID-LIME WORKBENCH HEADER CARD --}}
            <div id="simulator" class="scroll-mt-24 mt-12 rounded-[28px] bg-[#CCFF00] text-[#09090B] px-6 sm:px-10 py-8 sm:py-10 shadow-2xl">
                <h2 class="text-center text-2xl sm:text-3xl font-extrabold tracking-tight leading-snug max-w-xl mx-auto">
                    Simulate &amp; Validate The SKL<br>Artifacts We Can Check.
                </h2>

                {{-- 4 Pill Department Tabs --}}
                <div class="mt-6 flex flex-wrap items-center justify-center gap-2.5" id="dept-tabs">
                    @foreach($rules as $idx => $rule)
                        <button type="button"
                                data-dept="{{ $rule->department_code }}"
                                data-min-sec="{{ $rule->min_video_sec }}"
                                data-max-sec="{{ $rule->max_video_sec }}"
                                data-max-mb="{{ $rule->max_video_mb }}"
                                class="dept-tab px-5 py-2 rounded-full text-xs font-bold transition cursor-pointer {{ $idx === 0 ? 'bg-[#09090B] text-white' : 'bg-white text-[#09090B] hover:bg-white/80' }}">
                            {{ $rule->department_code }} · {{ \Illuminate\Support\Str::words($rule->department_name, 2, '') }}
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- DUAL WHITE SIMULATION & RESULT CARDS --}}
            <div class="mt-4 grid lg:grid-cols-12 gap-4">
                {{-- Left Card: Interactive Linter Pre-Check Form --}}
                <div class="lg:col-span-8 rounded-[26px] bg-white text-[#09090B] p-6 sm:p-7 shadow-xl">
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                        <div>
                            <h3 class="text-base font-bold">Linter Simulation</h3>
                            <p class="text-[11px] text-slate-500">Uji kelayakan URL Live Demo, GitHub README, &amp; metadata video sebelum upload.</p>
                        </div>
                        <select id="sim-dept" class="text-xs font-semibold border border-slate-300 rounded-full px-3.5 py-1.5 bg-white focus:outline-none focus:border-[#09090B]">
                            @foreach($rules as $rule)
                                <option value="{{ $rule->department_code }}">{{ $rule->department_code }} — {{ $rule->department_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-3.5">
                        <label class="block rounded-xl border border-slate-200 px-3.5 py-2.5 focus-within:border-[#09090B]">
                            <span class="block text-[10px] font-semibold uppercase tracking-wider text-slate-400">GitHub Repo URL</span>
                            <input id="sim-repo" type="url" placeholder="https://github.com/laravel/laravel"
                                   class="w-full text-xs font-medium text-[#09090B] focus:outline-none mt-0.5 bg-transparent">
                        </label>
                        <label class="block rounded-xl border border-slate-200 px-3.5 py-2.5 focus-within:border-[#09090B]">
                            <span class="block text-[10px] font-semibold uppercase tracking-wider text-slate-400">Live Demo URL</span>
                            <input id="sim-live" type="url" placeholder="https://example.com"
                                   class="w-full text-xs font-medium text-[#09090B] focus:outline-none mt-0.5 bg-transparent">
                        </label>
                        <label class="block rounded-xl border border-slate-200 px-3.5 py-2.5 focus-within:border-[#09090B]">
                            <span class="block text-[10px] font-semibold uppercase tracking-wider text-slate-400">Ukuran Video (MB)</span>
                            <input id="sim-size" type="number" value="48" min="1" max="500"
                                   class="w-full text-xs font-semibold text-[#09090B] focus:outline-none mt-0.5 bg-transparent tabular-nums">
                        </label>
                        <div class="rounded-xl border border-slate-200 px-3.5 py-2.5 flex items-center justify-between">
                            <div>
                                <span class="block text-[10px] font-semibold uppercase tracking-wider text-slate-400">Trek Audio Video</span>
                                <span id="sim-audio-label" class="text-xs font-semibold text-[#09090B]">Audio AAC Aktif</span>
                            </div>
                            <input id="sim-audio" type="checkbox" checked class="h-4 w-4 accent-[#09090B] cursor-pointer">
                        </div>
                    </div>

                    <div class="mt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-2">
                        <div class="flex-1">
                            <div class="flex items-center justify-between text-xs font-semibold mb-1.5">
                                <span class="text-slate-500">Durasi Video Demo</span>
                                <span id="sim-dur-val" class="tabular-nums text-[#09090B]">140 Detik</span>
                            </div>
                            <input id="sim-duration" type="range" min="15" max="420" value="140" class="w-full skl-slider">
                        </div>
                        <button id="sim-run-btn" type="button"
                                class="shrink-0 inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#09090B] text-[#CCFF00] text-xs font-bold hover:opacity-90 transition cursor-pointer">
                            <span>Jalankan Simulasi Linter</span>
                            <x-icon name="arrow-up-right" class="w-3.5 h-3.5" />
                        </button>
                    </div>
                </div>

                {{-- Right Card: Readiness Output --}}
                <div class="lg:col-span-4 rounded-[26px] bg-white text-[#09090B] p-6 sm:p-7 shadow-xl flex flex-col justify-between">
                    <div>
                        <p class="text-xs font-semibold text-slate-500">Bid For Readiness<br>Validation Output</p>
                        <div class="mt-3 flex items-baseline gap-1.5">
                            <span id="sim-score" class="text-3xl sm:text-4xl font-extrabold tracking-tight tabular-nums">95</span>
                            <span class="text-xs font-semibold text-slate-400">/ 100 pts</span>
                        </div>

                        <div id="sim-verdict-pill" class="mt-3 rounded-xl bg-[#09090B] text-white px-4 py-2.5 flex items-center justify-between">
                            <span id="sim-verdict" class="text-sm font-extrabold text-[#CCFF00]">PASS — Layak Sidang</span>
                            <span class="text-[10px] text-slate-400 font-mono">OK</span>
                        </div>

                        <div id="sim-checks" class="mt-3.5 space-y-1.5 text-[11px] text-slate-600">
                            <div class="flex items-center gap-2"><x-icon name="check" class="w-3.5 h-3.5 text-emerald-600 shrink-0" /><span>Durasi 140s masuk rubrik (60-300s)</span></div>
                            <div class="flex items-center gap-2"><x-icon name="check" class="w-3.5 h-3.5 text-emerald-600 shrink-0" /><span>Trek audio demonstrasi aktif</span></div>
                            <div class="flex items-center gap-2"><x-icon name="check" class="w-3.5 h-3.5 text-emerald-600 shrink-0" /><span>Siap bundling ZIP &amp; SHA-256</span></div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-t border-slate-100">
                        <span class="block text-[10px] uppercase tracking-wider text-slate-400 font-semibold">Auto-Rename Preview</span>
                        <code id="sim-naming" class="block mt-1 text-[10px] font-mono text-[#09090B] truncate">[0074819201]_RAFI_PRATAMA_SMART_CANTEEN.zip</code>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- WHITE SECTION 1: FEATURE BENTO GRID --}}
    <section id="features" class="scroll-mt-20 py-20 bg-white">
        <div class="max-w-6xl mx-auto px-5 sm:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight leading-tight">
                    Become The Trust Of<br>Schools &amp; Students.
                </h2>
                <p class="text-xs text-slate-500 max-w-[240px] leading-relaxed">
                    Ribuan artefak proyek SKL/UKK dari jurusan RPL, TKJ, dan DKV terstandarisasi otomatis sebelum sidang.
                </p>
            </div>

            <div class="grid lg:grid-cols-12 gap-4">
                {{-- Left 6 Feature Tiles (3x2) --}}
                <div class="lg:col-span-7 grid grid-cols-2 sm:grid-cols-3 gap-3.5">
                    <div class="rounded-2xl bg-[#CCFF00] p-5 flex flex-col justify-between min-h-[126px]">
                        <div class="h-9 w-9 rounded-full border border-[#09090B]/20 flex items-center justify-center"><x-icon name="zap" class="w-4 h-4 text-[#09090B]" /></div>
                        <div class="text-xs font-bold leading-snug">Auto-Rename<br>&amp; ZIP Bundler</div>
                    </div>
                    <div class="rounded-2xl bg-[#F4F6FA] p-5 flex flex-col justify-between min-h-[126px]">
                        <div class="h-9 w-9 rounded-full bg-white flex items-center justify-center"><x-icon name="mic" class="w-4 h-4 text-[#09090B]" /></div>
                        <div class="text-xs font-bold leading-snug">FFprobe Audio<br>&amp; 720p Linter</div>
                    </div>
                    <div class="rounded-2xl bg-[#F4F6FA] p-5 flex flex-col justify-between min-h-[126px]">
                        <div class="h-9 w-9 rounded-full bg-white flex items-center justify-center"><x-icon name="package" class="w-4 h-4 text-[#09090B]" /></div>
                        <div class="text-xs font-bold leading-snug">Chunked Upload<br>2–5 MB Resume</div>
                    </div>
                    <div class="rounded-2xl bg-[#F4F6FA] p-5 flex flex-col justify-between min-h-[126px]">
                        <div class="h-9 w-9 rounded-full bg-white flex items-center justify-center"><x-icon name="link" class="w-4 h-4 text-[#09090B]" /></div>
                        <div class="text-xs font-bold leading-snug">GitHub README<br>&amp; HTTP 200 Check</div>
                    </div>
                    <div class="rounded-2xl bg-[#F4F6FA] p-5 flex flex-col justify-between min-h-[126px]">
                        <div class="h-9 w-9 rounded-full bg-white flex items-center justify-center"><x-icon name="film" class="w-4 h-4 text-[#09090B]" /></div>
                        <div class="text-xs font-bold leading-snug">H.264 Compress<br>&amp; Watermark</div>
                    </div>
                    <div class="rounded-2xl bg-[#F4F6FA] p-5 flex flex-col justify-between min-h-[126px]">
                        <div class="h-9 w-9 rounded-full bg-white flex items-center justify-center"><x-icon name="shield" class="w-4 h-4 text-[#09090B]" /></div>
                        <div class="text-xs font-bold leading-snug">SHA-256 Hash<br>&amp; QR Card</div>
                    </div>
                </div>

                {{-- Right Tall Jet-Black Card --}}
                <a href="{{ auth()->check() ? route('projects.index') : route('login') }}"
                   class="lg:col-span-5 rounded-[24px] bg-[#09090B] text-white p-7 flex flex-col justify-between min-h-[268px] group hover:bg-[#07133B] transition">
                    <div>
                        <span class="text-[11px] font-semibold uppercase tracking-widest text-[#CCFF00]">Async Queue Pipeline</span>
                        <h3 class="mt-3 text-2xl sm:text-3xl font-extrabold tracking-tight leading-snug">
                            Check Our<br>Validation<br>Strategy.
                        </h3>
                    </div>
                    <div class="flex items-center justify-between pt-6">
                        <span class="text-xs text-slate-400">Hemat RAM di laptop murid</span>
                        <span class="h-12 w-12 rounded-xl border border-[#CCFF00]/60 text-[#CCFF00] flex items-center justify-center group-hover:bg-[#CCFF00] group-hover:text-[#09090B] transition">
                            <x-icon name="arrow-up-right" class="w-5 h-5" />
                        </span>
                    </div>
                </a>
            </div>

            {{-- Tech Stack Strip --}}
            <div class="mt-12 pt-8 border-t border-slate-100 flex flex-wrap items-center justify-between gap-6 text-xs font-extrabold uppercase tracking-widest text-slate-400">
                <span>Laravel 12 Queues</span>
                <span>FFmpeg &amp; FFprobe</span>
                <span>GitHub REST API</span>
                <span>DomPDF + DOCX</span>
                <span>SHA-256 Manifest</span>
                <span>QR Readiness Card</span>
            </div>
        </div>
    </section>

    {{-- WHITE SECTION 2: 4-AVATAR COLLABORATION CLUSTER --}}
    <section id="roles" class="scroll-mt-20 py-16 bg-white">
        <div class="max-w-6xl mx-auto px-5 sm:px-8 grid md:grid-cols-12 gap-10 items-center">
            {{-- Left 2x2 Avatar Grid with Center Lime Star --}}
            <div class="md:col-span-5 flex justify-center">
                <div class="relative grid grid-cols-2 gap-3.5 p-2">
                    <div class="h-28 w-28 sm:h-32 sm:w-32 rounded-full bg-slate-100 border border-slate-200 flex flex-col items-center justify-center text-center p-2">
                        <span class="text-xl font-black text-[#07133B]">RPL</span>
                        <span class="text-[10px] font-semibold text-slate-500 mt-1">Murid Software</span>
                    </div>
                    <div class="h-28 w-28 sm:h-32 sm:w-32 rounded-full bg-slate-100 border border-slate-200 flex flex-col items-center justify-center text-center p-2">
                        <span class="text-xl font-black text-[#07133B]">TKJ</span>
                        <span class="text-[10px] font-semibold text-slate-500 mt-1">Murid Jaringan</span>
                    </div>
                    <div class="h-28 w-28 sm:h-32 sm:w-32 rounded-full bg-slate-100 border border-slate-200 flex flex-col items-center justify-center text-center p-2">
                        <span class="text-xl font-black text-[#07133B]">PENGUJI</span>
                        <span class="text-[10px] font-semibold text-slate-500 mt-1">Verifikator Sidang</span>
                    </div>
                    <div class="h-28 w-28 sm:h-32 sm:w-32 rounded-full bg-slate-100 border border-slate-200 flex flex-col items-center justify-center text-center p-2">
                        <span class="text-xl font-black text-[#07133B]">KAPROG</span>
                        <span class="text-[10px] font-semibold text-slate-500 mt-1">Rule Engine Admin</span>
                    </div>

                    {{-- Glowing Acid Lime 4-Point Star at Center --}}
                    <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                        <svg class="w-16 h-16 drop-shadow-[0_0_16px_rgba(204,255,0,0.85)]" viewBox="0 0 64 64" fill="none">
                            <path d="M32 2C34 22 42 30 62 32C42 34 34 42 32 62C30 42 22 34 2 32C22 30 30 22 32 2Z" fill="#CCFF00"/>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Right Copy --}}
            <div class="md:col-span-7">
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight leading-tight">
                    Collaborating With<br>Examiners &amp; Kaprog.
                </h2>
                <div class="mt-4 flex items-center gap-2.5">
                    <span class="px-3 py-1 rounded-md bg-[#CCFF00] text-[#09090B] text-xs font-extrabold">4 Peran</span>
                    <span class="text-sm font-bold text-[#09090B]">Terhubung Dalam Satu Pipeline.</span>
                </div>
                <p class="mt-3 text-xs sm:text-sm text-slate-500 leading-relaxed max-w-md">
                    Kaprog mengatur standar tiap jurusan via Dynamic Rule Engine, murid mengunggah lewat Chunked Upload tahan putus koneksi, dan penguji memverifikasi kelayakan sidang lewat Kartu QR Code.
                </p>
                <a href="{{ auth()->check() ? route('examiner.index') : route('login') }}"
                   class="mt-6 inline-flex items-center justify-between gap-6 w-full sm:w-80 px-5 py-3 rounded-full border border-slate-300 text-xs font-bold hover:border-[#09090B] hover:bg-[#09090B] hover:text-[#CCFF00] transition">
                    <span>Masuk Ke Dasbor Kolaborasi</span>
                    <x-icon name="arrow-up-right" class="w-4 h-4" />
                </a>
            </div>
        </div>
    </section>

    {{-- WHITE SECTION 3: REVISION & TAG PILLS + LIME RING VISUAL --}}
    <section id="revisions" class="scroll-mt-20 py-16 bg-white">
        <div class="max-w-6xl mx-auto px-5 sm:px-8 grid md:grid-cols-12 gap-10 items-center">
            <div class="md:col-span-6">
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight leading-tight">
                    Looking To<br>Submit &amp; Revise.
                </h2>
                <p class="mt-3 text-xs sm:text-sm text-slate-500 leading-relaxed max-w-sm">
                    Catat bukti tangkapan layar Before-After dan tarik potongan kode Git Diff otomatis menjadi laporan revisi PDF &amp; DOCX siap cetak.
                </p>
                <div class="mt-6 flex flex-wrap gap-2.5 max-w-md">
                    <span class="px-4 py-2 rounded-full border border-slate-300 text-xs font-semibold">RPL Web &amp; Mobile</span>
                    <span class="px-4 py-2 rounded-full border border-slate-300 text-xs font-semibold">TKJ Network</span>
                    <span class="px-4 py-2 rounded-full border border-slate-300 text-xs font-semibold">DKV Motion</span>
                    <span class="px-4 py-2 rounded-full border border-slate-300 text-xs font-semibold">Before-After Diff</span>
                    <span class="px-4 py-2 rounded-full border border-slate-300 text-xs font-semibold">DOCX &amp; PDF Report</span>
                    <span class="px-4 py-2 rounded-full border border-slate-300 text-xs font-semibold">QR Readiness Card</span>
                </div>
            </div>

            <div class="md:col-span-6 flex justify-center">
                <div class="relative pb-20 sm:pb-14 sm:pr-8">
                    <div class="w-64 h-64 sm:w-72 sm:h-72 rounded-full border-[10px] border-[#CCFF00] bg-gradient-to-br from-[#07133B] to-[#0E2EA8] flex flex-col items-center justify-start pt-10 sm:pt-12 px-6 text-white shadow-xl">
                        <div class="text-center">
                            <div class="text-xs uppercase tracking-widest text-[#CCFF00] font-bold">SKL Readiness</div>
                            <div class="mt-1 text-4xl font-black tabular-nums">100%</div>
                            <div class="mt-1 text-[11px] text-slate-300">Verified &amp; SHA-256 Signed</div>
                        </div>
                    </div>

                    {{-- Floating Status Card positioned cleanly below the upper circle text --}}
                    <div class="absolute bottom-0 right-0 w-52 rounded-2xl bg-white shadow-2xl border border-slate-100 overflow-hidden">
                        <div class="bg-[#09090B] text-white px-3.5 py-2 text-[10px] font-extrabold tracking-wider uppercase flex items-center justify-between">
                            <span>PIPELINE PASS</span>
                            <span class="inline-flex items-center gap-1.5 text-[#CCFF00]">
                                <span class="h-2 w-2 rounded-full bg-[#CCFF00]"></span>
                                <span>LIVE</span>
                            </span>
                        </div>
                        <div class="p-3 space-y-2 text-[10px] font-bold text-[#09090B]">
                            <div class="flex items-center justify-between gap-2 bg-[#CCFF00] px-2.5 py-1 rounded-md">
                                <span>FFprobe</span>
                                <span>720p + Audio</span>
                            </div>
                            <div class="flex items-center justify-between gap-2 bg-[#CCFF00]/70 px-2.5 py-1 rounded-md">
                                <span>Git Diff</span>
                                <span>Auto DOCX</span>
                            </div>
                            <div class="flex items-center justify-between gap-2 bg-[#CCFF00]/45 px-2.5 py-1 rounded-md">
                                <span>ZIP Hash</span>
                                <span>SHA-256</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- WIDE ELECTRIC LIME CTA BANNER --}}
    <section class="py-10 bg-white">
        <div class="max-w-6xl mx-auto px-5 sm:px-8">
            <a href="{{ auth()->check() ? route('projects.index') : route('login') }}"
               class="rounded-[24px] bg-[#CCFF00] text-[#09090B] px-7 sm:px-10 py-8 flex flex-col sm:flex-row sm:items-center justify-between gap-6 group hover:brightness-95 transition">
                <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight leading-tight">
                    Let's Validate<br>Your SKL Artifacts
                </h2>
                <p class="text-xs text-[#09090B]/80 max-w-[230px] leading-relaxed">
                    <strong class="block text-[#09090B] mb-0.5">Siap Pakai Sekarang</strong>
                    Masuk sebagai Murid RPL/TKJ, Penguji Sidang, atau Kaprog dengan 1-klik akun demo.
                </p>
                <div class="h-14 w-14 rounded-2xl border border-[#09090B]/40 flex items-center justify-center group-hover:bg-[#09090B] group-hover:text-[#CCFF00] transition shrink-0">
                    <x-icon name="arrow-up-right" class="w-5 h-5" />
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
                <p class="mt-2 text-slate-500 max-w-xs leading-relaxed">
                    SKL-Validator: Platform validasi otomatis multi-artefak, pelacak revisi Git Diff, dan pengarsipan SHA-256 untuk jurusan IT.
                </p>
            </div>
            <div class="sm:col-span-2 space-y-2 text-slate-600">
                <div class="font-bold text-[#09090B]">Platform</div>
                <a href="{{ route('login') }}" class="block hover:text-[#09090B]">Masuk Akun</a>
                <a href="{{ route('projects.index') }}" class="block hover:text-[#09090B]">Workspace Murid</a>
                <a href="{{ route('examiner.index') }}" class="block hover:text-[#09090B]">Panel Penguji</a>
            </div>
            <div class="sm:col-span-3 space-y-2 text-slate-600">
                <div class="font-bold text-[#09090B]">Modul</div>
                <a href="#simulator" class="block hover:text-[#09090B]">Linter Simulator</a>
                <a href="{{ route('rules.index') }}" class="block hover:text-[#09090B]">Dynamic Rule Engine</a>
                <a href="#revisions" class="block hover:text-[#09090B]">DOCX/PDF Revisi</a>
            </div>
            <div class="sm:col-span-2 space-y-2 text-slate-600">
                <div class="font-bold text-[#09090B]">Standar</div>
                <span class="block">FFprobe 720p+</span>
                <span class="block">Chunked 2-5 MB</span>
                <span class="block">SHA-256 ZIP</span>
            </div>
        </div>
    </footer>

    <script>
        (function () {
            const tabs = document.querySelectorAll('.dept-tab');
            const deptSelect = document.getElementById('sim-dept');
            const durInput = document.getElementById('sim-duration');
            const durVal = document.getElementById('sim-dur-val');
            const audioCheckbox = document.getElementById('sim-audio');
            const audioLabel = document.getElementById('sim-audio-label');
            const runBtn = document.getElementById('sim-run-btn');

            function syncTab(deptCode) {
                tabs.forEach((t) => {
                    const active = t.dataset.dept === deptCode;
                    t.classList.toggle('bg-[#09090B]', active);
                    t.classList.toggle('text-white', active);
                    t.classList.toggle('bg-white', !active);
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
                audioLabel.textContent = audioCheckbox.checked ? 'Audio AAC Aktif' : 'Tanpa Trek Audio (Bisu)';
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
                    document.getElementById('sim-score').textContent = data.score ?? 0;
                    document.getElementById('sim-verdict').textContent = data.verdict ?? 'SELESAI';
                    document.getElementById('sim-naming').textContent = data.naming_preview ?? '';

                    const checkIcon = '<svg class="w-3.5 h-3.5 text-emerald-600 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg>';
                    const crossIcon = '<svg class="w-3.5 h-3.5 text-red-600 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6L6 18"/><path d="M6 6l12 12"/></svg>';

                    const checksBox = document.getElementById('sim-checks');
                    checksBox.innerHTML = (data.checks || []).map((c) => (
                        `<div class="flex items-start gap-2">
                            ${c.ok ? checkIcon : crossIcon}
                            <span>${c.label}</span>
                        </div>`
                    )).join('');
                } catch (err) {
                    console.error(err);
                } finally {
                    runBtn.innerHTML = '<span>Jalankan Simulasi Linter</span><svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7"/><path d="M7 7h10v10"/></svg>';
                    runBtn.disabled = false;
                }
            }

            runBtn?.addEventListener('click', runSimulation);
        })();
    </script>
</body>
</html>
