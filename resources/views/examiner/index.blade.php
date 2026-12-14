@extends('layouts.app')

@section('title', 'Panel Penguji — SKL-Validator')

@section('content')
@php
    $totalCount = $projects->count();
    $passedCount = $projects->where('status', 'passed')->count();
    $revCount = $projects->where('status', 'needs_revision')->count();
@endphp

<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 mb-6" data-reveal>
    <div>
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#CCFF00] text-[#09090B] text-[10px] font-extrabold uppercase tracking-wider shadow-xs">
            <x-icon name="award" class="w-3 h-3" />
            <span>Dasbor Verifikasi</span>
        </span>
        <h1 class="mt-2.5 text-2xl sm:text-3xl font-extrabold tracking-tight">Panel Penguji Sidang SKL</h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">Tinjau skor kesiapan otomatis, log linter audio/video, tiket revisi, dan terbitkan Kartu Kelayakan Sidang QR.</p>
    </div>

    <form method="GET" action="{{ route('examiner.index') }}" class="flex flex-wrap items-center gap-2 text-xs bg-white p-2 rounded-full border border-slate-200 shadow-xs">
        <select name="dept" class="rounded-full border border-slate-200 bg-slate-50 px-4 py-2 font-bold focus:outline-none focus:border-[#09090B]">
            <option value="">Semua Jurusan</option>
            @foreach($rules as $r)
                <option value="{{ $r->department_code }}" @selected($dept === $r->department_code)>{{ $r->department_code }}</option>
            @endforeach
        </select>
        <select name="status" class="rounded-full border border-slate-200 bg-slate-50 px-4 py-2 font-bold focus:outline-none focus:border-[#09090B]">
            <option value="">Semua Status</option>
            <option value="passed" @selected($status === 'passed')>Passed (Layak Sidang)</option>
            <option value="needs_revision" @selected($status === 'needs_revision')>Needs Revision</option>
            <option value="bundled" @selected($status === 'bundled')>Bundled</option>
            <option value="draft" @selected($status === 'draft')>Draft</option>
        </select>
        <button type="submit" class="btn-shimmer px-5 py-2 rounded-full bg-[#09090B] text-[#CCFF00] font-extrabold hover:opacity-95 active:scale-95 transition cursor-pointer">Filter</button>
    </form>
</div>

{{-- Examiner KPI Overview --}}
<div class="grid grid-cols-3 gap-3 sm:gap-4 mb-6" data-reveal data-reveal-delay="60">
    <div class="rounded-2xl bg-white border border-slate-200 p-4 shadow-xs">
        <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total Ditampilkan</div>
        <div class="mt-1 text-2xl font-black tabular-nums text-[#09090B]" data-countup="{{ $totalCount }}">{{ $totalCount }}</div>
    </div>
    <div class="rounded-2xl bg-white border border-slate-200 p-4 shadow-xs">
        <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Layak Sidang (ACC)</div>
        <div class="mt-1 text-2xl font-black tabular-nums text-emerald-600" data-countup="{{ $passedCount }}">{{ $passedCount }}</div>
    </div>
    <div class="rounded-2xl bg-[#09090B] text-white p-4 shadow-xs">
        <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Perlu Revisi</div>
        <div class="mt-1 text-2xl font-black tabular-nums text-[#CCFF00]" data-countup="{{ $revCount }}">{{ $revCount }}</div>
    </div>
</div>

<div class="space-y-4">
    @foreach($projects as $idx => $project)
        @php
            $openRev = $project->revisionTickets->where('is_resolved', false)->count();
            $videoArt = $project->artifacts->firstWhere('type', 'video_demo');
            $score = (int) $project->readiness_score;
        @endphp
        <div data-reveal data-reveal-delay="{{ min(240, $idx * 55) }}" data-spotlight style="--spotlight-color: rgba(14, 46, 168, 0.07)"
             class="rounded-[24px] bg-white border border-slate-200/90 p-6 shadow-sm hover:border-[#09090B] hover:shadow-lg hover:-translate-y-0.5 transition duration-300">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full bg-[#07133B] text-[#CCFF00] text-[10px] font-extrabold">{{ $project->rule->department_code }}</span>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase {{ $project->status === 'passed' ? 'bg-[#CCFF00] text-[#09090B]' : ($project->status === 'needs_revision' ? 'bg-amber-100 text-amber-900' : 'bg-slate-100 text-slate-700') }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ $project->status === 'passed' ? 'bg-[#09090B]' : ($project->status === 'needs_revision' ? 'bg-amber-600' : 'bg-slate-500') }}"></span>
                            {{ str_replace('_', ' ', $project->status) }}
                        </span>
                        <span class="text-[11px] text-slate-400 font-mono">{{ $project->verification_token }}</span>
                    </div>
                    <h2 class="mt-2 text-lg font-extrabold text-[#09090B]">{{ $project->title }}</h2>
                    <p class="text-xs text-slate-500">Murid: <strong class="text-slate-700">{{ $project->user->name }}</strong> ({{ $project->user->nisn ?: '-' }})</p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 text-xs">
                    <div class="px-4 py-2 rounded-2xl bg-[#F6F8FB] border border-slate-200/70 flex items-center gap-2.5">
                        <div class="relative h-10 w-10 shrink-0">
                            <svg class="h-10 w-10 -rotate-90" viewBox="0 0 44 44" aria-hidden="true">
                                <circle cx="22" cy="22" r="17" fill="none" stroke="#E2E8F0" stroke-width="5"/>
                                <circle cx="22" cy="22" r="17" fill="none" stroke="{{ $score >= 80 ? '#0E2EA8' : ($score >= 50 ? '#F59E0B' : '#94A3B8') }}" stroke-width="5" stroke-linecap="round"
                                        stroke-dasharray="{{ round(2 * M_PI * 17, 2) }}"
                                        stroke-dashoffset="{{ round(2 * M_PI * 17 * (1 - $score / 100), 2) }}"/>
                            </svg>
                            <span class="absolute inset-0 flex items-center justify-center text-[9px] font-black text-[#09090B]">{{ $score }}</span>
                        </div>
                        <div>
                            <div class="text-sm font-black tabular-nums leading-none">{{ $score }}/100</div>
                            <div class="text-[9px] text-slate-400 font-bold uppercase mt-0.5">Skor</div>
                        </div>
                    </div>
                    <a href="{{ route('projects.show', $project) }}" class="px-3.5 py-2 rounded-full border border-slate-300 font-bold hover:border-[#09090B] hover:bg-slate-50 transition">
                        Inspeksi
                    </a>
                    <a href="{{ route('revisions.index', $project) }}" class="px-3.5 py-2 rounded-full border border-slate-300 font-bold hover:border-[#09090B] hover:bg-slate-50 transition">
                        Revisi ({{ $openRev }} terbuka)
                    </a>
                    <a href="{{ route('projects.card', $project) }}" class="inline-flex items-center gap-1 px-3.5 py-2 rounded-full border border-slate-300 font-bold hover:border-[#09090B] hover:bg-slate-50 transition">
                        <x-icon name="qr" class="w-3.5 h-3.5" />
                        <span>Kartu QR</span>
                    </a>
                    @if($project->status !== 'passed')
                        <form method="POST" action="{{ route('examiner.approve', $project) }}">
                            @csrf
                            <button type="submit"
                                    data-tip-title="Setujui Proyek Layak Sidang"
                                    data-tip="Klik jika seluruh syarat & revisi murid sudah beres. Status proyek akan berubah menjadi PASSED & Kartu QR terbit."
                                    class="btn-shimmer inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#CCFF00] text-[#09090B] font-extrabold hover:brightness-95 active:scale-95 transition cursor-pointer shadow-sm">
                                <span>ACC Layak Sidang</span>
                                <x-icon name="check" class="w-3.5 h-3.5" />
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <div class="mt-4 pt-3.5 border-t border-slate-100 flex flex-wrap gap-2.5 text-[11px]">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full {{ $project->live_url_status === 200 ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }} font-bold">
                    <x-icon name="link" class="w-3 h-3" />
                    <span>Live URL: {{ $project->live_url_status ? 'HTTP '.$project->live_url_status : 'N/A' }}</span>
                </span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full {{ !empty($project->github_meta['has_readme']) ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }} font-bold">
                    <x-icon name="git-commit" class="w-3 h-3" />
                    <span>GitHub README: {{ !empty($project->github_meta['has_readme']) ? 'Terverifikasi' : 'Belum Dicek/Kosong' }}</span>
                </span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full {{ $videoArt?->linter_status === 'passed' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-800' }} font-bold">
                    <x-icon name="mic" class="w-3 h-3" />
                    <span>Video &amp; Audio Linter: {{ $videoArt ? strtoupper($videoArt->linter_status) : 'Belum Upload' }}</span>
                </span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full {{ $project->bundle_sha256 ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }} font-bold">
                    <x-icon name="shield" class="w-3 h-3" />
                    <span>ZIP SHA-256: {{ $project->bundle_sha256 ? substr($project->bundle_sha256, 0, 12).'...' : 'Belum Dibundle' }}</span>
                </span>
            </div>
        </div>
    @endforeach
</div>
@endsection
