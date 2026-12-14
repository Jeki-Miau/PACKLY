@extends('layouts.app')

@section('title', 'Revisi & Git Diff — '.$project->title)

@section('content')
<div class="rounded-[28px] bg-gradient-to-r from-[#040B24] via-[#07133B] to-[#0E2EA8] text-white p-6 sm:p-8 mb-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
    <div>
        <a href="{{ route('projects.show', $project) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#CCFF00] hover:underline">
            <x-icon name="arrow-left" class="w-3.5 h-3.5" />
            <span>Kembali ke Validator Workspace</span>
        </a>
        <h1 class="mt-2 text-2xl sm:text-3xl font-extrabold tracking-tight">Revisi Sidang, Before-After &amp; Git Diff</h1>
        <p class="text-xs text-slate-300 mt-1">{{ $project->title }} · {{ $project->user->name }} ({{ $project->rule->department_code }})</p>
    </div>

    <div class="flex flex-wrap items-center gap-2.5">
        <a href="{{ route('revisions.export.pdf', $project) }}"
           data-tip-title="Download Laporan PDF"
           data-tip="Otomatis menyusun catatan revisi, gambar before-after, dan potongan kode menjadi file PDF siap cetak."
           class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full bg-[#CCFF00] text-[#09090B] text-xs font-extrabold hover:brightness-95 transition">
            <span>Export Laporan .PDF</span>
            <x-icon name="arrow-down" class="w-3.5 h-3.5" />
        </a>
        <a href="{{ route('revisions.export.docx', $project) }}"
           data-tip-title="Download Dokumen Word (.DOCX)"
           data-tip="Otomatis membuat file Microsoft Word (.docx) berisi foto before-after & Git Diff supaya masih bisa kamu edit lagi."
           class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full bg-white text-[#09090B] text-xs font-extrabold hover:bg-slate-100 transition">
            <span>Export Laporan .DOCX</span>
            <x-icon name="arrow-down" class="w-3.5 h-3.5" />
        </a>
    </div>
</div>

<div class="grid lg:grid-cols-12 gap-6 items-start">
    {{-- Add Revision Ticket --}}
    <div class="lg:col-span-4 rounded-[24px] bg-white border border-slate-200 p-6 shadow-sm">
        <h2 class="text-base font-extrabold">Tambah Catatan Revisi Sidang</h2>
        <p class="text-xs text-slate-500 mt-1">Digunakan penguji atau murid untuk mencatat revisi pasca-sidang.</p>

        <form method="POST" action="{{ route('revisions.store', $project) }}" class="mt-4 space-y-3.5">
            @csrf
            <div>
                <label class="block text-[11px] font-bold text-slate-600 mb-1">Nama Penguji</label>
                <input type="text" name="examiner_name" value="{{ auth()->user()->isExaminer() ? auth()->user()->name : 'Penguji Sidang' }}"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-xs">
            </div>
            <div>
                <label class="block text-[11px] font-bold text-slate-600 mb-1">Deskripsi Temuan / Revisi</label>
                <textarea name="issue_description" rows="3" required placeholder="Contoh: Perbaiki validasi race condition & tampilkan pesan error..."
                          class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-xs"></textarea>
            </div>
            <button type="submit" class="w-full rounded-full bg-[#09090B] text-[#CCFF00] py-2.5 text-xs font-extrabold cursor-pointer">
                + Tambah Tiket Revisi
            </button>
        </form>
    </div>

    {{-- Revision Tickets List --}}
    <div class="lg:col-span-8 space-y-5">
        @forelse($project->revisionTickets as $ticket)
            <div class="rounded-[24px] bg-white border border-slate-200 p-6 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <span class="px-3 py-1 rounded-full text-[10px] font-extrabold uppercase {{ $ticket->is_resolved ? 'bg-[#CCFF00] text-[#09090B]' : 'bg-amber-100 text-amber-900' }}">
                            {{ $ticket->is_resolved ? 'RESOLVED' : 'TERBUKA' }}
                        </span>
                        <span class="text-xs font-bold text-slate-700">Penguji: {{ $ticket->examiner_name }}</span>
                    </div>
                    <span class="text-[11px] text-slate-400">{{ $ticket->created_at->format('d M Y H:i') }}</span>
                </div>

                <p class="mt-3 text-sm font-semibold text-[#09090B]">{{ $ticket->issue_description }}</p>

                {{-- Fetch Git Commit Diff Form --}}
                <form method="POST" action="{{ route('revisions.fetch-diff', [$project, $ticket]) }}" class="mt-4 flex flex-col sm:flex-row gap-2">
                    @csrf
                    <input type="text" name="github_commit_sha" value="{{ $ticket->github_commit_sha }}"
                           placeholder="Masukkan GitHub Commit SHA (mis. 8f3a91c)"
                           class="flex-1 rounded-xl border border-slate-300 px-3.5 py-2 text-xs font-mono">
                    <button type="submit"
                            data-tip-title="Ambil Kode Perubahan dari GitHub"
                            data-tip="Tempel kode Commit SHA dari GitHub lalu klik ini—sistem otomatis menarik baris kode yang ditambah/diubah."
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#07133B] text-[#CCFF00] text-xs font-extrabold hover:opacity-90 cursor-pointer shrink-0">
                        <span>Tarik Git Diff dari GitHub</span>
                        <x-icon name="refresh" class="w-3.5 h-3.5" />
                    </button>
                </form>

                {{-- Update Resolution, Before-After Images & Diff --}}
                <form method="POST" action="{{ route('revisions.update', [$project, $ticket]) }}" enctype="multipart/form-data" class="mt-4 space-y-4">
                    @csrf
                    <input type="hidden" name="github_commit_sha" value="{{ $ticket->github_commit_sha }}">

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div class="rounded-2xl bg-[#F6F8FB] p-3.5 border border-slate-200">
                            <label class="block text-[11px] font-extrabold text-slate-700 mb-2">Screenshot BEFORE</label>
                            @if($ticket->before_image_path)
                                <img src="{{ route('revisions.image', [$project, $ticket, 'before']) }}" alt="Before" class="rounded-xl border border-slate-200 mb-2 max-h-40 w-full object-cover">
                            @endif
                            <input type="file" name="before_image" accept="image/png,image/jpeg" class="text-[11px] w-full">
                        </div>

                        <div class="rounded-2xl bg-[#F6F8FB] p-3.5 border border-slate-200">
                            <label class="block text-[11px] font-extrabold text-slate-700 mb-2">Screenshot AFTER</label>
                            @if($ticket->after_image_path)
                                <img src="{{ route('revisions.image', [$project, $ticket, 'after']) }}" alt="After" class="rounded-xl border border-slate-200 mb-2 max-h-40 w-full object-cover">
                            @endif
                            <input type="file" name="after_image" accept="image/png,image/jpeg" class="text-[11px] w-full">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Potongan Git Diff (Otomatis dari GitHub atau tempel manual)</label>
                        <textarea name="code_diff_snippet" rows="5" class="w-full rounded-xl bg-[#09090B] text-slate-100 font-mono text-[11px] p-3.5">{{ $ticket->code_diff_snippet }}</textarea>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Catatan Tindak Lanjut Murid</label>
                        <input type="text" name="resolution_notes" value="{{ $ticket->resolution_notes }}" placeholder="Jelaskan perbaikan yang telah dilakukan..."
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-xs">
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <label class="inline-flex items-center gap-2 text-xs font-bold text-[#09090B] cursor-pointer">
                            <input type="checkbox" name="is_resolved" value="1" @checked($ticket->is_resolved) class="h-4 w-4 accent-[#09090B]">
                            Tandai Revisi Selesai (Resolved)
                        </label>
                        <button type="submit" class="px-5 py-2 rounded-full bg-[#CCFF00] text-[#09090B] text-xs font-extrabold hover:brightness-95 cursor-pointer">
                            Simpan Bukti Revisi
                        </button>
                    </div>
                </form>
            </div>
        @empty
            <div class="rounded-[24px] bg-white border border-dashed border-slate-300 p-10 text-center text-xs text-slate-500">
                Belum ada tiket revisi untuk proyek ini.
            </div>
        @endforelse
    </div>
</div>
@endsection
