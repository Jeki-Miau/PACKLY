@extends('layouts.app')

@section('title', 'Panel Penguji — SKL-Validator')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <span class="inline-block px-3 py-1 rounded-full bg-[#CCFF00] text-[#09090B] text-[11px] font-extrabold uppercase">Dasbor Verifikasi</span>
        <h1 class="mt-2 text-2xl sm:text-3xl font-extrabold tracking-tight">Panel Penguji Sidang SKL</h1>
        <p class="text-xs text-slate-500 mt-1">Tinjau skor kesiapan otomatis, log linter audio/video, tiket revisi, dan terbitkan Kartu Kelayakan Sidang QR.</p>
    </div>

    <form method="GET" action="{{ route('examiner.index') }}" class="flex flex-wrap items-center gap-2 text-xs">
        <select name="dept" class="rounded-full border border-slate-300 bg-white px-4 py-2 font-semibold">
            <option value="">Semua Jurusan</option>
            @foreach($rules as $r)
                <option value="{{ $r->department_code }}" @selected($dept === $r->department_code)>{{ $r->department_code }}</option>
            @endforeach
        </select>
        <select name="status" class="rounded-full border border-slate-300 bg-white px-4 py-2 font-semibold">
            <option value="">Semua Status</option>
            <option value="passed" @selected($status === 'passed')>Passed (Layak Sidang)</option>
            <option value="needs_revision" @selected($status === 'needs_revision')>Needs Revision</option>
            <option value="bundled" @selected($status === 'bundled')>Bundled</option>
            <option value="draft" @selected($status === 'draft')>Draft</option>
        </select>
        <button type="submit" class="px-4 py-2 rounded-full bg-[#09090B] text-[#CCFF00] font-bold cursor-pointer">Filter</button>
    </form>
</div>

<div class="space-y-4">
    @foreach($projects as $project)
        @php
            $openRev = $project->revisionTickets->where('is_resolved', false)->count();
            $videoArt = $project->artifacts->firstWhere('type', 'video_demo');
        @endphp
        <div class="rounded-[24px] bg-white border border-slate-200 p-6 shadow-sm">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full bg-[#07133B] text-[#CCFF00] text-[10px] font-extrabold">{{ $project->rule->department_code }}</span>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase {{ $project->status === 'passed' ? 'bg-[#CCFF00] text-[#09090B]' : 'bg-slate-100 text-slate-700' }}">
                            {{ str_replace('_', ' ', $project->status) }}
                        </span>
                        <span class="text-[11px] text-slate-400 font-mono">{{ $project->verification_token }}</span>
                    </div>
                    <h2 class="mt-2 text-lg font-extrabold">{{ $project->title }}</h2>
                    <p class="text-xs text-slate-500">Murid: <strong>{{ $project->user->name }}</strong> ({{ $project->user->nisn ?: '-' }})</p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 text-xs">
                    <div class="px-4 py-2 rounded-2xl bg-[#F6F8FB] text-center">
                        <div class="text-lg font-black tabular-nums">{{ $project->readiness_score }}/100</div>
                        <div class="text-[10px] text-slate-400 font-bold uppercase">Skor</div>
                    </div>
                    <a href="{{ route('projects.show', $project) }}" class="px-3.5 py-2 rounded-full border border-slate-300 font-bold hover:bg-slate-50">
                        Inspeksi
                    </a>
                    <a href="{{ route('revisions.index', $project) }}" class="px-3.5 py-2 rounded-full border border-slate-300 font-bold hover:bg-slate-50">
                        Revisi ({{ $openRev }} terbuka)
                    </a>
                    <a href="{{ route('projects.card', $project) }}" class="px-3.5 py-2 rounded-full border border-slate-300 font-bold hover:bg-slate-50">
                        Kartu QR
                    </a>
                    @if($project->status !== 'passed')
                        <form method="POST" action="{{ route('examiner.approve', $project) }}">
                            @csrf
                            <button type="submit"
                                    data-tip-title="Setujui Proyek Layak Sidang"
                                    data-tip="Klik jika seluruh syarat & revisi murid sudah beres. Status proyek akan berubah menjadi PASSED & Kartu QR terbit."
                                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#CCFF00] text-[#09090B] font-extrabold hover:brightness-95 cursor-pointer">
                                <span>ACC Layak Sidang</span>
                                <x-icon name="check" class="w-3.5 h-3.5" />
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <div class="mt-4 pt-3 border-t border-slate-100 flex flex-wrap gap-3 text-[11px]">
                <span class="px-3 py-1 rounded-full {{ $project->live_url_status === 200 ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }} font-semibold">
                    Live URL: {{ $project->live_url_status ? 'HTTP '.$project->live_url_status : 'N/A' }}
                </span>
                <span class="px-3 py-1 rounded-full {{ !empty($project->github_meta['has_readme']) ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }} font-semibold">
                    GitHub README: {{ !empty($project->github_meta['has_readme']) ? 'Terverifikasi' : 'Belum Dicek/Kosong' }}
                </span>
                <span class="px-3 py-1 rounded-full {{ $videoArt?->linter_status === 'passed' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-800' }} font-semibold">
                    Video &amp; Audio Linter: {{ $videoArt ? strtoupper($videoArt->linter_status) : 'Belum Upload' }}
                </span>
                <span class="px-3 py-1 rounded-full {{ $project->bundle_sha256 ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }} font-semibold">
                    ZIP SHA-256: {{ $project->bundle_sha256 ? substr($project->bundle_sha256, 0, 12).'...' : 'Belum Dibundle' }}
                </span>
            </div>
        </div>
    @endforeach
</div>
@endsection
