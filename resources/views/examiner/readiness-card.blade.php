@extends('layouts.app')

@section('title', 'Kartu Kelayakan Sidang Digital — '.$project->title)

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex items-center justify-between mb-4 print:hidden">
        <a href="{{ route('projects.show', $project) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#0E2EA8] hover:underline">
            <x-icon name="arrow-left" class="w-3.5 h-3.5" />
            <span>Kembali ke Proyek</span>
        </a>
        <button onclick="window.print()" class="inline-flex items-center gap-1.5 px-5 py-2 rounded-full bg-[#09090B] text-[#CCFF00] text-xs font-extrabold cursor-pointer">
            <span>Cetak Kartu Sidang</span>
            <x-icon name="arrow-up-right" class="w-3.5 h-3.5" />
        </button>
    </div>

    {{-- Digital Readiness Card --}}
    <div class="rounded-[32px] bg-gradient-to-br from-[#040B24] via-[#07133B] to-[#0E2EA8] text-white p-8 sm:p-10 shadow-2xl border border-white/10">
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-6 pb-6 border-b border-white/15">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <img src="{{ asset('images/packly-logo-dark.png') }}" alt="Packly" class="h-6 w-auto">
                </div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#CCFF00] text-[#09090B] text-[11px] font-extrabold uppercase tracking-wider">
                    Kartu Kelayakan Sidang Digital
                </div>
                <h1 class="mt-4 text-2xl sm:text-3xl font-extrabold tracking-tight">{{ $project->title }}</h1>
                <p class="mt-1 text-sm text-slate-300">{{ $project->user->name }} · NISN {{ $project->user->nisn ?: '-' }} · Jurusan {{ $project->rule->department_code }}</p>
            </div>
            <div class="bg-white rounded-2xl p-3 shrink-0 self-start">
                <div class="w-32 h-32">
                    {!! $qrSvg !!}
                </div>
                <div class="mt-1 text-center text-[10px] font-mono font-bold text-[#09090B]">{{ $project->verification_token }}</div>
            </div>
        </div>

        <div class="mt-6 grid sm:grid-cols-3 gap-4 text-xs">
            <div class="rounded-2xl bg-white/10 p-4">
                <div class="text-[10px] uppercase text-slate-300 font-bold">Status Kelayakan</div>
                <div class="mt-1 text-lg font-extrabold text-[#CCFF00]">
                    {{ $project->status === 'passed' ? 'LAYAK SIDANG' : strtoupper(str_replace('_', ' ', $project->status)) }}
                </div>
            </div>
            <div class="rounded-2xl bg-white/10 p-4">
                <div class="text-[10px] uppercase text-slate-300 font-bold">Readiness Score</div>
                <div class="mt-1 text-lg font-extrabold tabular-nums">{{ $project->readiness_score }} / 100</div>
            </div>
            <div class="rounded-2xl bg-white/10 p-4">
                <div class="text-[10px] uppercase text-slate-300 font-bold">Penguji Penyetuju</div>
                <div class="mt-1 text-sm font-bold">{{ $project->approver?->name ?: 'Menunggu ACC Penguji' }}</div>
            </div>
        </div>

        <div class="mt-6 rounded-2xl bg-black/30 p-4 text-[11px] font-mono text-slate-300 space-y-1">
            <div><span class="text-[#CCFF00]">URL Verifikasi:</span> {{ url('/verify/'.$project->verification_token) }}</div>
            <div><span class="text-[#CCFF00]">Bundle SHA-256:</span> {{ $project->bundle_sha256 ?: 'Belum di-bundle' }}</div>
        </div>
    </div>
</div>
@endsection
