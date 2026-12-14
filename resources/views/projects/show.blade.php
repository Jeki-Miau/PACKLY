@extends('layouts.app')

@section('title', $project->title.' — Validator Workspace')

@section('content')
@php
    $score = (int) $project->readiness_score;
    $gaugeCirc = round(2 * M_PI * 40, 2);
    $gaugeOffset = round($gaugeCirc * (1 - $score / 100), 2);
    $healthOk = $project->live_url_status === 200 || !empty($project->github_meta['has_readme']);
    $artifactsOk = $project->artifacts->where('linter_status', 'passed')->isNotEmpty();
    $revisionsOk = $project->revisionTickets->where('is_resolved', false)->isEmpty();
    $bundleOk = !empty($project->bundle_path);
@endphp

{{-- Top Dark Navy Summary Banner with Grid, Aurora & Circular Readiness Gauge --}}
<div data-reveal class="relative overflow-hidden rounded-[28px] bg-gradient-to-r from-[#040B24] via-[#07133B] to-[#0E2EA8] text-white p-6 sm:p-8 shadow-[0_24px_60px_rgba(4,11,36,0.28)] border border-white/10 mb-6">
    <div class="pointer-events-none absolute inset-0 bg-grid-navy opacity-60"></div>
    <div class="pointer-events-none absolute -top-20 right-10 w-64 h-64 rounded-full bg-[#CCFF00]/15 blur-3xl animate-aurora"></div>

    <div class="relative flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div class="min-w-0">
            <div class="flex flex-wrap items-center gap-2">
                <span class="px-3 py-1 rounded-full bg-[#CCFF00] text-[#09090B] text-[11px] font-extrabold">{{ $project->rule->department_code }} · {{ $project->rule->department_name }}</span>
                <span class="px-3 py-1 rounded-full bg-white/10 border border-white/15 text-xs font-mono">{{ $project->verification_token }}</span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-xs font-extrabold uppercase">
                    <span class="h-2 w-2 rounded-full {{ $project->status === 'passed' ? 'bg-[#CCFF00]' : 'bg-amber-400' }}"></span>
                    {{ str_replace('_', ' ', $project->status) }}
                </span>
            </div>
            <h1 class="mt-3 text-2xl sm:text-3xl font-extrabold tracking-tight">{{ $project->title }}</h1>
            <p class="mt-1.5 text-xs text-slate-300 break-words">
                Murid: <strong class="text-white">{{ $project->user->name }}</strong> ({{ $project->user->nisn ?: 'NISN belum diisi' }}) ·
                Pola Nama Baku: <code class="px-2 py-0.5 rounded-md bg-black/30 text-[#CCFF00] break-all">{{ $project->rule->formatBaseFilename($project->user, $project) }}</code>
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <div class="rounded-2xl bg-white/[0.09] backdrop-blur-md border border-white/15 px-4 py-3 flex items-center gap-3.5 cursor-help"
                 data-tip-title="Skor Kesiapan Sidang (0–100)"
                 data-tip="Dihitung otomatis dari: Link Live OK (20), GitHub & README (25), File lolos Linter (40), Revisi beres + ZIP siap (15).">
                <div class="relative h-14 w-14 shrink-0">
                    <svg class="h-14 w-14 -rotate-90" viewBox="0 0 100 100" aria-hidden="true">
                        <circle cx="50" cy="50" r="40" fill="none" stroke="rgba(255,255,255,0.16)" stroke-width="10"/>
                        <circle class="skl-gauge-arc" cx="50" cy="50" r="40" fill="none" stroke="#CCFF00" stroke-width="10" stroke-linecap="round"
                                stroke-dasharray="{{ $gaugeCirc }}" stroke-dashoffset="{{ $gaugeOffset }}"/>
                    </svg>
                    <span class="absolute inset-0 flex items-center justify-center text-xs font-black text-[#CCFF00] tabular-nums">{{ $score }}%</span>
                </div>
                <div>
                    <div class="text-2xl font-black text-white tabular-nums leading-none" data-countup="{{ $score }}" data-count-suffix="/100">{{ $score }}/100</div>
                    <div class="mt-1 text-[10px] uppercase tracking-wider text-slate-300 font-bold">Readiness Score</div>
                </div>
            </div>
            <a href="{{ route('revisions.index', $project) }}"
               data-tip-title="Halaman Revisi & Kode"
               data-tip="Upload foto Before-After, tarik potongan kode dari GitHub, dan download laporan revisi PDF/Word."
               class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full bg-white/10 border border-white/25 text-xs font-bold hover:bg-white/20 active:scale-95 transition">
                <x-icon name="git-commit" class="w-3.5 h-3.5 text-[#CCFF00]" />
                <span>Revisi &amp; Git Diff ({{ $project->revisionTickets->count() }})</span>
            </a>
            <a href="{{ route('projects.card', $project) }}"
               data-tip-title="Kartu Kelayakan Sidang"
               data-tip="Lihat kartu digital dengan QR Code untuk bukti ke penguji saat sidang."
               class="btn-shimmer inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full bg-[#CCFF00] text-[#09090B] text-xs font-extrabold hover:brightness-95 active:scale-95 transition shadow-[0_10px_25px_rgba(204,255,0,0.28)]">
                <x-icon name="qr" class="w-3.5 h-3.5" />
                <span>Kartu Sidang QR</span>
                <x-icon name="arrow-up-right" class="w-3.5 h-3.5" />
            </a>
        </div>
    </div>

    {{-- 4-Step Pipeline Progress Strip --}}
    <div class="relative mt-6 pt-5 border-t border-white/10 grid grid-cols-2 sm:grid-cols-4 gap-2.5 text-[11px]">
        <div class="flex items-center gap-2 rounded-xl px-3 py-2 {{ $healthOk ? 'bg-[#CCFF00]/15 border border-[#CCFF00]/35 text-white' : 'bg-white/[0.05] border border-white/10 text-slate-300' }}">
            <span class="h-5 w-5 rounded-full {{ $healthOk ? 'bg-[#CCFF00] text-[#09090B]' : 'bg-white/15 text-white' }} flex items-center justify-center shrink-0">
                <x-icon name="{{ $healthOk ? 'check' : 'link' }}" class="w-3 h-3" />
            </span>
            <span class="font-bold truncate">1. Health Check</span>
        </div>
        <div class="flex items-center gap-2 rounded-xl px-3 py-2 {{ $artifactsOk ? 'bg-[#CCFF00]/15 border border-[#CCFF00]/35 text-white' : 'bg-white/[0.05] border border-white/10 text-slate-300' }}">
            <span class="h-5 w-5 rounded-full {{ $artifactsOk ? 'bg-[#CCFF00] text-[#09090B]' : 'bg-white/15 text-white' }} flex items-center justify-center shrink-0">
                <x-icon name="{{ $artifactsOk ? 'check' : 'upload' }}" class="w-3 h-3" />
            </span>
            <span class="font-bold truncate">2. Artefak Linter</span>
        </div>
        <div class="flex items-center gap-2 rounded-xl px-3 py-2 {{ $revisionsOk ? 'bg-[#CCFF00]/15 border border-[#CCFF00]/35 text-white' : 'bg-white/[0.05] border border-white/10 text-slate-300' }}">
            <span class="h-5 w-5 rounded-full {{ $revisionsOk ? 'bg-[#CCFF00] text-[#09090B]' : 'bg-white/15 text-white' }} flex items-center justify-center shrink-0">
                <x-icon name="{{ $revisionsOk ? 'check' : 'git-commit' }}" class="w-3 h-3" />
            </span>
            <span class="font-bold truncate">3. Revisi Beres</span>
        </div>
        <div class="flex items-center gap-2 rounded-xl px-3 py-2 {{ $bundleOk ? 'bg-[#CCFF00]/15 border border-[#CCFF00]/35 text-white' : 'bg-white/[0.05] border border-white/10 text-slate-300' }}">
            <span class="h-5 w-5 rounded-full {{ $bundleOk ? 'bg-[#CCFF00] text-[#09090B]' : 'bg-white/15 text-white' }} flex items-center justify-center shrink-0">
                <x-icon name="{{ $bundleOk ? 'check' : 'package' }}" class="w-3 h-3" />
            </span>
            <span class="font-bold truncate">4. Bundle ZIP</span>
        </div>
    </div>
</div>

<div class="grid lg:grid-cols-12 gap-6 items-start">
    {{-- LEFT COLUMN: Health Check + Chunked Uploader + Artifacts --}}
    <div class="lg:col-span-8 space-y-6">
        {{-- 1. Automated Live-URL & GitHub Health Check --}}
        <div data-reveal class="rounded-[24px] bg-white border border-slate-200/90 p-6 shadow-sm hover:shadow-md transition">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <div class="flex items-start gap-3">
                    <span class="h-9 w-9 rounded-xl bg-[#07133B] text-[#CCFF00] flex items-center justify-center shrink-0 mt-0.5">
                        <x-icon name="link" class="w-4 h-4" />
                    </span>
                    <div>
                        <h2 class="text-base font-extrabold">1. Automated Live-URL &amp; GitHub Health Check</h2>
                        <p class="text-xs text-slate-500">Memastikan Live Demo merespons HTTP 200 OK &amp; repo GitHub publik memiliki README.md.</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('projects.health-check', $project) }}">
                    @csrf
                    <button type="submit"
                            data-tip-title="Tes Link Web & GitHub"
                            data-tip="Klik untuk mengecek otomatis apakah web demo kamu bisa dibuka (HTTP 200) dan repo GitHub punya README.md."
                            class="btn-shimmer inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#09090B] text-[#CCFF00] text-xs font-extrabold hover:opacity-95 active:scale-95 transition cursor-pointer group">
                        <span>Jalankan Health Check</span>
                        <x-icon name="refresh" class="w-3.5 h-3.5 transition-transform duration-300 group-hover:rotate-180" />
                    </button>
                </form>
            </div>

            <form method="POST" action="{{ route('projects.update', $project) }}" class="grid sm:grid-cols-2 gap-3 mb-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="title" value="{{ $project->title }}">
                <input type="hidden" name="description" value="{{ $project->description }}">
                <label class="block rounded-2xl border border-slate-200 bg-slate-50/60 px-3.5 py-2.5 focus-within:bg-white focus-within:border-[#09090B] focus-within:ring-4 focus-within:ring-[#CCFF00]/30 transition">
                    <span class="block text-[10px] font-bold uppercase text-slate-400">GitHub Repo URL</span>
                    <input type="url" name="repo_url" value="{{ $project->repo_url }}" placeholder="https://github.com/user/repo"
                           class="w-full text-xs font-semibold focus:outline-none mt-0.5 bg-transparent">
                </label>
                <label class="block rounded-2xl border border-slate-200 bg-slate-50/60 px-3.5 py-2.5 focus-within:bg-white focus-within:border-[#09090B] focus-within:ring-4 focus-within:ring-[#CCFF00]/30 transition">
                    <span class="block text-[10px] font-bold uppercase text-slate-400">Live Demo URL</span>
                    <input type="url" name="live_url" value="{{ $project->live_url }}" placeholder="https://app.example.com"
                           class="w-full text-xs font-semibold focus:outline-none mt-0.5 bg-transparent">
                </label>
                <div class="sm:col-span-2 flex justify-end">
                    <button type="submit" class="text-xs font-bold px-4 py-1.5 rounded-full border border-slate-300 hover:border-[#09090B] hover:bg-slate-50 active:scale-95 transition cursor-pointer">
                        Simpan URL Proyek
                    </button>
                </div>
            </form>

            <div class="grid sm:grid-cols-2 gap-3 text-xs">
                <div class="rounded-2xl bg-[#F6F8FB] p-3.5 border border-slate-200/70 flex items-center justify-between gap-2">
                    <div>
                        <div class="text-[10px] uppercase font-bold text-slate-400">Live Demo Status</div>
                        <div class="mt-1 font-extrabold {{ $project->live_url_status === 200 ? 'text-emerald-600' : 'text-slate-700' }}">
                            {{ $project->live_url_status ? "HTTP {$project->live_url_status} ({$project->live_url_latency_ms} ms)" : 'Belum dicek' }}
                        </div>
                    </div>
                    <span class="h-8 w-8 rounded-full {{ $project->live_url_status === 200 ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200/80 text-slate-500' }} flex items-center justify-center shrink-0">
                        <x-icon name="{{ $project->live_url_status === 200 ? 'check' : 'activity' }}" class="w-4 h-4" />
                    </span>
                </div>
                <div class="rounded-2xl bg-[#F6F8FB] p-3.5 border border-slate-200/70 flex items-center justify-between gap-2">
                    <div>
                        <div class="text-[10px] uppercase font-bold text-slate-400">GitHub Repository</div>
                        @php $gh = $project->github_meta ?? []; @endphp
                        <div class="mt-1 font-extrabold {{ !empty($gh['is_public']) && !empty($gh['has_readme']) ? 'text-emerald-600' : 'text-slate-700' }}">
                            @if(!empty($gh))
                                {{ !empty($gh['is_public']) ? 'Public' : 'Private/Error' }} · {{ !empty($gh['has_readme']) ? 'README.md OK' : 'README Belum Ada' }}
                            @else
                                Belum dicek
                            @endif
                        </div>
                    </div>
                    <span class="h-8 w-8 rounded-full {{ !empty($gh['is_public']) && !empty($gh['has_readme']) ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200/80 text-slate-500' }} flex items-center justify-center shrink-0">
                        <x-icon name="{{ !empty($gh['is_public']) && !empty($gh['has_readme']) ? 'check' : 'git-commit' }}" class="w-4 h-4" />
                    </span>
                </div>
            </div>
        </div>

        {{-- 2. Chunked Upload & Resume (2MB Chunks) with Interactive Dropzone --}}
        <div data-reveal data-reveal-delay="60" class="rounded-[24px] bg-white border border-slate-200/90 p-6 shadow-sm hover:shadow-md transition">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <div class="flex items-start gap-3">
                    <span class="h-9 w-9 rounded-xl bg-[#CCFF00] text-[#09090B] flex items-center justify-center shrink-0 mt-0.5">
                        <x-icon name="upload" class="w-4 h-4" />
                    </span>
                    <div>
                        <h2 class="text-base font-extrabold">2. Chunked Upload &amp; Resume (Hemat RAM)</h2>
                        <p class="text-xs text-slate-500">Tarik &amp; lepas berkas atau klik pilih file — dipotong per 2 MB di browser lalu diproses Queue Linter.</p>
                    </div>
                </div>
                <span class="px-3 py-1 rounded-full bg-[#09090B] text-[#CCFF00] text-[10px] font-extrabold">2 MB / Chunk</span>
            </div>

            <div class="mb-4">
                <label class="block text-[11px] font-bold text-slate-600 mb-1.5">Jenis Artefak</label>
                <select id="chunk-type" class="w-full sm:w-80 rounded-xl border border-slate-300 bg-slate-50/70 px-3.5 py-2.5 text-xs font-bold focus:bg-white focus:outline-none focus:border-[#09090B] transition">
                    @foreach($artifactLabels as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Interactive Drag & Drop Zone --}}
            <label id="chunk-dropzone" for="chunk-file"
                   class="mb-4 flex flex-col items-center justify-center rounded-2xl border-2 border-dashed border-slate-300 bg-[#F6F8FB] hover:border-[#09090B] hover:bg-[#CCFF00]/10 px-6 py-7 text-center cursor-pointer transition duration-200">
                <span class="h-12 w-12 rounded-2xl bg-[#09090B] text-[#CCFF00] flex items-center justify-center mb-3 shadow-md">
                    <x-icon name="upload" class="w-5 h-5" />
                </span>
                <span class="text-xs sm:text-sm font-extrabold text-[#09090B]">Tarik &amp; lepas file di sini, atau klik untuk memilih</span>
                <span class="mt-1 text-[11px] text-slate-500">Mendukung MP4, PDF, ZIP, PNG/JPG · Otomatis dipecah per 2 MB</span>
                <input id="chunk-file" type="file" class="sr-only">
                <div id="chunk-file-pill" class="hidden mt-3 inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#09090B] text-white text-[11px] font-bold shadow">
                    <span class="h-2 w-2 rounded-full bg-[#CCFF00]"></span>
                    <span id="chunk-file-name" class="max-w-[240px] truncate"></span>
                    <span id="chunk-file-meta" class="text-[#CCFF00] font-mono text-[10px]"></span>
                </div>
            </label>

            <div id="chunk-progress-box" class="hidden mb-4 rounded-2xl bg-gradient-to-r from-[#040B24] to-[#0E2EA8] text-white p-4 shadow-lg border border-white/10">
                <div class="flex items-center justify-between text-xs font-bold mb-2">
                    <span id="chunk-status-text">Mengunggah potongan...</span>
                    <span id="chunk-percent" class="text-[#CCFF00] tabular-nums font-mono">0%</span>
                </div>
                <div class="w-full h-3 rounded-full bg-white/15 overflow-hidden">
                    <div id="chunk-bar" class="h-full bg-[#CCFF00] progress-striped transition-all duration-200 rounded-full" style="width: 0%"></div>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <button id="chunk-start-btn" type="button"
                        data-tip-title="Upload Potongan per 2 MB"
                        data-tip="File akan dipecah kecil-kecil agar upload aman di internet lambat, lalu langsung diganti namanya dan dicek otomatis."
                        class="btn-shimmer inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#09090B] text-[#CCFF00] text-xs font-extrabold hover:opacity-95 active:scale-95 transition cursor-pointer shadow-md">
                    <span>Mulai Chunked Upload &amp; Linting</span>
                    <x-icon name="arrow-up-right" class="w-3.5 h-3.5" />
                </button>
                <button id="chunk-pause-btn" type="button" class="hidden px-4 py-2 rounded-full border border-slate-300 text-xs font-bold hover:border-[#09090B] active:scale-95 transition cursor-pointer">
                    Jeda / Resume
                </button>
            </div>
        </div>

        {{-- 3. Uploaded Artifacts & Linter Diagnostics --}}
        <div data-reveal data-reveal-delay="100" class="rounded-[24px] bg-white border border-slate-200/90 p-6 shadow-sm">
            <div class="flex items-center justify-between gap-2 mb-4">
                <h2 class="text-base font-extrabold flex items-center gap-2">
                    <span class="h-8 w-8 rounded-xl bg-slate-100 text-[#09090B] inline-flex items-center justify-center">
                        <x-icon name="shield" class="w-4 h-4" />
                    </span>
                    <span>3. Hasil Validasi Artefak &amp; Auto-Rename</span>
                </h2>
                <span class="text-xs font-bold text-slate-400">{{ $project->artifacts->count() }} berkas</span>
            </div>
            <div class="space-y-3">
                @forelse($project->artifacts as $artifact)
                    <div class="rounded-2xl border border-slate-200 p-4 hover:border-[#09090B] hover:shadow-md transition duration-200 bg-white">
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase
                                        {{ $artifact->linter_status === 'passed' ? 'bg-[#CCFF00] text-[#09090B]' : ($artifact->linter_status === 'failed' ? 'bg-red-100 text-red-700' : 'bg-slate-100 text-slate-700') }}">
                                        <x-icon name="{{ $artifact->linter_status === 'passed' ? 'check' : ($artifact->linter_status === 'failed' ? 'x' : 'activity') }}" class="w-3 h-3" />
                                        {{ $artifact->linter_status }}
                                    </span>
                                    <span class="text-[11px] font-bold uppercase text-slate-500">{{ $artifact->type }}</span>
                                    <span class="px-2 py-0.5 rounded-md bg-slate-100 text-[10px] font-mono font-semibold text-slate-600">{{ $artifact->human_size }}</span>
                                </div>
                                <div class="mt-2 text-xs font-bold font-mono text-[#09090B] break-all">
                                    {{ $artifact->standardized_filename ?: $artifact->original_filename }}
                                </div>
                                <div class="text-[11px] text-slate-400">Asli: {{ $artifact->original_filename }}</div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 shrink-0">
                                <form method="POST" action="{{ route('projects.artifacts.recheck', [$project, $artifact]) }}">
                                    @csrf
                                    <button type="submit"
                                            data-tip-title="Periksa Ulang File Ini"
                                            data-tip="Jalankan pemeriksaan ukuran, durasi, dan suara video sekali lagi (berguna jika aturan Kaprog baru diubah)."
                                            class="px-3 py-1 rounded-full border border-slate-300 text-[11px] font-bold hover:border-[#09090B] hover:bg-slate-50 active:scale-95 transition cursor-pointer">
                                        Re-Lint
                                    </button>
                                </form>
                                <a href="{{ route('projects.artifacts.download', [$project, $artifact]) }}" class="px-3 py-1 rounded-full border border-slate-300 text-[11px] font-bold hover:border-[#09090B] hover:bg-slate-50 transition">
                                    Unduh
                                </a>
                                <form method="POST" action="{{ route('projects.artifacts.destroy', [$project, $artifact]) }}" onsubmit="return confirm('Hapus artefak ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1 rounded-full border border-red-200 text-red-600 text-[11px] font-bold hover:bg-red-50 active:scale-95 transition cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>

                        @if($artifact->linter_status === 'failed')
                            @php
                                $failedReasons = collect($artifact->linter_notes ?? [])->filter(fn ($n) => str_contains(strtoupper($n), 'GAGAL'));
                            @endphp
                            <div class="mt-3 rounded-xl bg-red-50 border border-red-200 px-3.5 py-2.5 text-xs text-red-900">
                                <div class="font-extrabold flex items-center gap-1.5 text-red-700">
                                    <x-icon name="x" class="w-3.5 h-3.5 shrink-0" />
                                    <span>Penyebab Gagal Validasi</span>
                                </div>
                                <p class="mt-1 text-[11px] leading-relaxed">
                                    {{ $failedReasons->isNotEmpty() ? $failedReasons->implode(' ') : 'Berkas belum memenuhi syarat rubrik jurusan. Periksa detail pengecekan di bawah lalu unggah ulang.' }}
                                </p>
                            </div>
                        @endif

                        @if($artifact->media_metadata)
                            @php $meta = $artifact->media_metadata; @endphp
                            <div class="mt-2.5 flex flex-wrap gap-1.5 text-[10px] font-bold">
                                @if(isset($meta['duration_sec']) && $meta['duration_sec'] !== null)
                                    <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700">Durasi: {{ $meta['duration_sec'] }}s (syarat {{ $project->rule->min_video_sec }}–{{ $project->rule->max_video_sec }}s)</span>
                                @endif
                                @if(isset($meta['height']) && $meta['height'])
                                    <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700">Resolusi: {{ $meta['width'] }}x{{ $meta['height'] }}</span>
                                @endif
                                @if(array_key_exists('has_audio', $meta) && $meta['has_audio'] !== null)
                                    <span class="px-2.5 py-0.5 rounded-full {{ $meta['has_audio'] ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
                                        Audio: {{ $meta['has_audio'] ? 'Aktif' : 'Tidak Ada' }}
                                    </span>
                                @endif
                            </div>
                        @endif

                        @if($artifact->linter_notes)
                            <ul class="mt-2.5 space-y-1.5 text-[11px] bg-[#F6F8FB] rounded-xl p-3">
                                @foreach($artifact->linter_notes as $note)
                                    @php
                                        $isFail = str_contains(strtoupper($note), 'GAGAL');
                                        $isWarn = str_contains(strtoupper($note), 'PERINGATAN');
                                    @endphp
                                    <li class="flex items-start gap-2 {{ $isFail ? 'text-red-700 font-semibold' : ($isWarn ? 'text-amber-700' : 'text-slate-600') }}">
                                        @if($isFail)
                                            <x-icon name="x" class="w-3.5 h-3.5 text-red-600 shrink-0 mt-0.5" />
                                        @else
                                            <x-icon name="check" class="w-3.5 h-3.5 text-emerald-600 shrink-0 mt-0.5" />
                                        @endif
                                        <span>{{ $note }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        @if($artifact->sha256_hash)
                            <div class="mt-2.5 flex items-center justify-between gap-2 text-[10px] font-mono text-slate-400">
                                <span class="truncate">SHA-256: {{ $artifact->sha256_hash }}</span>
                                <button type="button" data-copy="{{ $artifact->sha256_hash }}" data-copy-done="Tersalin!"
                                        class="shrink-0 font-sans font-bold text-slate-600 hover:text-[#09090B] px-2 py-0.5 rounded-md bg-slate-100 cursor-pointer transition">
                                    Salin Hash
                                </button>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50/50 p-8 text-center">
                        <p class="text-xs font-bold text-slate-600">Belum ada artefak diunggah.</p>
                        <p class="text-[11px] text-slate-400 mt-1">Gunakan Chunked Upload di atas untuk mengunggah video demo, manual PDF, atau arsip kode.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- RIGHT COLUMN: Rule Checklist + One-Click ZIP Bundler + Pipeline Log --}}
    <div class="lg:col-span-4 space-y-6">
        {{-- One-Click ZIP Archiver & SHA-256 Manifest --}}
        <div data-reveal="right" class="rounded-[24px] bg-[#CCFF00] bg-dots-lime text-[#09090B] p-6 shadow-[0_18px_40px_rgba(204,255,0,0.28)] border border-[#09090B]/10">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[#09090B] text-[#CCFF00] text-[10px] font-extrabold uppercase tracking-wider">
                <x-icon name="package" class="w-3 h-3" />
                <span>One-Click Bundler</span>
            </span>
            <h2 class="mt-2 text-xl font-extrabold">ZIP Archiver &amp; SHA-256</h2>
            <p class="mt-1 text-xs text-[#09090B]/80 leading-relaxed">
                Mengemas seluruh artefak baku, laporan revisi PDF, dan <code class="font-bold">manifest.json</code> ke dalam 1 arsip ZIP terverifikasi.
            </p>

            <form method="POST" action="{{ route('projects.bundle', $project) }}" class="mt-4">
                @csrf
                <button type="submit"
                        data-tip-title="Bungkus Semua File Jadi 1 ZIP"
                        data-tip="Menggabungkan seluruh file yang sudah rapi namanya + laporan revisi PDF + manifest SHA-256 ke 1 file ZIP siap kumpul."
                        class="btn-shimmer w-full inline-flex items-center justify-center gap-2 rounded-full bg-[#09090B] text-[#CCFF00] py-3 text-xs font-extrabold hover:opacity-95 active:scale-[0.98] transition cursor-pointer shadow-lg">
                    <span>Generate ZIP Bundle + Manifest</span>
                    <x-icon name="arrow-up-right" class="w-3.5 h-3.5" />
                </button>
            </form>

            @if($project->bundle_path)
                <div class="mt-4 rounded-2xl bg-white/95 backdrop-blur p-4 text-xs space-y-2.5 shadow-sm">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-extrabold text-[#09090B] inline-flex items-center gap-1.5">
                            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                            Bundle Siap
                        </span>
                        <span class="px-2 py-0.5 rounded-full bg-[#09090B] text-[#CCFF00] text-[10px] font-bold">ZIP + SHA-256</span>
                    </div>
                    <div class="font-mono text-[11px] text-slate-600 truncate" title="{{ basename($project->bundle_path) }}">
                        {{ basename($project->bundle_path) }}
                    </div>
                    <div class="flex items-center justify-between gap-2 text-[10px] font-mono text-slate-500 bg-slate-100 rounded-lg px-2.5 py-1.5">
                        <span class="truncate">Hash: {{ substr($project->bundle_sha256, 0, 10) }}...{{ substr($project->bundle_sha256, -6) }}</span>
                        <button type="button" data-copy="{{ $project->bundle_sha256 }}" data-copy-done="Tersalin"
                                class="shrink-0 font-sans font-extrabold text-[#09090B] underline cursor-pointer">
                            Salin
                        </button>
                    </div>
                    <a href="{{ route('projects.bundle.download', $project) }}"
                       class="btn-shimmer inline-flex items-center justify-center gap-2 w-full rounded-full bg-[#09090B] text-[#CCFF00] px-4 py-2.5 text-xs font-extrabold hover:opacity-95 active:scale-[0.98] transition">
                        <span>Unduh ZIP Bundle</span>
                        <x-icon name="arrow-down" class="w-3.5 h-3.5 shrink-0" />
                    </a>
                </div>
            @endif
        </div>

        {{-- Required Artifacts Rubric --}}
        <div data-reveal="right" data-reveal-delay="80" class="rounded-[24px] bg-white border border-slate-200/90 p-6 shadow-sm">
            <h3 class="text-sm font-extrabold mb-3 flex items-center gap-2">
                <x-icon name="sliders" class="w-4 h-4 text-[#0E2EA8]" />
                <span>Syarat Rubrik {{ $project->rule->department_code }}</span>
            </h3>
            <ul class="space-y-2 text-xs">
                @foreach($project->rule->required_artifacts as $reqType)
                    @php
                        $done = $project->artifacts->where('type', $reqType)->where('linter_status', 'passed')->isNotEmpty();
                    @endphp
                    <li class="flex items-center justify-between gap-2 rounded-xl bg-[#F6F8FB] border border-slate-100 px-3 py-2.5">
                        <span class="font-bold">{{ $artifactLabels[$reqType] ?? $reqType }}</span>
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold {{ $done ? 'bg-[#CCFF00] text-[#09090B]' : 'bg-slate-200 text-slate-600' }}">
                            @if($done)<x-icon name="check" class="w-3 h-3" />@endif
                            {{ $done ? 'OK' : 'WAJIB' }}
                        </span>
                    </li>
                @endforeach
            </ul>
            <div class="mt-3.5 pt-3 border-t border-slate-100 text-[11px] text-slate-500 space-y-1">
                <div>• Durasi Video: <strong class="text-slate-700">{{ $project->rule->min_video_sec }}–{{ $project->rule->max_video_sec }} detik</strong></div>
                <div>• Resolusi Min: <strong class="text-slate-700">{{ $project->rule->min_resolution_height }}p</strong> · Max: <strong class="text-slate-700">{{ $project->rule->max_video_mb }} MB</strong></div>
                <div>• Audio Wajib: <strong class="text-slate-700">{{ $project->rule->require_audio_track ? 'Ya (Anti Video Bisu)' : 'Opsional' }}</strong></div>
            </div>
        </div>

        {{-- Async Pipeline Execution Log (Terminal Style) --}}
        <div data-reveal="right" data-reveal-delay="140" class="rounded-[24px] bg-[#09090B] text-white p-6 shadow-xl border border-white/10">
            <div class="flex items-center justify-between mb-3 pb-2.5 border-b border-white/10">
                <h3 class="text-xs font-extrabold text-[#CCFF00] flex items-center gap-2 uppercase tracking-wider">
                    <x-icon name="terminal" class="w-4 h-4" />
                    <span>Pipeline Execution Log</span>
                </h3>
                <div class="flex items-center gap-1.5">
                    <span class="h-2.5 w-2.5 rounded-full bg-red-500/80"></span>
                    <span class="h-2.5 w-2.5 rounded-full bg-amber-400/80"></span>
                    <span class="h-2.5 w-2.5 rounded-full bg-[#CCFF00]"></span>
                </div>
            </div>
            <div class="space-y-2.5 max-h-72 overflow-y-auto pr-1 text-[11px]">
                @forelse(array_reverse($project->pipeline_log ?? []) as $entry)
                    <div class="border-l-2 {{ ($entry['status'] ?? '') === 'passed' ? 'border-[#CCFF00]' : 'border-amber-400' }} pl-3 py-0.5 min-w-0">
                        <div class="font-mono text-[10px] text-slate-400 uppercase">{{ $entry['stage'] ?? 'job' }} · {{ $entry['status'] ?? '' }}</div>
                        <div class="text-slate-100 break-words">{{ $entry['message'] ?? '' }}</div>
                    </div>
                @empty
                    <div class="text-slate-400 font-mono text-[11px]">$ waiting for pipeline events...</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        const startBtn = document.getElementById('chunk-start-btn');
        const pauseBtn = document.getElementById('chunk-pause-btn');
        const fileInput = document.getElementById('chunk-file');
        const dropzone = document.getElementById('chunk-dropzone');
        const filePill = document.getElementById('chunk-file-pill');
        const fileNameEl = document.getElementById('chunk-file-name');
        const fileMetaEl = document.getElementById('chunk-file-meta');
        const typeSelect = document.getElementById('chunk-type');
        const progressBox = document.getElementById('chunk-progress-box');
        const statusText = document.getElementById('chunk-status-text');
        const percentText = document.getElementById('chunk-percent');
        const bar = document.getElementById('chunk-bar');
        const csrf = document.querySelector('meta[name="csrf-token"]').content;

        const CHUNK_SIZE = 2 * 1024 * 1024; // 2 MB
        let paused = false;
        let currentState = null;

        function formatBytes(bytes) {
            if (!bytes) return '0 B';
            const units = ['B', 'KB', 'MB', 'GB'];
            const i = Math.min(units.length - 1, Math.floor(Math.log(bytes) / Math.log(1024)));
            return `${(bytes / Math.pow(1024, i)).toFixed(i > 1 ? 1 : 0)} ${units[i]}`;
        }

        function showSelectedFile(file) {
            if (!file || !filePill) return;
            const chunks = Math.max(1, Math.ceil(file.size / CHUNK_SIZE));
            fileNameEl.textContent = file.name;
            fileMetaEl.textContent = `${formatBytes(file.size)} · ${chunks} chunk`;
            filePill.classList.remove('hidden');
        }

        fileInput?.addEventListener('change', () => {
            if (fileInput.files[0]) showSelectedFile(fileInput.files[0]);
        });

        if (dropzone) {
            ['dragenter', 'dragover'].forEach((evt) => {
                dropzone.addEventListener(evt, (e) => {
                    e.preventDefault();
                    dropzone.classList.add('dropzone-active');
                });
            });
            ['dragleave', 'drop'].forEach((evt) => {
                dropzone.addEventListener(evt, (e) => {
                    e.preventDefault();
                    dropzone.classList.remove('dropzone-active');
                });
            });
            dropzone.addEventListener('drop', (e) => {
                const files = e.dataTransfer?.files;
                if (files && files.length && fileInput) {
                    fileInput.files = files;
                    showSelectedFile(files[0]);
                }
            });
        }

        pauseBtn?.addEventListener('click', () => {
            paused = !paused;
            pauseBtn.textContent = paused ? 'Lanjutkan Upload' : 'Jeda Upload';
            if (!paused && currentState) {
                uploadLoop();
            }
        });

        startBtn?.addEventListener('click', async () => {
            const file = fileInput.files[0];
            if (!file) {
                alert('Pilih berkas terlebih dahulu.');
                return;
            }

            const totalChunks = Math.max(1, Math.ceil(file.size / CHUNK_SIZE));
            progressBox.classList.remove('hidden');
            pauseBtn.classList.remove('hidden');
            startBtn.disabled = true;
            paused = false;

            statusText.textContent = 'Menginisialisasi sesi Chunked Upload...';

            const initRes = await fetch('{{ route('uploads.init', $project) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({
                    artifact_type: typeSelect.value,
                    original_filename: file.name,
                    mime_type: file.type || 'application/octet-stream',
                    total_size: file.size,
                    chunk_size: CHUNK_SIZE,
                    total_chunks: totalChunks,
                }),
            });

            if (!initRes.ok) {
                statusText.textContent = 'Gagal inisialisasi upload.';
                startBtn.disabled = false;
                return;
            }

            const initData = await initRes.json();
            currentState = {
                uuid: initData.upload_uuid,
                file,
                totalChunks,
                nextIndex: 0,
            };

            await uploadLoop();
        });

        async function uploadLoop() {
            const { uuid, file, totalChunks } = currentState;

            while (currentState.nextIndex < totalChunks) {
                if (paused) {
                    statusText.textContent = `Dijeda pada chunk ${currentState.nextIndex}/${totalChunks}`;
                    return;
                }

                const idx = currentState.nextIndex;
                const start = idx * CHUNK_SIZE;
                const end = Math.min(file.size, start + CHUNK_SIZE);
                const blob = file.slice(start, end);

                const form = new FormData();
                form.append('chunk_index', idx);
                form.append('chunk', blob, `${file.name}.part${idx}`);

                statusText.textContent = `Mengunggah chunk ${idx + 1} dari ${totalChunks}...`;

                const res = await fetch(`/api/uploads/${uuid}/chunk`, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: form,
                });

                if (!res.ok) {
                    statusText.textContent = `Koneksi terputus di chunk ${idx + 1}. Klik Resume untuk lanjut.`;
                    paused = true;
                    pauseBtn.textContent = 'Resume Upload';
                    return;
                }

                currentState.nextIndex++;
                const pct = Math.round((currentState.nextIndex / totalChunks) * 100);
                percentText.textContent = pct + '%';
                bar.style.width = pct + '%';
            }

            statusText.textContent = 'Merakit chunk & menjalankan Server-Side Linter...';
            const completeRes = await fetch(`/api/uploads/${uuid}/complete`, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
            });

            if (completeRes.ok) {
                statusText.textContent = 'Selesai! Memuat hasil validasi...';
                window.location.reload();
            } else {
                statusText.textContent = 'Gagal merakit file di server.';
                startBtn.disabled = false;
            }
        }
    })();
</script>
@endsection
