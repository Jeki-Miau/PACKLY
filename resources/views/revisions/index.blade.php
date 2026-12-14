@extends('layouts.app')

@section('title', 'Revisi & Git Diff — '.$project->title)

@section('content')
<div data-reveal class="relative overflow-hidden rounded-[28px] bg-gradient-to-r from-[#040B24] via-[#07133B] to-[#0E2EA8] text-white p-6 sm:p-8 mb-6 flex flex-col lg:flex-row lg:items-center justify-between gap-5 shadow-[0_24px_60px_rgba(4,11,36,0.26)] border border-white/10">
    <div class="pointer-events-none absolute inset-0 bg-grid-navy opacity-60"></div>
    <div class="pointer-events-none absolute -top-16 right-8 w-56 h-56 rounded-full bg-[#CCFF00]/15 blur-3xl animate-aurora"></div>

    <div class="relative">
        <a href="{{ route('projects.show', $project) }}" class="inline-flex items-center gap-1.5 text-xs font-extrabold text-[#CCFF00] hover:underline group">
            <x-icon name="arrow-left" class="w-3.5 h-3.5 transition-transform group-hover:-translate-x-0.5" />
            <span>Kembali ke Validator Workspace</span>
        </a>
        <h1 class="mt-2.5 text-2xl sm:text-3xl font-extrabold tracking-tight">Revisi Sidang, Before-After &amp; Git Diff</h1>
        <p class="text-xs text-slate-300 mt-1">{{ $project->title }} · {{ $project->user->name }} ({{ $project->rule->department_code }})</p>
    </div>

    <div class="relative flex flex-wrap items-center gap-2.5">
        <a href="{{ route('revisions.export.pdf', $project) }}"
           data-tip-title="Download Laporan PDF"
           data-tip="Otomatis menyusun catatan revisi, gambar before-after, dan potongan kode menjadi file PDF siap cetak."
           class="btn-shimmer inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full bg-[#CCFF00] text-[#09090B] text-xs font-extrabold hover:brightness-95 active:scale-95 transition shadow-[0_10px_24px_rgba(204,255,0,0.26)]">
            <x-icon name="file-text" class="w-3.5 h-3.5" />
            <span>Export Laporan .PDF</span>
            <x-icon name="arrow-down" class="w-3.5 h-3.5" />
        </a>
        <a href="{{ route('revisions.export.docx', $project) }}"
           data-tip-title="Download Dokumen Word (.DOCX)"
           data-tip="Otomatis membuat file Microsoft Word (.docx) berisi foto before-after & Git Diff supaya masih bisa kamu edit lagi."
           class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full bg-white text-[#09090B] text-xs font-extrabold hover:bg-slate-100 active:scale-95 transition shadow-sm">
            <x-icon name="file-text" class="w-3.5 h-3.5 text-[#0E2EA8]" />
            <span>Export Laporan .DOCX</span>
            <x-icon name="arrow-down" class="w-3.5 h-3.5" />
        </a>
    </div>
</div>

<div class="grid lg:grid-cols-12 gap-6 items-start">
    {{-- Add Revision Ticket --}}
    <div data-reveal="left" class="lg:col-span-4 rounded-[24px] bg-white border border-slate-200/90 p-6 shadow-sm">
        <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[#07133B] text-[#CCFF00] text-[10px] font-extrabold uppercase tracking-wider">
            <x-icon name="git-commit" class="w-3 h-3" />
            <span>Tiket Baru</span>
        </div>
        <h2 class="mt-2 text-base font-extrabold">Tambah Catatan Revisi Sidang</h2>
        <p class="text-xs text-slate-500 mt-1">Digunakan penguji atau murid untuk mencatat revisi pasca-sidang.</p>

        <form method="POST" action="{{ route('revisions.store', $project) }}" class="mt-4 space-y-3.5">
            @csrf
            <div>
                <label class="block text-[11px] font-bold text-slate-600 mb-1">Nama Penguji</label>
                <input type="text" name="examiner_name" value="{{ auth()->user()->isExaminer() ? auth()->user()->name : 'Penguji Sidang' }}"
                       class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-3.5 py-2.5 text-xs font-semibold focus:bg-white focus:outline-none focus:border-[#09090B] focus:ring-4 focus:ring-[#CCFF00]/30 transition">
            </div>
            <div>
                <label class="block text-[11px] font-bold text-slate-600 mb-1">Deskripsi Temuan / Revisi</label>
                <textarea name="issue_description" rows="3" required placeholder="Contoh: Perbaiki validasi race condition & tampilkan pesan error..."
                          class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-3.5 py-2.5 text-xs focus:bg-white focus:outline-none focus:border-[#09090B] focus:ring-4 focus:ring-[#CCFF00]/30 transition"></textarea>
            </div>
            <button type="submit" class="btn-shimmer w-full rounded-full bg-[#09090B] text-[#CCFF00] py-2.5 text-xs font-extrabold hover:opacity-95 active:scale-[0.98] transition cursor-pointer shadow-md">
                + Tambah Tiket Revisi
            </button>
        </form>
    </div>

    {{-- Revision Tickets List --}}
    <div class="lg:col-span-8 space-y-5">
        @forelse($project->revisionTickets as $idx => $ticket)
            <div data-reveal data-reveal-delay="{{ min(200, $idx * 60) }}" class="rounded-[24px] bg-white border border-slate-200/90 p-6 shadow-sm hover:shadow-md transition">
                <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-extrabold uppercase {{ $ticket->is_resolved ? 'bg-[#CCFF00] text-[#09090B]' : 'bg-amber-100 text-amber-900' }}">
                            <x-icon name="{{ $ticket->is_resolved ? 'check' : 'activity' }}" class="w-3 h-3" />
                            {{ $ticket->is_resolved ? 'RESOLVED' : 'TERBUKA' }}
                        </span>
                        <span class="text-xs font-bold text-slate-700">Penguji: {{ $ticket->examiner_name }}</span>
                    </div>
                    <span class="text-[11px] text-slate-400 font-mono">{{ $ticket->created_at->format('d M Y H:i') }}</span>
                </div>

                <p class="mt-3 text-sm font-extrabold text-[#09090B] leading-relaxed">{{ $ticket->issue_description }}</p>

                {{-- Fetch Git Commit Diff Form --}}
                <form method="POST" action="{{ route('revisions.fetch-diff', [$project, $ticket]) }}" class="mt-4 flex flex-col sm:flex-row gap-2">
                    @csrf
                    <input type="text" name="github_commit_sha" value="{{ $ticket->github_commit_sha }}"
                           placeholder="Masukkan GitHub Commit SHA (mis. 8f3a91c)"
                           class="flex-1 rounded-xl border border-slate-300 bg-slate-50/60 px-3.5 py-2.5 text-xs font-mono focus:bg-white focus:outline-none focus:border-[#09090B] transition">
                    <button type="submit"
                            data-tip-title="Ambil Kode Perubahan dari GitHub"
                            data-tip="Tempel kode Commit SHA dari GitHub lalu klik ini—sistem otomatis menarik baris kode yang ditambah/diubah."
                            class="btn-shimmer inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-full bg-[#07133B] text-[#CCFF00] text-xs font-extrabold hover:opacity-95 active:scale-95 transition cursor-pointer shrink-0 group">
                        <span>Tarik Git Diff dari GitHub</span>
                        <x-icon name="refresh" class="w-3.5 h-3.5 transition-transform duration-300 group-hover:rotate-180" />
                    </button>
                </form>

                {{-- Interactive Before / After Comparison Slider when both screenshots exist --}}
                @if($ticket->before_image_path && $ticket->after_image_path)
                    <div class="mt-4 rounded-2xl border border-slate-200 bg-[#09090B] p-3">
                        <div class="flex items-center justify-between text-[10px] font-extrabold uppercase tracking-wider text-slate-300 mb-2 px-1">
                            <span class="text-amber-300">← BEFORE</span>
                            <span class="text-[#CCFF00]">Geser Untuk Bandingkan</span>
                            <span class="text-emerald-300">AFTER →</span>
                        </div>
                        <div class="ba-compare relative h-56 sm:h-64 rounded-xl bg-slate-900" data-ba-compare>
                            <img src="{{ route('revisions.image', [$project, $ticket, 'before']) }}" alt="Before" class="absolute inset-0 h-full w-full object-cover">
                            <div class="ba-compare-after" style="clip-path: inset(0 0 0 50%);">
                                <img src="{{ route('revisions.image', [$project, $ticket, 'after']) }}" alt="After" class="h-full w-full object-cover">
                            </div>
                            <div class="ba-compare-handle" style="left: 50%;">
                                <span class="absolute top-1/2 -translate-y-1/2 -translate-x-1/2 h-8 w-8 rounded-full bg-[#09090B] border-2 border-[#CCFF00] text-[#CCFF00] flex items-center justify-center text-[10px] font-black shadow-lg">↔</span>
                            </div>
                            <input type="range" min="0" max="100" value="50" data-ba-range aria-label="Bandingkan gambar sebelum dan sesudah"
                                   class="absolute inset-0 w-full h-full opacity-0 cursor-ew-resize z-10">
                        </div>
                    </div>
                @endif

                {{-- Update Resolution, Before-After Images & Diff --}}
                <form method="POST" action="{{ route('revisions.update', [$project, $ticket]) }}" enctype="multipart/form-data" class="mt-4 space-y-4">
                    @csrf
                    <input type="hidden" name="github_commit_sha" value="{{ $ticket->github_commit_sha }}">

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div class="rounded-2xl bg-[#F6F8FB] p-3.5 border border-slate-200 hover:border-[#09090B] transition">
                            <label class="block text-[11px] font-extrabold text-slate-700 mb-2">Screenshot BEFORE</label>
                            @if($ticket->before_image_path)
                                <img src="{{ route('revisions.image', [$project, $ticket, 'before']) }}" alt="Before" class="rounded-xl border border-slate-200 mb-2 max-h-40 w-full object-cover">
                            @endif
                            <input type="file" name="before_image" accept="image/png,image/jpeg" class="text-[11px] w-full file:mr-2.5 file:py-1 file:px-3 file:rounded-full file:border-0 file:text-[10px] file:font-bold file:bg-[#09090B] file:text-[#CCFF00] cursor-pointer">
                        </div>

                        <div class="rounded-2xl bg-[#F6F8FB] p-3.5 border border-slate-200 hover:border-[#09090B] transition">
                            <label class="block text-[11px] font-extrabold text-slate-700 mb-2">Screenshot AFTER</label>
                            @if($ticket->after_image_path)
                                <img src="{{ route('revisions.image', [$project, $ticket, 'after']) }}" alt="After" class="rounded-xl border border-slate-200 mb-2 max-h-40 w-full object-cover">
                            @endif
                            <input type="file" name="after_image" accept="image/png,image/jpeg" class="text-[11px] w-full file:mr-2.5 file:py-1 file:px-3 file:rounded-full file:border-0 file:text-[10px] file:font-bold file:bg-[#09090B] file:text-[#CCFF00] cursor-pointer">
                        </div>
                    </div>

                    <div class="rounded-2xl overflow-hidden border border-slate-800 bg-[#09090B]">
                        <div class="flex items-center justify-between px-3.5 py-2 bg-white/[0.05] border-b border-white/10 text-[10px] font-mono text-slate-300">
                            <span class="inline-flex items-center gap-1.5 font-bold text-[#CCFF00]">
                                <x-icon name="terminal" class="w-3.5 h-3.5" />
                                <span>Potongan Git Diff</span>
                            </span>
                            @if($ticket->github_commit_sha)
                                <span class="px-2 py-0.5 rounded bg-white/10 text-slate-200">{{ substr($ticket->github_commit_sha, 0, 10) }}</span>
                            @endif
                        </div>
                        <textarea name="code_diff_snippet" rows="5" class="w-full bg-[#09090B] text-slate-100 font-mono text-[11px] p-3.5 focus:outline-none">{{ $ticket->code_diff_snippet }}</textarea>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Catatan Tindak Lanjut Murid</label>
                        <input type="text" name="resolution_notes" value="{{ $ticket->resolution_notes }}" placeholder="Jelaskan perbaikan yang telah dilakukan..."
                               class="w-full rounded-xl border border-slate-300 bg-slate-50/60 px-3.5 py-2.5 text-xs focus:bg-white focus:outline-none focus:border-[#09090B] transition">
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                        <label class="inline-flex items-center gap-2 text-xs font-bold text-[#09090B] cursor-pointer">
                            <input type="checkbox" name="is_resolved" value="1" @checked($ticket->is_resolved) class="h-4 w-4 accent-[#09090B]">
                            Tandai Revisi Selesai (Resolved)
                        </label>
                        <button type="submit" class="btn-shimmer px-5 py-2.5 rounded-full bg-[#CCFF00] text-[#09090B] text-xs font-extrabold hover:brightness-95 active:scale-95 transition cursor-pointer shadow-sm">
                            Simpan Bukti Revisi
                        </button>
                    </div>
                </form>
            </div>
        @empty
            <div data-reveal="zoom" class="rounded-[24px] bg-white border-2 border-dashed border-slate-300 p-12 text-center">
                <div class="mx-auto h-12 w-12 rounded-2xl bg-slate-100 text-slate-600 flex items-center justify-center mb-3">
                    <x-icon name="git-commit" class="w-6 h-6" />
                </div>
                <p class="text-sm font-extrabold text-slate-700">Belum ada tiket revisi untuk proyek ini.</p>
                <p class="text-xs text-slate-400 mt-1">Tambahkan catatan revisi di sebelah kiri jika ada masukan dari penguji sidang.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
