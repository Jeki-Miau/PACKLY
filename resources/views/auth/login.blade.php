@extends('layouts.app')

@section('title', 'Masuk — SKL-Validator')

@section('content')
<div class="max-w-5xl mx-auto py-4 grid md:grid-cols-12 gap-6 items-stretch">
    {{-- Left Login Form --}}
    <div data-reveal="left" class="md:col-span-7 rounded-[28px] bg-white border border-slate-200/90 p-7 sm:p-9 shadow-[0_20px_50px_rgba(4,11,36,0.07)] flex flex-col justify-between">
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#CCFF00] text-[#09090B] text-[10px] font-extrabold uppercase tracking-wider">
                <x-icon name="lock" class="w-3 h-3" />
                <span>SKL-Validator Access</span>
            </span>
            <h1 class="mt-3.5 text-2xl sm:text-3xl font-extrabold tracking-tight">Masuk ke Hub Pengumpulan SKL</h1>
            <p class="mt-1.5 text-xs text-slate-500 leading-relaxed">Gunakan akun sekolah atau uji langsung semua peran lewat akun demo 1-klik di sebelah kanan.</p>

            <form method="POST" action="{{ route('login.post') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Email Sekolah</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                            <x-icon name="user" class="w-4 h-4" />
                        </span>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@sekolah.sch.id"
                               class="w-full rounded-2xl border border-slate-300 bg-slate-50/50 pl-10 pr-4 py-3 text-sm font-medium focus:bg-white focus:outline-none focus:border-[#07133B] focus:ring-4 focus:ring-[#CCFF00]/35 transition">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                            <x-icon name="lock" class="w-4 h-4" />
                        </span>
                        <input type="password" name="password" required placeholder="••••••••"
                               class="w-full rounded-2xl border border-slate-300 bg-slate-50/50 pl-10 pr-4 py-3 text-sm font-medium focus:bg-white focus:outline-none focus:border-[#07133B] focus:ring-4 focus:ring-[#CCFF00]/35 transition">
                    </div>
                </div>
                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="inline-flex items-center gap-2 text-slate-600 font-medium cursor-pointer">
                        <input type="checkbox" name="remember" class="h-4 w-4 rounded accent-[#07133B]"> Ingat saya
                    </label>
                    <a href="{{ route('register') }}" class="font-extrabold text-[#0E2EA8] hover:underline">Daftar Akun Baru →</a>
                </div>
                <button type="submit" class="btn-shimmer w-full inline-flex items-center justify-center gap-2 rounded-full bg-[#09090B] text-[#CCFF00] py-3.5 text-xs font-extrabold hover:opacity-95 active:scale-[0.99] transition cursor-pointer shadow-lg">
                    <span>Masuk Sekarang</span>
                    <x-icon name="arrow-up-right" class="w-4 h-4" />
                </button>
            </form>

            <div class="mt-5 flex items-center gap-3 text-[11px] text-slate-400 font-semibold">
                <span class="h-px flex-1 bg-slate-200"></span>
                <span>atau masuk cepat</span>
                <span class="h-px flex-1 bg-slate-200"></span>
            </div>

            <div class="mt-4">
                <a href="{{ route('auth.google') }}"
                   class="w-full inline-flex items-center justify-center gap-2.5 rounded-full border border-slate-300 bg-white py-3 text-xs font-bold text-[#09090B] hover:bg-slate-50 hover:border-[#09090B] active:scale-[0.99] transition shadow-xs">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                        <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                    </svg>
                    <span>Lanjutkan dengan Google OAuth</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Right 1-Click Demo Role Switcher --}}
    <div data-reveal="right" data-reveal-delay="100" class="md:col-span-5 relative overflow-hidden rounded-[28px] bg-gradient-to-b from-[#040B24] via-[#07133B] to-[#0E2EA8] text-white p-7 flex flex-col justify-between shadow-[0_24px_54px_rgba(4,11,36,0.3)] border border-white/10">
        <div class="pointer-events-none absolute inset-0 bg-grid-navy opacity-60"></div>
        <div class="pointer-events-none absolute -top-16 -right-16 w-48 h-48 rounded-full bg-[#CCFF00]/20 blur-3xl animate-aurora"></div>

        <div class="relative">
            <span class="inline-flex items-center gap-2 text-[10px] font-extrabold uppercase tracking-widest text-[#CCFF00]">
                <span class="beacon-dot h-2 w-2 rounded-full bg-[#CCFF00] text-[#CCFF00]"></span>
                <span>1-Klik Demo Role</span>
            </span>
            <h2 class="mt-2.5 text-xl sm:text-2xl font-extrabold tracking-tight">Uji Semua Alur Peran</h2>
            <p class="mt-1.5 text-xs text-slate-300 leading-relaxed">
                Klik salah satu peran di bawah untuk langsung masuk dan mencoba Linter, Chunk Upload, Revisi Git Diff, dan Rule Engine.
            </p>

            <div class="mt-5 space-y-2.5">
                <form method="POST" action="{{ route('demo.login') }}">
                    @csrf
                    <input type="hidden" name="preset" value="student_rpl">
                    <button type="submit" data-spotlight
                            data-tip-title="Demo Murid RPL"
                            data-tip="Langsung masuk sebagai Rafi (murid RPL) untuk melihat contoh proyek yang sudah lolos & punya Kartu QR."
                            class="w-full text-left rounded-2xl bg-white/[0.09] hover:bg-[#CCFF00] hover:text-[#09090B] border border-white/15 hover:border-[#CCFF00] px-4 py-3.5 transition duration-200 hover:-translate-y-0.5 active:scale-[0.99] cursor-pointer group">
                        <div class="flex items-center justify-between text-xs font-extrabold">
                            <span class="inline-flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded-md bg-[#CCFF00] text-[#09090B] group-hover:bg-[#09090B] group-hover:text-[#CCFF00] text-[10px] font-black transition">RPL</span>
                                <span>Murid RPL · Rafi Pratama</span>
                            </span>
                            <x-icon name="arrow-up-right" class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5" />
                        </div>
                        <div class="mt-1 text-[11px] text-slate-300 group-hover:text-[#09090B]/80">NISN 0074819201 · Proyek Lulus &amp; QR Card</div>
                    </button>
                </form>

                <form method="POST" action="{{ route('demo.login') }}">
                    @csrf
                    <input type="hidden" name="preset" value="student_tkj">
                    <button type="submit" data-spotlight
                            data-tip-title="Demo Murid TKJ"
                            data-tip="Langsung masuk sebagai Nadia (murid TKJ) untuk melihat contoh video gagal validasi karena tidak ada suara."
                            class="w-full text-left rounded-2xl bg-white/[0.09] hover:bg-[#CCFF00] hover:text-[#09090B] border border-white/15 hover:border-[#CCFF00] px-4 py-3.5 transition duration-200 hover:-translate-y-0.5 active:scale-[0.99] cursor-pointer group">
                        <div class="flex items-center justify-between text-xs font-extrabold">
                            <span class="inline-flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded-md bg-amber-300 text-[#09090B] group-hover:bg-[#09090B] group-hover:text-[#CCFF00] text-[10px] font-black transition">TKJ</span>
                                <span>Murid TKJ · Nadia Kusuma</span>
                            </span>
                            <x-icon name="arrow-up-right" class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5" />
                        </div>
                        <div class="mt-1 text-[11px] text-slate-300 group-hover:text-[#09090B]/80">NISN 0074819288 · Perlu Revisi Video Audio</div>
                    </button>
                </form>

                <form method="POST" action="{{ route('demo.login') }}">
                    @csrf
                    <input type="hidden" name="preset" value="examiner">
                    <button type="submit" data-spotlight
                            data-tip-title="Demo Guru Penguji"
                            data-tip="Masuk sebagai Penguji untuk menilai kesiapan semua proyek murid, menulis revisi, dan memberi ACC sidang."
                            class="w-full text-left rounded-2xl bg-white/[0.09] hover:bg-[#CCFF00] hover:text-[#09090B] border border-white/15 hover:border-[#CCFF00] px-4 py-3.5 transition duration-200 hover:-translate-y-0.5 active:scale-[0.99] cursor-pointer group">
                        <div class="flex items-center justify-between text-xs font-extrabold">
                            <span class="inline-flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded-md bg-sky-300 text-[#09090B] group-hover:bg-[#09090B] group-hover:text-[#CCFF00] text-[10px] font-black transition">GURU</span>
                                <span>Penguji Sidang · Budi Santoso</span>
                            </span>
                            <x-icon name="arrow-up-right" class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5" />
                        </div>
                        <div class="mt-1 text-[11px] text-slate-300 group-hover:text-[#09090B]/80">Review Artefak, Tiket Revisi &amp; ACC Sidang</div>
                    </button>
                </form>

                <form method="POST" action="{{ route('demo.login') }}">
                    @csrf
                    <input type="hidden" name="preset" value="kaprog">
                    <button type="submit" data-spotlight
                            data-tip-title="Demo Kaprog / Admin"
                            data-tip="Masuk sebagai Kaprog untuk mengubah aturan tiap jurusan (durasi video, ukuran file, pola penamaan) tanpa ngoding."
                            class="w-full text-left rounded-2xl bg-white/[0.09] hover:bg-[#CCFF00] hover:text-[#09090B] border border-white/15 hover:border-[#CCFF00] px-4 py-3.5 transition duration-200 hover:-translate-y-0.5 active:scale-[0.99] cursor-pointer group">
                        <div class="flex items-center justify-between text-xs font-extrabold">
                            <span class="inline-flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded-md bg-white text-[#09090B] group-hover:bg-[#09090B] group-hover:text-[#CCFF00] text-[10px] font-black transition">ADMIN</span>
                                <span>Kaprog / Admin · Dian Purnama</span>
                            </span>
                            <x-icon name="arrow-up-right" class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5" />
                        </div>
                        <div class="mt-1 text-[11px] text-slate-300 group-hover:text-[#09090B]/80">Konfigurasi Dynamic Rule Engine Tiap Jurusan</div>
                    </button>
                </form>
            </div>
        </div>
        <div class="relative mt-5 pt-4 border-t border-white/10 flex items-center justify-between text-[11px] text-slate-300">
            <span>Password default demo:</span>
            <code class="px-2.5 py-0.5 rounded-md bg-black/30 text-[#CCFF00] font-bold">password</code>
        </div>
    </div>
</div>
@endsection
