@extends('layouts.app')

@section('title', 'Proyek SKL — Packly')

@section('content')
<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-8">
    <div>
        <span class="inline-block px-3 py-1 rounded-full bg-[#CCFF00] text-[#09090B] text-[11px] font-extrabold uppercase">Submission Hub</span>
        <h1 class="mt-2 text-2xl sm:text-3xl font-extrabold tracking-tight">Daftar Proyek SKL / UKK</h1>
        <p class="text-xs text-slate-500 mt-1">Kelola validasi otomatis Live URL, GitHub README, Video Demo 720p+ Audio, dan Bundle ZIP SHA-256.</p>
    </div>
</div>

<div class="grid lg:grid-cols-12 gap-6 items-start">
    {{-- Create New Project Form --}}
    <div class="lg:col-span-4 rounded-[24px] bg-gradient-to-b from-[#040B24] to-[#0E2EA8] text-white p-6 shadow-lg">
        <h2 class="text-lg font-extrabold">Buat Proyek SKL Baru</h2>
        <p class="text-xs text-slate-300 mt-1">Aturan validasi &amp; format nama otomatis mengikuti jurusan yang dipilih.</p>

        <form method="POST" action="{{ route('projects.store') }}" class="mt-5 space-y-3.5">
            @csrf
            <div>
                <label class="block text-[11px] font-semibold text-slate-300 mb-1">Jurusan / Rubrik</label>
                <select name="rule_id" required class="w-full rounded-xl bg-white/10 border border-white/20 px-3.5 py-2 text-xs text-white focus:outline-none">
                    @foreach($rules as $rule)
                        <option value="{{ $rule->id }}" class="text-[#09090B]" @selected(auth()->user()->department_code === $rule->department_code)>
                            {{ $rule->department_code }} — {{ $rule->department_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-slate-300 mb-1">Judul Proyek</label>
                <input type="text" name="title" required placeholder="Smart Canteen Cashless POS"
                       class="w-full rounded-xl bg-white/10 border border-white/20 px-3.5 py-2 text-xs text-white placeholder-slate-400 focus:outline-none">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-slate-300 mb-1">URL Repositori GitHub</label>
                <input type="url" name="repo_url" placeholder="https://github.com/username/project"
                       class="w-full rounded-xl bg-white/10 border border-white/20 px-3.5 py-2 text-xs text-white placeholder-slate-400 focus:outline-none">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-slate-300 mb-1">URL Live Demo (Opsional)</label>
                <input type="url" name="live_url" placeholder="https://demo.sekolah.sch.id"
                       class="w-full rounded-xl bg-white/10 border border-white/20 px-3.5 py-2 text-xs text-white placeholder-slate-400 focus:outline-none">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-slate-300 mb-1">Deskripsi Singkat</label>
                <textarea name="description" rows="2" placeholder="Ringkasan fitur utama aplikasi..."
                          class="w-full rounded-xl bg-white/10 border border-white/20 px-3.5 py-2 text-xs text-white placeholder-slate-400 focus:outline-none"></textarea>
            </div>
            <button type="submit"
                    data-tip-title="Buat Proyek Baru"
                    data-tip="Simpan data proyekmu dulu, setelah itu kamu bisa upload video/PDF dan cek link demo secara otomatis."
                    class="w-full inline-flex items-center justify-center gap-2 rounded-full bg-[#CCFF00] text-[#09090B] py-2.5 text-xs font-extrabold hover:brightness-95 transition cursor-pointer">
                <span>Buat &amp; Buka Validator</span>
                <x-icon name="arrow-up-right" class="w-3.5 h-3.5" />
            </button>
        </form>
    </div>

    {{-- Projects Grid --}}
    <div class="lg:col-span-8 space-y-4">
        @forelse($projects as $project)
            <div class="rounded-[24px] bg-white border border-slate-200 p-6 shadow-sm hover:border-[#09090B] transition">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-full bg-[#07133B] text-[#CCFF00] text-[10px] font-extrabold">{{ $project->rule->department_code }}</span>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase
                                {{ $project->status === 'passed' ? 'bg-[#CCFF00] text-[#09090B]' : ($project->status === 'needs_revision' ? 'bg-amber-100 text-amber-900' : 'bg-slate-100 text-slate-700') }}">
                                {{ str_replace('_', ' ', $project->status) }}
                            </span>
                            <span class="text-[11px] text-slate-400 font-mono">{{ $project->verification_token }}</span>
                        </div>
                        <h3 class="mt-2 text-lg font-extrabold text-[#09090B]">
                            <a href="{{ route('projects.show', $project) }}" class="hover:underline">{{ $project->title }}</a>
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Oleh <strong>{{ $project->user->name }}</strong> ({{ $project->user->nisn ?: 'Non-NISN' }})
                        </p>
                    </div>

                    <div class="text-right">
                        <div class="text-2xl font-black tabular-nums text-[#09090B]">{{ $project->readiness_score }}<span class="text-xs font-semibold text-slate-400">/100</span></div>
                        <div class="text-[10px] uppercase tracking-wider text-slate-400 font-bold">Readiness Score</div>
                    </div>
                </div>

                <div class="mt-4 w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                    <div class="h-full rounded-full {{ $project->readiness_score >= 80 ? 'bg-[#CCFF00]' : 'bg-[#0E2EA8]' }}"
                         style="width: {{ $project->readiness_score }}%"></div>
                </div>

                <div class="mt-4 flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-slate-100 text-xs">
                    <div class="flex flex-wrap items-center gap-3 text-slate-500">
                        <span>Artefak: <strong class="text-[#09090B]">{{ $project->artifacts->count() }}</strong></span>
                        <span>Revisi Terbuka: <strong class="text-[#09090B]">{{ $project->revisionTickets->where('is_resolved', false)->count() }}</strong></span>
                        @if($project->live_url_status)
                            <span>Live URL: <strong class="{{ $project->live_url_status === 200 ? 'text-emerald-600' : 'text-red-600' }}">HTTP {{ $project->live_url_status }}</strong></span>
                        @endif
                    </div>

                    <div class="flex items-center gap-2">
                        <a href="{{ route('revisions.index', $project) }}"
                           data-tip-title="Catatan Revisi & GitHub"
                           data-tip="Lihat catatan perbaikan dari penguji, upload foto before-after, dan download laporan PDF/Word."
                           class="px-3.5 py-1.5 rounded-full border border-slate-300 font-semibold hover:bg-slate-50">
                            Revisi &amp; Diff
                        </a>
                        <a href="{{ route('projects.card', $project) }}"
                           data-tip-title="Kartu Sidang Digital"
                           data-tip="Cetak atau tampilkan kartu kelulusan validasi yang dilengkapi QR Code resmi."
                           class="px-3.5 py-1.5 rounded-full border border-slate-300 font-semibold hover:bg-slate-50">
                            Kartu QR
                        </a>
                        <a href="{{ route('projects.show', $project) }}"
                           data-tip-title="Buka Ruang Validasi"
                           data-tip="Masuk ke halaman pengecekan link, upload file per 2 MB, dan pembuatan arsip ZIP."
                           class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-[#09090B] text-[#CCFF00] font-bold hover:opacity-90">
                            <span>Buka Validator</span>
                            <x-icon name="arrow-up-right" class="w-3.5 h-3.5" />
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="rounded-[24px] bg-white border border-dashed border-slate-300 p-12 text-center">
                <p class="text-sm font-bold text-slate-700">Belum ada proyek SKL yang dibuat.</p>
                <p class="text-xs text-slate-500 mt-1">Gunakan formulir di sebelah kiri untuk membuat proyek SKL pertama Anda.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
