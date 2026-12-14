@extends('layouts.app')

@section('title', 'Verifikasi Keaslian SKL — '.$project->verification_token)

@section('content')
<div class="max-w-2xl mx-auto rounded-[28px] bg-white border border-slate-200 p-8 shadow-sm">
    <div class="flex items-center justify-between gap-4 pb-6 border-b border-slate-100">
        <div>
            <span class="px-3 py-1 rounded-full bg-[#CCFF00] text-[#09090B] text-[11px] font-extrabold uppercase">Verified by SKL-Validator</span>
            <h1 class="mt-3 text-2xl font-extrabold">{{ $project->title }}</h1>
            <p class="text-xs text-slate-500 mt-1">{{ $project->user->name }} (NISN {{ $project->user->nisn ?: '-' }}) · {{ $project->rule->department_code }}</p>
        </div>
        <div class="w-24 h-24 shrink-0">{!! $qrSvg !!}</div>
    </div>

    <dl class="mt-6 grid sm:grid-cols-2 gap-4 text-xs">
        <div class="rounded-xl bg-[#F6F8FB] p-3.5">
            <dt class="text-[10px] font-bold uppercase text-slate-400">Status</dt>
            <dd class="mt-1 font-extrabold text-sm text-[#09090B]">{{ strtoupper(str_replace('_', ' ', $project->status)) }}</dd>
        </div>
        <div class="rounded-xl bg-[#F6F8FB] p-3.5">
            <dt class="text-[10px] font-bold uppercase text-slate-400">Skor Kesiapan</dt>
            <dd class="mt-1 font-extrabold text-sm text-[#09090B]">{{ $project->readiness_score }} / 100</dd>
        </div>
        <div class="rounded-xl bg-[#F6F8FB] p-3.5 sm:col-span-2">
            <dt class="text-[10px] font-bold uppercase text-slate-400">SHA-256 Archive Digest</dt>
            <dd class="mt-1 font-mono text-[11px] break-all">{{ $project->bundle_sha256 ?: 'Belum di-bundle' }}</dd>
        </div>
    </dl>
</div>
@endsection
