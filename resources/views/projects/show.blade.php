@extends('layouts.app')

@section('title', $project->title.' — Validator Workspace')

@section('content')
{{-- Top Dark Navy Summary Banner --}}
<div class="rounded-[28px] bg-gradient-to-r from-[#040B24] via-[#07133B] to-[#0E2EA8] text-white p-6 sm:p-8 shadow-xl mb-6">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="px-3 py-1 rounded-full bg-[#CCFF00] text-[#09090B] text-[11px] font-extrabold">{{ $project->rule->department_code }} · {{ $project->rule->department_name }}</span>
                <span class="px-3 py-1 rounded-full bg-white/10 text-xs font-mono">{{ $project->verification_token }}</span>
                <span class="px-3 py-1 rounded-full bg-white/10 text-xs font-bold uppercase">{{ str_replace('_', ' ', $project->status) }}</span>
            </div>
            <h1 class="mt-3 text-2xl sm:text-3xl font-extrabold tracking-tight">{{ $project->title }}</h1>
            <p class="mt-1 text-xs text-slate-300 break-words">
                Murid: <strong class="text-white">{{ $project->user->name }}</strong> ({{ $project->user->nisn ?: 'NISN belum diisi' }}) ·
                Pola Nama Baku: <code class="text-[#CCFF00] break-all">{{ $project->rule->formatBaseFilename($project->user, $project) }}</code>
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <div class="rounded-2xl bg-white/10 border border-white/15 px-5 py-3 text-center cursor-help"
                 data-tip-title="Skor Kesiapan Sidang (0–100)"
                 data-tip="Dihitung otomatis dari: Link Live OK (20), GitHub & README (25), File lolos Linter (40), Revisi beres + ZIP siap (15).">
                <div class="text-3xl font-black text-[#CCFF00] tabular-nums">{{ $project->readiness_score }}<span class="text-sm text-white/70">/100</span></div>
                <div class="text-[10px] uppercase tracking-wider text-slate-300 font-bold">Readiness Score</div>
            </div>
            <a href="{{ route('revisions.index', $project) }}"
               data-tip-title="Halaman Revisi & Kode"
               data-tip="Upload foto Before-After, tarik potongan kode dari GitHub, dan download laporan revisi PDF/Word."
               class="px-4 py-2.5 rounded-full border border-white/30 text-xs font-bold hover:bg-white/10 transition">
                Revisi &amp; Git Diff ({{ $project->revisionTickets->count() }})
            </a>
            <a href="{{ route('projects.card', $project) }}"
               data-tip-title="Kartu Kelayakan Sidang"
               data-tip="Lihat kartu digital dengan QR Code untuk bukti ke penguji saat sidang."
               class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full bg-[#CCFF00] text-[#09090B] text-xs font-extrabold hover:brightness-95 transition">
                <span>Kartu Sidang QR</span>
                <x-icon name="arrow-up-right" class="w-3.5 h-3.5" />
            </a>
        </div>
    </div>
</div>

<div class="grid lg:grid-cols-12 gap-6 items-start">
    {{-- LEFT COLUMN: Health Check + Chunked Uploader + Artifacts --}}
    <div class="lg:col-span-8 space-y-6">
        {{-- 1. Automated Live-URL & GitHub Health Check --}}
        <div class="rounded-[24px] bg-white border border-slate-200 p-6 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <div>
                    <h2 class="text-base font-extrabold">1. Automated Live-URL &amp; GitHub Health Check</h2>
                    <p class="text-xs text-slate-500">Memastikan Live Demo merespons HTTP 200 OK &amp; repo GitHub publik memiliki README.md.</p>
                </div>
                <form method="POST" action="{{ route('projects.health-check', $project) }}">
                    @csrf
                    <button type="submit"
                            data-tip-title="Tes Link Web & GitHub"
                            data-tip="Klik untuk mengecek otomatis apakah web demo kamu bisa dibuka (HTTP 200) dan repo GitHub punya README.md."
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#09090B] text-[#CCFF00] text-xs font-extrabold hover:opacity-90 cursor-pointer">
                        <span>Jalankan Health Check</span>
                        <x-icon name="refresh" class="w-3.5 h-3.5" />
                    </button>
                </form>
            </div>

            <form method="POST" action="{{ route('projects.update', $project) }}" class="grid sm:grid-cols-2 gap-3 mb-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="title" value="{{ $project->title }}">
                <input type="hidden" name="description" value="{{ $project->description }}">
                <label class="block rounded-xl border border-slate-200 px-3.5 py-2">
                    <span class="block text-[10px] font-bold uppercase text-slate-400">GitHub Repo URL</span>
                    <input type="url" name="repo_url" value="{{ $project->repo_url }}" placeholder="https://github.com/user/repo"
                           class="w-full text-xs font-medium focus:outline-none mt-0.5">
                </label>
                <label class="block rounded-xl border border-slate-200 px-3.5 py-2">
                    <span class="block text-[10px] font-bold uppercase text-slate-400">Live Demo URL</span>
                    <input type="url" name="live_url" value="{{ $project->live_url }}" placeholder="https://app.example.com"
                           class="w-full text-xs font-medium focus:outline-none mt-0.5">
                </label>
                <div class="sm:col-span-2 flex justify-end">
                    <button type="submit" class="text-xs font-bold px-4 py-1.5 rounded-full border border-slate-300 hover:bg-slate-50 cursor-pointer">
                        Simpan URL Proyek
                    </button>
                </div>
            </form>

            <div class="grid sm:grid-cols-2 gap-3 text-xs">
                <div class="rounded-xl bg-[#F6F8FB] p-3.5 border border-slate-100">
                    <div class="text-[10px] uppercase font-bold text-slate-400">Live Demo Status</div>
                    <div class="mt-1 font-extrabold {{ $project->live_url_status === 200 ? 'text-emerald-600' : 'text-slate-700' }}">
                        {{ $project->live_url_status ? "HTTP {$project->live_url_status} ({$project->live_url_latency_ms} ms)" : 'Belum dicek' }}
                    </div>
                </div>
                <div class="rounded-xl bg-[#F6F8FB] p-3.5 border border-slate-100">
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
            </div>
        </div>

        {{-- 2. Chunked Upload & Resume (2MB Chunks) --}}
        <div class="rounded-[24px] bg-white border border-slate-200 p-6 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <div>
                    <h2 class="text-base font-extrabold">2. Chunked Upload &amp; Resume (Hemat RAM)</h2>
                    <p class="text-xs text-slate-500">File dipotong per 2 MB di browser dan diproses server-side oleh Queue Linter.</p>
                </div>
                <span class="px-3 py-1 rounded-full bg-[#CCFF00] text-[#09090B] text-[10px] font-extrabold">2 MB / Chunk</span>
            </div>

            <div class="grid sm:grid-cols-2 gap-3 mb-4">
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Jenis Artefak</label>
                    <select id="chunk-type" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-xs font-semibold">
                        @foreach($artifactLabels as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Pilih Berkas (MP4, PDF, ZIP, PNG/JPG)</label>
                    <input id="chunk-file" type="file" class="w-full text-xs file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-[#09090B] file:text-[#CCFF00] cursor-pointer">
                </div>
            </div>

            <div id="chunk-progress-box" class="hidden mb-4 rounded-2xl bg-[#07133B] text-white p-4">
                <div class="flex items-center justify-between text-xs font-bold mb-2">
                    <span id="chunk-status-text">Mengunggah potongan...</span>
                    <span id="chunk-percent" class="text-[#CCFF00] tabular-nums">0%</span>
                </div>
                <div class="w-full h-2.5 rounded-full bg-white/15 overflow-hidden">
                    <div id="chunk-bar" class="h-full bg-[#CCFF00] transition-all duration-200" style="width: 0%"></div>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <button id="chunk-start-btn" type="button"
                        data-tip-title="Upload Potongan per 2 MB"
                        data-tip="File akan dipecah kecil-kecil agar upload aman di internet lambat, lalu langsung diganti namanya dan dicek otomatis."
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#09090B] text-[#CCFF00] text-xs font-extrabold hover:opacity-90 cursor-pointer">
                    <span>Mulai Chunked Upload &amp; Linting</span>
                    <x-icon name="arrow-up-right" class="w-3.5 h-3.5" />
                </button>
                <button id="chunk-pause-btn" type="button" class="hidden px-4 py-2 rounded-full border border-slate-300 text-xs font-bold cursor-pointer">
                    Jeda / Resume
                </button>
            </div>
        </div>

        {{-- 3. Uploaded Artifacts & Linter Diagnostics --}}
        <div class="rounded-[24px] bg-white border border-slate-200 p-6 shadow-sm">
            <h2 class="text-base font-extrabold mb-4">3. Hasil Validasi Artefak &amp; Auto-Rename</h2>
            <div class="space-y-3">
                @forelse($project->artifacts as $artifact)
                    <div class="rounded-2xl border border-slate-200 p-4">
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase
                                        {{ $artifact->linter_status === 'passed' ? 'bg-[#CCFF00] text-[#09090B]' : ($artifact->linter_status === 'failed' ? 'bg-red-100 text-red-700' : 'bg-slate-100 text-slate-700') }}">
                                        {{ $artifact->linter_status }}
                                    </span>
                                    <span class="text-[11px] font-bold uppercase text-slate-500">{{ $artifact->type }}</span>
                                    <span class="text-[11px] text-slate-400">{{ $artifact->human_size }}</span>
                                </div>
                                <div class="mt-1.5 text-xs font-bold font-mono text-[#09090B] break-all">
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
                                            class="px-3 py-1 rounded-full border border-slate-300 text-[11px] font-bold hover:bg-slate-50 cursor-pointer">
                                        Re-Lint
                                    </button>
                                </form>
                                <a href="{{ route('projects.artifacts.download', [$project, $artifact]) }}" class="px-3 py-1 rounded-full border border-slate-300 text-[11px] font-bold hover:bg-slate-50">
                                    Unduh
                                </a>
                                <form method="POST" action="{{ route('projects.artifacts.destroy', [$project, $artifact]) }}" onsubmit="return confirm('Hapus artefak ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1 rounded-full border border-red-200 text-red-600 text-[11px] font-bold hover:bg-red-50 cursor-pointer">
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
                            <div class="mt-2.5 flex flex-wrap gap-1.5 text-[10px] font-semibold">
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
                            <div class="mt-2 text-[10px] font-mono text-slate-400 truncate">
                                SHA-256: {{ $artifact->sha256_hash }}
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="text-xs text-slate-500">Belum ada artefak diunggah. Gunakan Chunked Upload di atas untuk mengunggah video demo, manual PDF, atau arsip kode.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- RIGHT COLUMN: Rule Checklist + One-Click ZIP Bundler + Pipeline Log --}}
    <div class="lg:col-span-4 space-y-6">
        {{-- One-Click ZIP Archiver & SHA-256 Manifest --}}
        <div class="rounded-[24px] bg-[#CCFF00] text-[#09090B] p-6 shadow-sm">
            <span class="text-[10px] font-extrabold uppercase tracking-wider">One-Click Bundler</span>
            <h2 class="mt-1 text-xl font-extrabold">ZIP Archiver &amp; SHA-256</h2>
            <p class="mt-1 text-xs text-[#09090B]/80">
                Mengemas seluruh artefak baku, laporan revisi PDF, dan <code class="font-bold">manifest.json</code> ke dalam 1 arsip ZIP terverifikasi.
            </p>

            <form method="POST" action="{{ route('projects.bundle', $project) }}" class="mt-4">
                @csrf
                <button type="submit"
                        data-tip-title="Bungkus Semua File Jadi 1 ZIP"
                        data-tip="Menggabungkan seluruh file yang sudah rapi namanya + laporan revisi PDF + manifest SHA-256 ke 1 file ZIP siap kumpul."
                        class="w-full inline-flex items-center justify-center gap-2 rounded-full bg-[#09090B] text-[#CCFF00] py-3 text-xs font-extrabold hover:opacity-90 cursor-pointer">
                    <span>Generate ZIP Bundle + Manifest</span>
                    <x-icon name="arrow-up-right" class="w-3.5 h-3.5" />
                </button>
            </form>

            @if($project->bundle_path)
                <div class="mt-4 rounded-2xl bg-white/85 p-4 text-xs space-y-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-extrabold text-[#09090B]">Bundle Siap</span>
                        <span class="px-2 py-0.5 rounded-full bg-[#09090B] text-[#CCFF00] text-[10px] font-bold">ZIP + SHA-256</span>
                    </div>
                    <div class="font-mono text-[11px] text-slate-600 truncate" title="{{ basename($project->bundle_path) }}">
                        {{ basename($project->bundle_path) }}
                    </div>
                    <div class="flex items-center justify-between gap-2 text-[10px] font-mono text-slate-500">
                        <span class="truncate">Hash: {{ substr($project->bundle_sha256, 0, 10) }}...{{ substr($project->bundle_sha256, -6) }}</span>
                        <button type="button"
                                onclick="navigator.clipboard.writeText('{{ $project->bundle_sha256 }}'); this.textContent='Tersalin';"
                                class="shrink-0 font-sans font-bold text-[#09090B] underline cursor-pointer">
                            Salin
                        </button>
                    </div>
                    <a href="{{ route('projects.bundle.download', $project) }}"
                       class="inline-flex items-center justify-center gap-2 w-full rounded-full bg-[#09090B] text-[#CCFF00] px-4 py-2.5 text-xs font-extrabold hover:opacity-90 transition">
                        <span>Unduh ZIP Bundle</span>
                        <x-icon name="arrow-down" class="w-3.5 h-3.5 shrink-0" />
                    </a>
                </div>
            @endif
        </div>

        {{-- Required Artifacts Rubric --}}
        <div class="rounded-[24px] bg-white border border-slate-200 p-6 shadow-sm">
            <h3 class="text-sm font-extrabold mb-3">Syarat Rubrik {{ $project->rule->department_code }}</h3>
            <ul class="space-y-2 text-xs">
                @foreach($project->rule->required_artifacts as $reqType)
                    @php
                        $done = $project->artifacts->where('type', $reqType)->where('linter_status', 'passed')->isNotEmpty();
                    @endphp
                    <li class="flex items-center justify-between gap-2 rounded-xl bg-[#F6F8FB] px-3 py-2">
                        <span class="font-semibold">{{ $artifactLabels[$reqType] ?? $reqType }}</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ $done ? 'bg-[#CCFF00] text-[#09090B]' : 'bg-slate-200 text-slate-600' }}">
                            {{ $done ? 'OK' : 'WAJIB' }}
                        </span>
                    </li>
                @endforeach
            </ul>
            <div class="mt-3 text-[11px] text-slate-500 space-y-1">
                <div>• Durasi Video: {{ $project->rule->min_video_sec }}–{{ $project->rule->max_video_sec }} detik</div>
                <div>• Resolusi Min: {{ $project->rule->min_resolution_height }}p · Max: {{ $project->rule->max_video_mb }} MB</div>
                <div>• Audio Wajib: {{ $project->rule->require_audio_track ? 'Ya (Anti Video Bisu)' : 'Opsional' }}</div>
            </div>
        </div>

        {{-- Async Pipeline Execution Log --}}
        <div class="rounded-[24px] bg-[#09090B] text-white p-6 shadow-sm">
            <h3 class="text-sm font-extrabold text-[#CCFF00] mb-3">Pipeline Execution Log</h3>
            <div class="space-y-2.5 max-h-72 overflow-y-auto pr-1 text-[11px]">
                @forelse(array_reverse($project->pipeline_log ?? []) as $entry)
                    <div class="border-l-2 {{ ($entry['status'] ?? '') === 'passed' ? 'border-[#CCFF00]' : 'border-amber-400' }} pl-3 py-0.5 min-w-0">
                        <div class="font-mono text-[10px] text-slate-400 uppercase">{{ $entry['stage'] ?? 'job' }} · {{ $entry['status'] ?? '' }}</div>
                        <div class="text-slate-100 break-words">{{ $entry['message'] ?? '' }}</div>
                    </div>
                @empty
                    <div class="text-slate-400">Belum ada aktivitas pipeline.</div>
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
        const typeSelect = document.getElementById('chunk-type');
        const progressBox = document.getElementById('chunk-progress-box');
        const statusText = document.getElementById('chunk-status-text');
        const percentText = document.getElementById('chunk-percent');
        const bar = document.getElementById('chunk-bar');
        const csrf = document.querySelector('meta[name="csrf-token"]').content;

        const CHUNK_SIZE = 2 * 1024 * 1024; // 2 MB
        let paused = false;
        let currentState = null;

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
