@extends('layouts.app')

@section('title', 'Proyek SKL — Packly')

@section('content')
@php
    $totalProjects = $projects->count();
    $passedProjects = $projects->where('status', 'passed')->count();
    $avgScore = $totalProjects > 0 ? round($projects->avg('readiness_score')) : 0;
@endphp

<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-5 mb-7" data-reveal>
    <div>
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#CCFF00] text-[#09090B] text-[10px] font-extrabold uppercase tracking-wider shadow-xs">
            <x-icon name="layers" class="w-3 h-3" />
            <span>Submission Hub</span>
        </span>
        <h1 class="mt-2.5 text-2xl sm:text-3xl font-extrabold tracking-tight">Daftar Proyek SKL / UKK</h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">Kelola validasi otomatis Live URL, GitHub README, Video Demo 720p+ Audio, dan Bundle ZIP SHA-256.</p>
    </div>

    {{-- Quick KPI Strip --}}
    <div class="grid grid-cols-3 gap-2.5 sm:gap-3 shrink-0">
        <div class="rounded-2xl bg-white border border-slate-200 px-4 py-3 shadow-xs">
            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Proyek</div>
            <div class="mt-0.5 text-xl font-black tabular-nums text-[#09090B]" data-countup="{{ $totalProjects }}">{{ $totalProjects }}</div>
        </div>
        <div class="rounded-2xl bg-white border border-slate-200 px-4 py-3 shadow-xs">
            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Layak Sidang</div>
            <div class="mt-0.5 text-xl font-black tabular-nums text-emerald-600" data-countup="{{ $passedProjects }}">{{ $passedProjects }}</div>
        </div>
        <div class="rounded-2xl bg-[#09090B] text-white px-4 py-3 shadow-xs">
            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Rata-rata Skor</div>
            <div class="mt-0.5 text-xl font-black tabular-nums text-[#CCFF00]" data-countup="{{ $avgScore }}" data-count-suffix="%">{{ $avgScore }}%</div>
        </div>
    </div>
</div>

<div class="grid lg:grid-cols-12 gap-6 items-start">
    {{-- Create New Project Form --}}
    <div data-reveal="left" class="lg:col-span-4 relative overflow-hidden rounded-[26px] bg-gradient-to-b from-[#040B24] via-[#07133B] to-[#0E2EA8] text-white p-6 shadow-[0_22px_50px_rgba(4,11,36,0.24)] border border-white/10">
        <div class="pointer-events-none absolute inset-0 bg-grid-navy opacity-55"></div>
        <div class="pointer-events-none absolute -top-12 -right-12 w-40 h-40 rounded-full bg-[#CCFF00]/15 blur-3xl animate-aurora"></div>

        <div class="relative">
            <div class="inline-flex items-center gap-2 text-[10px] font-extrabold uppercase tracking-widest text-[#CCFF00]">
                <x-icon name="sparkles" class="w-3.5 h-3.5" />
                <span>Mulai Validasi</span>
            </div>
            <h2 class="mt-1.5 text-lg font-extrabold">Buat Proyek SKL Baru</h2>
            <p class="text-xs text-slate-300 mt-1">Aturan validasi &amp; format nama otomatis mengikuti jurusan yang dipilih.</p>

            <form method="POST" action="{{ route('projects.store') }}" class="mt-5 space-y-3.5">
                @csrf
                <div>
                    <label class="block text-[11px] font-bold text-slate-200 mb-1">Jurusan / Rubrik</label>
                    <select name="rule_id" required class="w-full rounded-xl bg-white/10 border border-white/20 px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-[#CCFF00] transition">
                        @foreach($rules as $rule)
                            <option value="{{ $rule->id }}" class="text-[#09090B]" @selected(auth()->user()->department_code === $rule->department_code)>
                                {{ $rule->department_code }} — {{ $rule->department_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-200 mb-1">Judul Proyek</label>
                    <input type="text" name="title" required placeholder="Smart Canteen Cashless POS"
                           class="w-full rounded-xl bg-white/10 border border-white/20 px-3.5 py-2.5 text-xs text-white placeholder-slate-400 focus:outline-none focus:border-[#CCFF00] transition">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-200 mb-1">URL Repositori GitHub</label>
                    <input type="url" name="repo_url" placeholder="https://github.com/username/project"
                           class="w-full rounded-xl bg-white/10 border border-white/20 px-3.5 py-2.5 text-xs text-white placeholder-slate-400 focus:outline-none focus:border-[#CCFF00] transition">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-200 mb-1">URL Live Demo (Opsional)</label>
                    <input type="url" name="live_url" placeholder="https://demo.sekolah.sch.id"
                           class="w-full rounded-xl bg-white/10 border border-white/20 px-3.5 py-2.5 text-xs text-white placeholder-slate-400 focus:outline-none focus:border-[#CCFF00] transition">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-200 mb-1">Deskripsi Singkat</label>
                    <textarea name="description" rows="2" placeholder="Ringkasan fitur utama aplikasi..."
                              class="w-full rounded-xl bg-white/10 border border-white/20 px-3.5 py-2.5 text-xs text-white placeholder-slate-400 focus:outline-none focus:border-[#CCFF00] transition"></textarea>
                </div>
                <button type="submit"
                        data-tip-title="Buat Proyek Baru"
                        data-tip="Simpan data proyekmu dulu, setelah itu kamu bisa upload video/PDF dan cek link demo secara otomatis."
                        class="btn-shimmer w-full inline-flex items-center justify-center gap-2 rounded-full bg-[#CCFF00] text-[#09090B] py-3 text-xs font-extrabold hover:brightness-95 active:scale-[0.98] transition cursor-pointer shadow-[0_10px_25px_rgba(204,255,0,0.28)]">
                    <span>Buat &amp; Buka Validator</span>
                    <x-icon name="arrow-up-right" class="w-3.5 h-3.5" />
                </button>
            </form>
        </div>
    </div>

    {{-- Projects Grid --}}
    <div class="lg:col-span-8 space-y-4">
        @forelse($projects as $idx => $project)
            @php
                $score = (int) $project->readiness_score;
                $openRev = $project->revisionTickets->where('is_resolved', false)->count();
            @endphp
            <div data-reveal data-reveal-delay="{{ min(240, $idx * 60) }}" data-spotlight style="--spotlight-color: rgba(14, 46, 168, 0.08)"
                 class="rounded-[24px] bg-white border border-slate-200/90 p-6 shadow-sm hover:border-[#09090B] hover:shadow-xl hover:-translate-y-0.5 transition duration-300 group">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-full bg-[#07133B] text-[#CCFF00] text-[10px] font-extrabold">{{ $project->rule->department_code }}</span>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase
                                {{ $project->status === 'passed' ? 'bg-[#CCFF00] text-[#09090B]' : ($project->status === 'needs_revision' ? 'bg-amber-100 text-amber-900' : 'bg-slate-100 text-slate-700') }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $project->status === 'passed' ? 'bg-[#09090B]' : ($project->status === 'needs_revision' ? 'bg-amber-600' : 'bg-slate-500') }}"></span>
                                {{ str_replace('_', ' ', $project->status) }}
                            </span>
                            <span class="text-[11px] text-slate-400 font-mono">{{ $project->verification_token }}</span>
                        </div>
                        <h3 class="mt-2.5 text-lg font-extrabold text-[#09090B] group-hover:text-[#0E2EA8] transition">
                            <a href="{{ route('projects.show', $project) }}" class="hover:underline">{{ $project->title }}</a>
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Oleh <strong class="text-slate-700">{{ $project->user->name }}</strong> ({{ $project->user->nisn ?: 'Non-NISN' }})
                        </p>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="text-right">
                            <div class="text-2xl font-black tabular-nums text-[#09090B]">{{ $score }}<span class="text-xs font-semibold text-slate-400">/100</span></div>
                            <div class="text-[10px] uppercase tracking-wider text-slate-400 font-bold">Readiness Score</div>
                        </div>
                        <div class="relative h-12 w-12 shrink-0 hidden sm:block">
                            <svg class="h-12 w-12 -rotate-90" viewBox="0 0 48 48" aria-hidden="true">
                                <circle cx="24" cy="24" r="19" fill="none" stroke="#E2E8F0" stroke-width="5"/>
                                <circle cx="24" cy="24" r="19" fill="none" stroke="{{ $score >= 80 ? '#0E2EA8' : ($score >= 50 ? '#F59E0B' : '#94A3B8') }}" stroke-width="5" stroke-linecap="round"
                                        stroke-dasharray="{{ round(2 * M_PI * 19, 2) }}"
                                        stroke-dashoffset="{{ round(2 * M_PI * 19 * (1 - $score / 100), 2) }}"/>
                            </svg>
                            <span class="absolute inset-0 flex items-center justify-center text-[10px] font-black text-[#09090B]">{{ $score }}%</span>
                        </div>
                    </div>
                </div>

                <div class="mt-4 w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                    <div class="h-full rounded-full transition-all duration-700 {{ $score >= 80 ? 'bg-gradient-to-r from-[#0E2EA8] to-[#CCFF00]' : 'bg-[#0E2EA8]' }}"
                         style="width: {{ $score }}%"></div>
                </div>

                <div class="mt-4 flex flex-wrap items-center justify-between gap-3 pt-3.5 border-t border-slate-100 text-xs">
                    <div class="flex flex-wrap items-center gap-2 text-[11px]">
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 font-semibold">
                            <x-icon name="package" class="w-3 h-3 text-slate-500" />
                            <span>Artefak: <strong class="text-[#09090B]">{{ $project->artifacts->count() }}</strong></span>
                        </span>
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full {{ $openRev > 0 ? 'bg-amber-50 text-amber-800' : 'bg-slate-100 text-slate-600' }} font-semibold">
                            <x-icon name="git-commit" class="w-3 h-3" />
                            <span>Revisi Terbuka: <strong>{{ $openRev }}</strong></span>
                        </span>
                        @if($project->live_url_status)
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full {{ $project->live_url_status === 200 ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }} font-bold">
                                <x-icon name="link" class="w-3 h-3" />
                                <span>HTTP {{ $project->live_url_status }}</span>
                            </span>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('revisions.index', $project) }}"
                           data-tip-title="Catatan Revisi & GitHub"
                           data-tip="Lihat catatan perbaikan dari penguji, upload foto before-after, dan download laporan PDF/Word."
                           class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-full border border-slate-300 font-bold hover:border-[#09090B] hover:bg-slate-50 transition">
                            <x-icon name="git-commit" class="w-3.5 h-3.5" />
                            <span>Revisi &amp; Diff</span>
                        </a>
                        <a href="{{ route('projects.card', $project) }}"
                           data-tip-title="Kartu Sidang Digital"
                           data-tip="Cetak atau tampilkan kartu kelulusan validasi yang dilengkapi QR Code resmi."
                           class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-full border border-slate-300 font-bold hover:border-[#09090B] hover:bg-slate-50 transition">
                            <x-icon name="qr" class="w-3.5 h-3.5" />
                            <span>Kartu QR</span>
                        </a>
                        <a href="{{ route('projects.show', $project) }}"
                           data-tip-title="Buka Ruang Validasi"
                           data-tip="Masuk ke halaman pengecekan link, upload file per 2 MB, dan pembuatan arsip ZIP."
                           class="btn-shimmer inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-[#09090B] text-[#CCFF00] font-extrabold hover:opacity-95 active:scale-95 transition">
                            <span>Buka Validator</span>
                            <x-icon name="arrow-up-right" class="w-3.5 h-3.5" />
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div data-reveal="zoom" class="rounded-[26px] bg-white border-2 border-dashed border-slate-300 p-12 text-center">
                <div class="mx-auto h-14 w-14 rounded-2xl bg-[#CCFF00]/30 text-[#09090B] flex items-center justify-center mb-4">
                    <x-icon name="layers" class="w-7 h-7" />
                </div>
                <p class="text-base font-extrabold text-slate-800">Belum ada proyek SKL yang dibuat.</p>
                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">Gunakan formulir di sebelah kiri untuk membuat proyek SKL pertama Anda dan mulai validasi otomatis.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
