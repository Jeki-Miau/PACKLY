@extends('layouts.app')

@section('title', 'Kartu Kelayakan Sidang Digital — '.$project->title)

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5 print:hidden" data-reveal>
        <a href="{{ route('projects.show', $project) }}" class="inline-flex items-center gap-1.5 text-xs font-extrabold text-[#0E2EA8] hover:underline group">
            <x-icon name="arrow-left" class="w-3.5 h-3.5 transition-transform group-hover:-translate-x-0.5" />
            <span>Kembali ke Proyek</span>
        </a>
        <div class="flex items-center gap-2">
            <button type="button" data-copy="{{ url('/verify/'.$project->verification_token) }}" data-copy-done="Link Tersalin!"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white border border-slate-300 text-xs font-bold text-[#09090B] hover:border-[#09090B] active:scale-95 transition cursor-pointer">
                <x-icon name="copy" class="w-3.5 h-3.5" />
                <span>Salin Link Verifikasi</span>
            </button>
            <button onclick="window.print()" class="btn-shimmer inline-flex items-center gap-1.5 px-5 py-2 rounded-full bg-[#09090B] text-[#CCFF00] text-xs font-extrabold active:scale-95 transition cursor-pointer shadow-md">
                <x-icon name="printer" class="w-3.5 h-3.5" />
                <span>Cetak Kartu Sidang</span>
            </button>
        </div>
    </div>

    {{-- Holographic 3D-Tilt Digital Readiness Card --}}
    <div data-reveal="zoom" data-tilt="5" class="holo-card rounded-[32px] bg-gradient-to-br from-[#040B24] via-[#07133B] to-[#0E2EA8] text-white p-8 sm:p-10 shadow-[0_30px_70px_rgba(4,11,36,0.38)] border border-white/15">
        <div class="pointer-events-none absolute inset-0 bg-grid-navy opacity-60"></div>
        <div class="pointer-events-none absolute -top-24 -right-20 w-72 h-72 rounded-full bg-[#CCFF00]/20 blur-3xl animate-aurora"></div>

        <div class="relative flex flex-col sm:flex-row sm:items-start justify-between gap-6 pb-6 border-b border-white/15">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <img src="{{ asset('images/packly-logo-dark.png') }}" alt="Packly" class="h-6 w-auto">
                    <span class="h-4 w-px bg-white/20"></span>
                    <span class="text-[10px] font-mono uppercase tracking-widest text-slate-300">Official Digital Pass</span>
                </div>
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[#CCFF00] text-[#09090B] text-[10px] font-extrabold uppercase tracking-wider shadow">
                    <span class="h-2 w-2 rounded-full bg-[#09090B]"></span>
                    <span>Kartu Kelayakan Sidang Digital</span>
                </div>
                <h1 class="mt-4 text-2xl sm:text-3xl font-extrabold tracking-tight">{{ $project->title }}</h1>
                <p class="mt-1.5 text-sm text-slate-300">{{ $project->user->name }} · NISN {{ $project->user->nisn ?: '-' }} · Jurusan {{ $project->rule->department_code }}</p>
            </div>

            {{-- QR Code Frame with Corner Scan Brackets --}}
            <div class="relative bg-white rounded-2xl p-3.5 shrink-0 self-start shadow-[0_14px_34px_rgba(0,0,0,0.35)]">
                <span class="pointer-events-none absolute -top-1.5 -left-1.5 h-4 w-4 border-t-2 border-l-2 border-[#CCFF00] rounded-tl-md"></span>
                <span class="pointer-events-none absolute -top-1.5 -right-1.5 h-4 w-4 border-t-2 border-r-2 border-[#CCFF00] rounded-tr-md"></span>
                <span class="pointer-events-none absolute -bottom-1.5 -left-1.5 h-4 w-4 border-b-2 border-l-2 border-[#CCFF00] rounded-bl-md"></span>
                <span class="pointer-events-none absolute -bottom-1.5 -right-1.5 h-4 w-4 border-b-2 border-r-2 border-[#CCFF00] rounded-br-md"></span>
                <div class="w-32 h-32">
                    {!! $qrSvg !!}
                </div>
                <div class="mt-1.5 text-center text-[10px] font-mono font-extrabold text-[#09090B]">{{ $project->verification_token }}</div>
            </div>
        </div>

        <div class="relative mt-6 grid sm:grid-cols-3 gap-4 text-xs">
            <div class="rounded-2xl bg-white/[0.09] backdrop-blur border border-white/10 p-4">
                <div class="text-[10px] uppercase text-slate-300 font-bold tracking-wider">Status Kelayakan</div>
                <div class="mt-1.5 text-lg font-black text-[#CCFF00] flex items-center gap-2">
                    @if($project->status === 'passed')
                        <span class="beacon-dot h-2.5 w-2.5 rounded-full bg-[#CCFF00] text-[#CCFF00]"></span>
                    @endif
                    <span>{{ $project->status === 'passed' ? 'LAYAK SIDANG' : strtoupper(str_replace('_', ' ', $project->status)) }}</span>
                </div>
            </div>
            <div class="rounded-2xl bg-white/[0.09] backdrop-blur border border-white/10 p-4">
                <div class="text-[10px] uppercase text-slate-300 font-bold tracking-wider">Readiness Score</div>
                <div class="mt-1.5 text-lg font-black tabular-nums" data-countup="{{ $project->readiness_score }}" data-count-suffix=" / 100">{{ $project->readiness_score }} / 100</div>
            </div>
            <div class="rounded-2xl bg-white/[0.09] backdrop-blur border border-white/10 p-4">
                <div class="text-[10px] uppercase text-slate-300 font-bold tracking-wider">Penguji Penyetuju</div>
                <div class="mt-1.5 text-sm font-extrabold">{{ $project->approver?->name ?: 'Menunggu ACC Penguji' }}</div>
            </div>
        </div>

        <div class="relative mt-6 rounded-2xl bg-black/35 border border-white/10 p-4 text-[11px] font-mono text-slate-300 space-y-1.5">
            <div class="break-all"><span class="text-[#CCFF00] font-bold">URL Verifikasi:</span> {{ url('/verify/'.$project->verification_token) }}</div>
            <div class="break-all"><span class="text-[#CCFF00] font-bold">Bundle SHA-256:</span> {{ $project->bundle_sha256 ?: 'Belum di-bundle' }}</div>
        </div>
    </div>
</div>
@endsection
