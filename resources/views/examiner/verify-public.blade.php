@extends('layouts.app')

@section('title', 'Verifikasi Keaslian SKL — '.$project->verification_token)

@section('content')
@php
    $score = (int) $project->readiness_score;
    $gaugeCirc = round(2 * M_PI * 36, 2);
    $gaugeOffset = round($gaugeCirc * (1 - $score / 100), 2);
@endphp

<div data-reveal="zoom" class="max-w-2xl mx-auto overflow-hidden rounded-[28px] bg-white border border-slate-200/90 shadow-[0_24px_60px_rgba(4,11,36,0.1)]">
    {{-- Official Verified Navy Header --}}
    <div class="relative overflow-hidden bg-gradient-to-r from-[#040B24] via-[#07133B] to-[#0E2EA8] text-white p-7 sm:p-8">
        <div class="pointer-events-none absolute inset-0 bg-grid-navy opacity-60"></div>
        <div class="relative flex flex-col sm:flex-row sm:items-center justify-between gap-5">
            <div>
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#CCFF00] text-[#09090B] text-[10px] font-extrabold uppercase tracking-wider">
                    <x-icon name="shield" class="w-3.5 h-3.5" />
                    <span>Verified by SKL-Validator</span>
                </span>
                <h1 class="mt-3 text-2xl font-extrabold tracking-tight">{{ $project->title }}</h1>
                <p class="text-xs text-slate-300 mt-1">{{ $project->user->name }} (NISN {{ $project->user->nisn ?: '-' }}) · Jurusan {{ $project->rule->department_code }}</p>
            </div>
            <div class="bg-white rounded-2xl p-2.5 shrink-0 self-start shadow-lg">
                <div class="w-24 h-24">{!! $qrSvg !!}</div>
            </div>
        </div>
    </div>

    <div class="p-7 sm:p-8">
        <dl class="grid sm:grid-cols-2 gap-4 text-xs">
            <div class="rounded-2xl bg-[#F6F8FB] border border-slate-200/70 p-4 flex items-center justify-between gap-3">
                <div>
                    <dt class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Status</dt>
                    <dd class="mt-1 font-black text-base text-[#09090B]">{{ strtoupper(str_replace('_', ' ', $project->status)) }}</dd>
                </div>
                <span class="h-10 w-10 rounded-full {{ $project->status === 'passed' ? 'bg-[#CCFF00] text-[#09090B]' : 'bg-slate-200 text-slate-600' }} flex items-center justify-center">
                    <x-icon name="{{ $project->status === 'passed' ? 'check' : 'activity' }}" class="w-5 h-5" />
                </span>
            </div>
            <div class="rounded-2xl bg-[#F6F8FB] border border-slate-200/70 p-4 flex items-center justify-between gap-3">
                <div>
                    <dt class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Skor Kesiapan</dt>
                    <dd class="mt-1 font-black text-base text-[#09090B] tabular-nums" data-countup="{{ $score }}" data-count-suffix=" / 100">{{ $score }} / 100</dd>
                </div>
                <div class="relative h-12 w-12 shrink-0">
                    <svg class="h-12 w-12 -rotate-90" viewBox="0 0 88 88" aria-hidden="true">
                        <circle cx="44" cy="44" r="36" fill="none" stroke="#E2E8F0" stroke-width="8"/>
                        <circle class="skl-gauge-arc" cx="44" cy="44" r="36" fill="none" stroke="#0E2EA8" stroke-width="8" stroke-linecap="round"
                                stroke-dasharray="{{ $gaugeCirc }}" stroke-dashoffset="{{ $gaugeOffset }}"/>
                    </svg>
                    <span class="absolute inset-0 flex items-center justify-center text-[10px] font-black text-[#09090B]">{{ $score }}%</span>
                </div>
            </div>
            <div class="rounded-2xl bg-[#09090B] text-white p-4 sm:col-span-2">
                <div class="flex items-center justify-between gap-2">
                    <dt class="text-[10px] font-bold uppercase tracking-wider text-[#CCFF00]">SHA-256 Archive Digest</dt>
                    @if($project->bundle_sha256)
                        <button type="button" data-copy="{{ $project->bundle_sha256 }}" data-copy-done="Tersalin!"
                                class="text-[10px] font-bold px-2.5 py-0.5 rounded-full bg-white/10 hover:bg-[#CCFF00] hover:text-[#09090B] transition cursor-pointer">
                            Salin
                        </button>
                    @endif
                </div>
                <dd class="mt-1.5 font-mono text-[11px] text-slate-200 break-all">{{ $project->bundle_sha256 ?: 'Belum di-bundle' }}</dd>
            </div>
        </dl>
    </div>
</div>
@endsection
