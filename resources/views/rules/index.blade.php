@extends('layouts.app')

@section('title', 'Dynamic Rule Engine — SKL-Validator')

@section('content')
<div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <span class="inline-block px-3 py-1 rounded-full bg-[#CCFF00] text-[#09090B] text-[11px] font-extrabold uppercase">Kaprog Console</span>
        <h1 class="mt-2 text-2xl sm:text-3xl font-extrabold tracking-tight">Dynamic Rule Engine per Jurusan</h1>
        <p class="text-xs text-slate-500 mt-1">Konfigurasi pola penamaan file, durasi video, resolusi minimal, trek audio, dan syarat artefak tanpa ubah kode.</p>
    </div>
    @if(!auth()->user()->isKaprog())
        <span class="px-4 py-2 rounded-full bg-amber-100 text-amber-900 text-xs font-bold">Mode Baca — Login sebagai Kaprog untuk mengubah aturan</span>
    @endif
</div>

<div class="grid lg:grid-cols-12 gap-6 items-start">
    {{-- Add New Department Rule (Kaprog Only) --}}
    @if(auth()->user()->isKaprog())
        <div class="lg:col-span-4 rounded-[24px] bg-gradient-to-b from-[#040B24] to-[#0E2EA8] text-white p-6 shadow-lg">
            <h2 class="text-lg font-extrabold">Tambah Jurusan / Rubrik</h2>
            <form method="POST" action="{{ route('rules.store') }}" class="mt-4 space-y-3 text-xs">
                @csrf
                <div class="grid grid-cols-3 gap-2">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-300 mb-1">Kode</label>
                        <input type="text" name="department_code" required placeholder="SIJA" class="w-full rounded-xl bg-white/10 border border-white/20 px-3 py-2 text-white uppercase">
                    </div>
                    <div class="col-span-2">
                        <label class="block text-[10px] font-bold text-slate-300 mb-1">Nama Jurusan</label>
                        <input type="text" name="department_name" required placeholder="Sistem Informasi Jaringan" class="w-full rounded-xl bg-white/10 border border-white/20 px-3 py-2 text-white">
                    </div>
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-300 mb-1">Pola Penamaan Baku</label>
                    <input type="text" name="naming_pattern" value="[{NISN}]_{NAME}_{PROJECT}" required class="w-full rounded-xl bg-white/10 border border-white/20 px-3 py-2 font-mono text-[#CCFF00]">
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-300 mb-1">Max MB</label>
                        <input type="number" name="max_video_mb" value="150" required class="w-full rounded-xl bg-white/10 border border-white/20 px-2.5 py-2 text-white">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-300 mb-1">Min Detik</label>
                        <input type="number" name="min_video_sec" value="60" required class="w-full rounded-xl bg-white/10 border border-white/20 px-2.5 py-2 text-white">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-300 mb-1">Max Detik</label>
                        <input type="number" name="max_video_sec" value="300" required class="w-full rounded-xl bg-white/10 border border-white/20 px-2.5 py-2 text-white">
                    </div>
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-300 mb-1">Resolusi Minimal</label>
                    <select name="min_resolution_height" class="w-full rounded-xl bg-white/10 border border-white/20 px-3 py-2 text-white">
                        <option value="720" class="text-[#09090B]">720p (HD)</option>
                        <option value="1080" class="text-[#09090B]">1080p (Full HD)</option>
                        <option value="480" class="text-[#09090B]">480p</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-300 mb-1">Artefak Wajib</label>
                    <div class="space-y-1.5 bg-white/5 rounded-xl p-3">
                        @foreach($artifactLabels as $key => $label)
                            <label class="flex items-center gap-2">
                                <input type="checkbox" name="required_artifacts[]" value="{{ $key }}" @checked(in_array($key, ['video_demo', 'documentation'])) class="accent-[#CCFF00]">
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <div class="flex gap-4 pt-1">
                    <label class="flex items-center gap-2"><input type="checkbox" name="require_audio_track" value="1" checked class="accent-[#CCFF00]"> Wajib Audio</label>
                    <label class="flex items-center gap-2"><input type="checkbox" name="require_readme" value="1" checked class="accent-[#CCFF00]"> Wajib README</label>
                </div>
                <button type="submit" class="w-full rounded-full bg-[#CCFF00] text-[#09090B] py-2.5 font-extrabold cursor-pointer">
                    + Simpan Aturan Baru
                </button>
            </form>
        </div>
    @endif

    {{-- Existing Department Rules --}}
    <div class="{{ auth()->user()->isKaprog() ? 'lg:col-span-8' : 'lg:col-span-12' }} space-y-4">
        @foreach($rules as $rule)
            <div class="rounded-[24px] bg-white border border-slate-200 p-6 shadow-sm">
                <form method="POST" action="{{ route('rules.update', $rule) }}">
                    @csrf
                    @method('PUT')
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                        <div class="flex items-center gap-2.5">
                            <span class="px-3 py-1 rounded-full bg-[#09090B] text-[#CCFF00] text-xs font-extrabold">{{ $rule->department_code }}</span>
                            <h3 class="text-base font-extrabold">{{ $rule->department_name }}</h3>
                        </div>
                        <span class="text-xs font-semibold text-slate-500">{{ $rule->projects_count }} proyek aktif</span>
                    </div>

                    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs">
                        <div class="sm:col-span-2" data-tip-title="Format Nama File Otomatis" data-tip="Template penamaan file baku saat murid upload. Variabel {NISN}, {NAME}, {PROJECT} otomatis diisi sistem.">
                            <label class="block text-[10px] font-bold uppercase text-slate-400 mb-1">Pola Penamaan</label>
                            <input type="text" name="naming_pattern" value="{{ $rule->naming_pattern }}" @disabled(!auth()->user()->isKaprog())
                                   class="w-full rounded-xl border border-slate-300 px-3 py-2 font-mono text-xs">
                            <input type="hidden" name="department_code" value="{{ $rule->department_code }}">
                            <input type="hidden" name="department_name" value="{{ $rule->department_name }}">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-slate-400 mb-1">Max Video (MB)</label>
                            <input type="number" name="max_video_mb" value="{{ $rule->max_video_mb }}" @disabled(!auth()->user()->isKaprog())
                                   class="w-full rounded-xl border border-slate-300 px-3 py-2">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-slate-400 mb-1">Resolusi Min</label>
                            <select name="min_resolution_height" @disabled(!auth()->user()->isKaprog()) class="w-full rounded-xl border border-slate-300 px-3 py-2">
                                <option value="480" @selected($rule->min_resolution_height === 480)>480p</option>
                                <option value="720" @selected($rule->min_resolution_height === 720)>720p</option>
                                <option value="1080" @selected($rule->min_resolution_height === 1080)>1080p</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-slate-400 mb-1">Durasi Min (s)</label>
                            <input type="number" name="min_video_sec" value="{{ $rule->min_video_sec }}" @disabled(!auth()->user()->isKaprog())
                                   class="w-full rounded-xl border border-slate-300 px-3 py-2">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-slate-400 mb-1">Durasi Max (s)</label>
                            <input type="number" name="max_video_sec" value="{{ $rule->max_video_sec }}" @disabled(!auth()->user()->isKaprog())
                                   class="w-full rounded-xl border border-slate-300 px-3 py-2">
                        </div>
                        <div class="sm:col-span-2 flex items-center gap-5 pt-4">
                            <label class="inline-flex items-center gap-2 font-semibold" data-tip-title="Wajib Ada Suara" data-tip="Jika dicentang, video demo yang bisu / tidak ada trek audio otomatis ditolak oleh sistem.">
                                <input type="checkbox" name="require_audio_track" value="1" @checked($rule->require_audio_track) @disabled(!auth()->user()->isKaprog()) class="accent-[#09090B]">
                                Wajib Audio Video
                            </label>
                            <label class="inline-flex items-center gap-2 font-semibold" data-tip-title="Wajib File README.md" data-tip="Jika dicentang, repo GitHub murid harus bersifat publik dan punya file README.md.">
                                <input type="checkbox" name="require_readme" value="1" @checked($rule->require_readme) @disabled(!auth()->user()->isKaprog()) class="accent-[#09090B]">
                                Wajib GitHub README
                            </label>
                        </div>
                    </div>

                    <div class="mt-3">
                        <span class="block text-[10px] font-bold uppercase text-slate-400 mb-1.5">Artefak Wajib</span>
                        <div class="flex flex-wrap gap-2">
                            @foreach($artifactLabels as $key => $label)
                                <label class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border border-slate-200 bg-[#F6F8FB] text-[11px] font-semibold">
                                    <input type="checkbox" name="required_artifacts[]" value="{{ $key }}"
                                           @checked(in_array($key, $rule->required_artifacts ?? []))
                                           @disabled(!auth()->user()->isKaprog()) class="accent-[#09090B]">
                                    <span>{{ $key }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    @if(auth()->user()->isKaprog())
                        <div class="mt-4 flex justify-end gap-2">
                            <button type="submit" class="px-5 py-2 rounded-full bg-[#09090B] text-[#CCFF00] text-xs font-extrabold cursor-pointer">
                                Perbarui Aturan {{ $rule->department_code }}
                            </button>
                        </div>
                    @endif
                </form>
            </div>
        @endforeach
    </div>
</div>
@endsection
