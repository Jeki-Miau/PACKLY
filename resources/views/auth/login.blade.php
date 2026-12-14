@extends('layouts.app')

@section('title', 'Masuk — SKL-Validator')

@section('content')
<div class="max-w-4xl mx-auto grid md:grid-cols-12 gap-6 items-stretch">
    {{-- Left Login Form --}}
    <div class="md:col-span-7 rounded-[26px] bg-white border border-slate-200 p-7 sm:p-8 shadow-sm">
        <span class="inline-block px-3 py-1 rounded-full bg-[#CCFF00] text-[#09090B] text-[11px] font-extrabold uppercase tracking-wider">SKL-Validator Access</span>
        <h1 class="mt-3 text-2xl font-extrabold tracking-tight">Masuk ke Hub Pengumpulan SKL</h1>
        <p class="mt-1 text-xs text-slate-500">Gunakan akun sekolah atau uji langsung semua peran lewat akun demo.</p>

        <form method="POST" action="{{ route('login.post') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Email Sekolah</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#07133B]">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Kata Sandi</label>
                <input type="password" name="password" required
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#07133B]">
            </div>
            <div class="flex items-center justify-between text-xs">
                <label class="inline-flex items-center gap-2 text-slate-600">
                    <input type="checkbox" name="remember" class="accent-[#07133B]"> Ingat saya
                </label>
                <a href="{{ route('register') }}" class="font-bold text-[#0E2EA8] hover:underline">Daftar Akun Baru</a>
            </div>
            <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-full bg-[#09090B] text-[#CCFF00] py-3 text-xs font-extrabold hover:opacity-90 transition cursor-pointer">
                <span>Masuk Sekarang</span>
                <x-icon name="arrow-up-right" class="w-3.5 h-3.5" />
            </button>
        </form>

        <div class="mt-4">
            <a href="{{ route('auth.google') }}"
               class="w-full inline-flex items-center justify-center gap-2 rounded-full border border-slate-300 py-2.5 text-xs font-bold text-[#09090B] hover:bg-slate-50 transition">
                <span>G</span>
                <span>Lanjutkan dengan Google OAuth</span>
            </a>
        </div>
    </div>

    {{-- Right 1-Click Demo Role Switcher --}}
    <div class="md:col-span-5 rounded-[26px] bg-gradient-to-b from-[#040B24] to-[#0E2EA8] text-white p-7 flex flex-col justify-between">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-widest text-[#CCFF00]">1-Klik Demo Role</span>
            <h2 class="mt-2 text-xl font-extrabold">Uji Semua Alur Peran</h2>
            <p class="mt-1 text-xs text-slate-300 leading-relaxed">
                Klik salah satu peran di bawah untuk langsung masuk dan mencoba Linter, Chunk Upload, Revisi Git Diff, dan Rule Engine.
            </p>

            <div class="mt-5 space-y-2.5">
                <form method="POST" action="{{ route('demo.login') }}">
                    @csrf
                    <input type="hidden" name="preset" value="student_rpl">
                    <button type="submit"
                            data-tip-title="Demo Murid RPL"
                            data-tip="Langsung masuk sebagai Rafi (murid RPL) untuk melihat contoh proyek yang sudah lolos & punya Kartu QR."
                            class="w-full text-left rounded-2xl bg-white/10 hover:bg-[#CCFF00] hover:text-[#09090B] border border-white/15 px-4 py-3 transition cursor-pointer group">
                        <div class="flex items-center justify-between text-xs font-extrabold">
                            <span>Murid RPL · Rafi Pratama</span>
                            <x-icon name="arrow-up-right" class="w-3.5 h-3.5" />
                        </div>
                        <div class="text-[11px] text-slate-300 group-hover:text-[#09090B]/80">NISN 0074819201 · Proyek Lulus &amp; QR Card</div>
                    </button>
                </form>

                <form method="POST" action="{{ route('demo.login') }}">
                    @csrf
                    <input type="hidden" name="preset" value="student_tkj">
                    <button type="submit"
                            data-tip-title="Demo Murid TKJ"
                            data-tip="Langsung masuk sebagai Nadia (murid TKJ) untuk melihat contoh video gagal validasi karena tidak ada suara."
                            class="w-full text-left rounded-2xl bg-white/10 hover:bg-[#CCFF00] hover:text-[#09090B] border border-white/15 px-4 py-3 transition cursor-pointer group">
                        <div class="flex items-center justify-between text-xs font-extrabold">
                            <span>Murid TKJ · Nadia Kusuma</span>
                            <x-icon name="arrow-up-right" class="w-3.5 h-3.5" />
                        </div>
                        <div class="text-[11px] text-slate-300 group-hover:text-[#09090B]/80">NISN 0074819288 · Perlu Revisi Video Audio</div>
                    </button>
                </form>

                <form method="POST" action="{{ route('demo.login') }}">
                    @csrf
                    <input type="hidden" name="preset" value="examiner">
                    <button type="submit"
                            data-tip-title="Demo Guru Penguji"
                            data-tip="Masuk sebagai Penguji untuk menilai kesiapan semua proyek murid, menulis revisi, dan memberi ACC sidang."
                            class="w-full text-left rounded-2xl bg-white/10 hover:bg-[#CCFF00] hover:text-[#09090B] border border-white/15 px-4 py-3 transition cursor-pointer group">
                        <div class="flex items-center justify-between text-xs font-extrabold">
                            <span>Penguji Sidang · Budi Santoso</span>
                            <x-icon name="arrow-up-right" class="w-3.5 h-3.5" />
                        </div>
                        <div class="text-[11px] text-slate-300 group-hover:text-[#09090B]/80">Review Artefak, Tiket Revisi &amp; ACC Sidang</div>
                    </button>
                </form>

                <form method="POST" action="{{ route('demo.login') }}">
                    @csrf
                    <input type="hidden" name="preset" value="kaprog">
                    <button type="submit"
                            data-tip-title="Demo Kaprog / Admin"
                            data-tip="Masuk sebagai Kaprog untuk mengubah aturan tiap jurusan (durasi video, ukuran file, pola penamaan) tanpa ngoding."
                            class="w-full text-left rounded-2xl bg-white/10 hover:bg-[#CCFF00] hover:text-[#09090B] border border-white/15 px-4 py-3 transition cursor-pointer group">
                        <div class="flex items-center justify-between text-xs font-extrabold">
                            <span>Kaprog / Admin · Dian Purnama</span>
                            <x-icon name="arrow-up-right" class="w-3.5 h-3.5" />
                        </div>
                        <div class="text-[11px] text-slate-300 group-hover:text-[#09090B]/80">Konfigurasi Dynamic Rule Engine Tiap Jurusan</div>
                    </button>
                </form>
            </div>
        </div>
        <div class="mt-5 text-[11px] text-slate-300">Password default akun demo: <code class="text-[#CCFF00]">password</code></div>
    </div>
</div>
@endsection
