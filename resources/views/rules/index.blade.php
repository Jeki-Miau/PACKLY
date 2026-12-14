@extends('layouts.app')

@section('title', 'Dynamic Rule Engine — SKL-Validator')

@section('content')
<div class="mb-7 flex flex-col sm:flex-row sm:items-end justify-between gap-4" data-reveal>
    <div>
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#CCFF00] text-[#09090B] text-[10px] font-extrabold uppercase tracking-wider shadow-xs">
            <x-icon name="sliders" class="w-3 h-3" />
            <span>Kaprog Console</span>
        </span>
        <h1 class="mt-2.5 text-2xl sm:text-3xl font-extrabold tracking-tight">Dynamic Rule Engine per Jurusan</h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">Konfigurasi pola penamaan file, durasi video, resolusi minimal, trek audio, dan syarat artefak tanpa ubah kode.</p>
    </div>
    @if(!auth()->user()->isKaprog())
        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-amber-100 border border-amber-200 text-amber-900 text-xs font-bold">
            <x-icon name="lock" class="w-3.5 h-3.5" />
            <span>Mode Baca — Login sebagai Kaprog untuk mengubah aturan</span>
        </span>
    @endif
</div>

<div class="grid lg:grid-cols-12 gap-6 items-start">
    {{-- Add New Department Rule (Kaprog Only) --}}
    @if(auth()->user()->isKaprog())
        <div data-reveal="left" class="lg:col-span-4 relative overflow-hidden rounded-[26px] bg-gradient-to-b from-[#040B24] via-[#07133B] to-[#0E2EA8] text-white p-6 shadow-[0_22px_50px_rgba(4,11,36,0.25)] border border-white/10">
            <div class="pointer-events-none absolute inset-0 bg-grid-navy opacity-55"></div>
            <div class="pointer-events-none absolute -top-14 -right-14 w-44 h-44 rounded-full bg-[#CCFF00]/15 blur-3xl animate-aurora"></div>

            <div class="relative">
                <div class="inline-flex items-center gap-1.5 text-[10px] font-extrabold uppercase tracking-widest text-[#CCFF00]">
                    <x-icon name="sparkles" class="w-3.5 h-3.5" />
                    <span>Konfigurasi Baru</span>
                </div>
                <h2 class="mt-1.5 text-lg font-extrabold">Tambah Jurusan / Rubrik</h2>
                <form method="POST" action="{{ route('rules.store') }}" class="mt-4 space-y-3 text-xs">
                    @csrf
                    <div class="grid grid-cols-3 gap-2">
                        <div>
                            <label class="block text-[10px] font-bold text-slate-300 mb-1">Kode</label>
                            <input type="text" name="department_code" required placeholder="SIJA" class="w-full rounded-xl bg-white/10 border border-white/20 px-3 py-2 text-white uppercase focus:outline-none focus:border-[#CCFF00] transition">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-[10px] font-bold text-slate-300 mb-1">Nama Jurusan</label>
                            <input type="text" name="department_name" required placeholder="Sistem Informasi Jaringan" class="w-full rounded-xl bg-white/10 border border-white/20 px-3 py-2 text-white focus:outline-none focus:border-[#CCFF00] transition">
                        </div>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-300 mb-1">Pola Penamaan Baku</label>
                        <input type="text" name="naming_pattern" value="[{NISN}]_{NAME}_{PROJECT}" required class="w-full rounded-xl bg-white/10 border border-white/20 px-3 py-2 font-mono text-[#CCFF00] focus:outline-none focus:border-[#CCFF00] transition">
                    </div>
                    <div class="grid grid-cols-3 gap-2">
                        <div>
                            <label class="block text-[10px] font-bold text-slate-300 mb-1">Max MB</label>
                            <input type="number" name="max_video_mb" value="150" required class="w-full rounded-xl bg-white/10 border border-white/20 px-2.5 py-2 text-white focus:outline-none focus:border-[#CCFF00] transition">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-300 mb-1">Min Detik</label>
                            <input type="number" name="min_video_sec" value="60" required class="w-full rounded-xl bg-white/10 border border-white/20 px-2.5 py-2 text-white focus:outline-none focus:border-[#CCFF00] transition">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-300 mb-1">Max Detik</label>
                            <input type="number" name="max_video_sec" value="300" required class="w-full rounded-xl bg-white/10 border border-white/20 px-2.5 py-2 text-white focus:outline-none focus:border-[#CCFF00] transition">
                        </div>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-300 mb-1">Resolusi Minimal</label>
                        <select name="min_resolution_height" class="w-full rounded-xl bg-white/10 border border-white/20 px-3 py-2 text-white focus:outline-none focus:border-[#CCFF00] transition">
                            <option value="720" class="text-[#09090B]">720p (HD)</option>
                            <option value="1080" class="text-[#09090B]">1080p (Full HD)</option>
                            <option value="480" class="text-[#09090B]">480p</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-300 mb-1">Artefak Wajib</label>
                        <div class="space-y-1.5 bg-white/[0.07] border border-white/10 rounded-xl p-3">
                            @foreach($artifactLabels as $key => $label)
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" name="required_artifacts[]" value="{{ $key }}" @checked(in_array($key, ['video_demo', 'documentation'])) class="accent-[#CCFF00]">
                                    <span>{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="flex gap-4 pt-1">
                        <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="require_audio_track" value="1" checked class="accent-[#CCFF00]"> Wajib Audio</label>
                        <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="require_readme" value="1" checked class="accent-[#CCFF00]"> Wajib README</label>
                    </div>
                    <button type="submit" class="btn-shimmer w-full rounded-full bg-[#CCFF00] text-[#09090B] py-3 font-extrabold hover:brightness-95 active:scale-[0.98] transition cursor-pointer shadow-[0_10px_24px_rgba(204,255,0,0.28)]">
                        + Simpan Aturan Baru
                    </button>
                </form>
            </div>
        </div>
    @endif

    {{-- Existing Department Rules --}}
    <div class="{{ auth()->user()->isKaprog() ? 'lg:col-span-8' : 'lg:col-span-12' }} space-y-4">
        @foreach($rules as $idx => $rule)
            <div data-reveal data-reveal-delay="{{ min(200, $idx * 60) }}" data-spotlight style="--spotlight-color: rgba(14, 46, 168, 0.07)"
                 class="rounded-[24px] bg-white border border-slate-200/90 p-6 shadow-sm hover:border-[#09090B] hover:shadow-lg transition duration-300">
                <form method="POST" action="{{ route('rules.update', $rule) }}">
                    @csrf
                    @method('PUT')
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-4 pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-2.5">
                            <span class="px-3 py-1 rounded-full bg-[#09090B] text-[#CCFF00] text-xs font-extrabold">{{ $rule->department_code }}</span>
                            <h3 class="text-base font-extrabold">{{ $rule->department_name }}</h3>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-slate-100 text-xs font-bold text-slate-600">{{ $rule->projects_count }} proyek aktif</span>
                    </div>

                    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs">
                        <div class="sm:col-span-2" data-tip-title="Format Nama File Otomatis" data-tip="Template penamaan file baku saat murid upload. Variabel {NISN}, {NAME}, {PROJECT} otomatis diisi sistem.">
                            <label class="block text-[10px] font-bold uppercase text-slate-400 mb-1">Pola Penamaan</label>
                            <input type="text" name="naming_pattern" value="{{ $rule->naming_pattern }}" @disabled(!auth()->user()->isKaprog())
                                   class="w-full rounded-xl border border-slate-300 bg-slate-50/60 px-3 py-2 font-mono text-xs focus:bg-white focus:outline-none focus:border-[#09090B] transition">
                            <input type="hidden" name="department_code" value="{{ $rule->department_code }}">
                            <input type="hidden" name="department_name" value="{{ $rule->department_name }}">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-slate-400 mb-1">Max Video (MB)</label>
                            <input type="number" name="max_video_mb" value="{{ $rule->max_video_mb }}" @disabled(!auth()->user()->isKaprog())
                                   class="w-full rounded-xl border border-slate-300 bg-slate-50/60 px-3 py-2 font-bold focus:bg-white focus:outline-none focus:border-[#09090B] transition">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-slate-400 mb-1">Resolusi Min</label>
                            <select name="min_resolution_height" @disabled(!auth()->user()->isKaprog()) class="w-full rounded-xl border border-slate-300 bg-slate-50/60 px-3 py-2 font-bold focus:bg-white focus:outline-none focus:border-[#09090B] transition">
                                <option value="480" @selected($rule->min_resolution_height === 480)>480p</option>
                                <option value="720" @selected($rule->min_resolution_height === 720)>720p</option>
                                <option value="1080" @selected($rule->min_resolution_height === 1080)>1080p</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-slate-400 mb-1">Durasi Min (s)</label>
                            <input type="number" name="min_video_sec" value="{{ $rule->min_video_sec }}" @disabled(!auth()->user()->isKaprog())
                                   class="w-full rounded-xl border border-slate-300 bg-slate-50/60 px-3 py-2 font-bold focus:bg-white focus:outline-none focus:border-[#09090B] transition">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-slate-400 mb-1">Durasi Max (s)</label>
                            <input type="number" name="max_video_sec" value="{{ $rule->max_video_sec }}" @disabled(!auth()->user()->isKaprog())
                                   class="w-full rounded-xl border border-slate-300 bg-slate-50/60 px-3 py-2 font-bold focus:bg-white focus:outline-none focus:border-[#09090B] transition">
                        </div>
                        <div class="sm:col-span-2 flex flex-wrap items-center gap-5 pt-4">
                            <label class="inline-flex items-center gap-2 font-bold cursor-pointer" data-tip-title="Wajib Ada Suara" data-tip="Jika dicentang, video demo yang bisu / tidak ada trek audio otomatis ditolak oleh sistem.">
                                <input type="checkbox" name="require_audio_track" value="1" @checked($rule->require_audio_track) @disabled(!auth()->user()->isKaprog()) class="h-4 w-4 accent-[#09090B]">
                                Wajib Audio Video
                            </label>
                            <label class="inline-flex items-center gap-2 font-bold cursor-pointer" data-tip-title="Wajib File README.md" data-tip="Jika dicentang, repo GitHub murid harus bersifat publik dan punya file README.md.">
                                <input type="checkbox" name="require_readme" value="1" @checked($rule->require_readme) @disabled(!auth()->user()->isKaprog()) class="h-4 w-4 accent-[#09090B]">
                                Wajib GitHub README
                            </label>
                        </div>
                    </div>

                    <div class="mt-4">
                        <span class="block text-[10px] font-bold uppercase text-slate-400 mb-2">Artefak Wajib</span>
                        <div class="flex flex-wrap gap-2">
                            @foreach($artifactLabels as $key => $label)
                                <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full border border-slate-200 bg-[#F6F8FB] hover:border-[#09090B] text-[11px] font-bold cursor-pointer transition">
                                    <input type="checkbox" name="required_artifacts[]" value="{{ $key }}"
                                           @checked(in_array($key, $rule->required_artifacts ?? []))
                                           @disabled(!auth()->user()->isKaprog()) class="accent-[#09090B]">
                                    <span>{{ $key }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    @if(auth()->user()->isKaprog())
                        <div class="mt-5 flex justify-end gap-2">
                            <button type="submit" class="btn-shimmer px-5 py-2.5 rounded-full bg-[#09090B] text-[#CCFF00] text-xs font-extrabold hover:opacity-95 active:scale-95 transition cursor-pointer shadow-sm">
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
