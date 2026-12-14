@extends('layouts.app')

@section('title', 'Daftar Akun — SKL-Validator')

@section('content')
<div class="max-w-4xl mx-auto py-4 grid md:grid-cols-12 gap-6 items-stretch">
    {{-- Left Onboarding Highlight Panel --}}
    <div data-reveal="left" class="md:col-span-5 relative overflow-hidden rounded-[28px] bg-gradient-to-b from-[#040B24] via-[#07133B] to-[#0E2EA8] text-white p-7 flex flex-col justify-between shadow-xl border border-white/10">
        <div class="pointer-events-none absolute inset-0 bg-grid-navy opacity-60"></div>
        <div class="pointer-events-none absolute -bottom-16 -left-16 w-52 h-52 rounded-full bg-[#CCFF00]/20 blur-3xl animate-aurora"></div>

        <div class="relative">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#CCFF00] text-[#09090B] text-[10px] font-extrabold uppercase tracking-wider">
                <x-icon name="sparkles" class="w-3 h-3" />
                <span>Mulai Dalam 1 Menit</span>
            </span>
            <h2 class="mt-4 text-2xl font-extrabold tracking-tight leading-snug">
                Satu Akun Untuk<br>Semua Urusan SKL.
            </h2>
            <p class="mt-2 text-xs text-slate-300 leading-relaxed">
                Otomatis terhubung ke rubrik jurusanmu. Nama file langsung baku, video dicek otomatis, dan kartu sidang QR siap cetak.
            </p>

            <div class="mt-6 space-y-3 text-xs">
                <div class="flex items-start gap-3 rounded-2xl bg-white/[0.08] border border-white/10 p-3">
                    <span class="h-6 w-6 rounded-full bg-[#CCFF00] text-[#09090B] font-black text-[11px] flex items-center justify-center shrink-0">1</span>
                    <div>
                        <div class="font-extrabold">Pilih Jurusan &amp; Peran</div>
                        <div class="text-[11px] text-slate-300 mt-0.5">RPL, TKJ, DKV sebagai Murid, Penguji, atau Kaprog.</div>
                    </div>
                </div>
                <div class="flex items-start gap-3 rounded-2xl bg-white/[0.08] border border-white/10 p-3">
                    <span class="h-6 w-6 rounded-full bg-[#CCFF00] text-[#09090B] font-black text-[11px] flex items-center justify-center shrink-0">2</span>
                    <div>
                        <div class="font-extrabold">Upload Potongan 2 MB</div>
                        <div class="text-[11px] text-slate-300 mt-0.5">Hemat RAM, bisa dijeda dan dilanjutkan kapan saja.</div>
                    </div>
                </div>
                <div class="flex items-start gap-3 rounded-2xl bg-white/[0.08] border border-white/10 p-3">
                    <span class="h-6 w-6 rounded-full bg-[#CCFF00] text-[#09090B] font-black text-[11px] flex items-center justify-center shrink-0">3</span>
                    <div>
                        <div class="font-extrabold">Bundle ZIP + Kartu QR</div>
                        <div class="text-[11px] text-slate-300 mt-0.5">Disegel SHA-256 dan siap diverifikasi penguji.</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="relative mt-6 pt-4 border-t border-white/10 text-xs text-slate-300">
            Sudah punya akun? <a href="{{ route('login') }}" class="font-extrabold text-[#CCFF00] hover:underline">Masuk di sini →</a>
        </div>
    </div>

    {{-- Right Registration Form --}}
    <div data-reveal="right" data-reveal-delay="80" class="md:col-span-7 rounded-[28px] bg-white border border-slate-200 p-7 sm:p-8 shadow-[0_20px_50px_rgba(4,11,36,0.07)]">
        <span class="inline-block px-3 py-1 rounded-full bg-[#09090B] text-[#CCFF00] text-[10px] font-extrabold uppercase tracking-wider">Registrasi</span>
        <h1 class="mt-3 text-2xl font-extrabold tracking-tight">Buat Akun SKL-Validator</h1>
        <p class="mt-1 text-xs text-slate-500">Isi identitas singkat di bawah ini untuk masuk ke ruang kerja proyekmu.</p>

        <form method="POST" action="{{ route('register.post') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Rafi Pratama"
                       class="w-full rounded-2xl border border-slate-300 bg-slate-50/50 px-3.5 py-2.5 text-sm focus:bg-white focus:outline-none focus:border-[#07133B] focus:ring-4 focus:ring-[#CCFF00]/35 transition">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">NISN (untuk Murid)</label>
                    <input type="text" name="nisn" value="{{ old('nisn') }}" placeholder="0074819201"
                           class="w-full rounded-2xl border border-slate-300 bg-slate-50/50 px-3.5 py-2.5 text-sm focus:bg-white focus:outline-none focus:border-[#07133B] focus:ring-4 focus:ring-[#CCFF00]/35 transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Jurusan</label>
                    <select name="department_code" class="w-full rounded-2xl border border-slate-300 bg-slate-50/50 px-3.5 py-2.5 text-sm font-semibold focus:bg-white focus:outline-none focus:border-[#07133B] focus:ring-4 focus:ring-[#CCFF00]/35 transition">
                        <option value="RPL">RPL</option>
                        <option value="TKJ">TKJ</option>
                        <option value="DKV">DKV</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Peran</label>
                <select name="role" class="w-full rounded-2xl border border-slate-300 bg-slate-50/50 px-3.5 py-2.5 text-sm font-semibold focus:bg-white focus:outline-none focus:border-[#07133B] focus:ring-4 focus:ring-[#CCFF00]/35 transition">
                    <option value="student">Murid (Pengumpul Proyek SKL)</option>
                    <option value="examiner">Guru Penguji</option>
                    <option value="kaprog">Kaprog (Admin Rule Engine)</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@sekolah.sch.id"
                       class="w-full rounded-2xl border border-slate-300 bg-slate-50/50 px-3.5 py-2.5 text-sm focus:bg-white focus:outline-none focus:border-[#07133B] focus:ring-4 focus:ring-[#CCFF00]/35 transition">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi</label>
                    <input type="password" name="password" required placeholder="••••••••"
                           class="w-full rounded-2xl border border-slate-300 bg-slate-50/50 px-3.5 py-2.5 text-sm focus:bg-white focus:outline-none focus:border-[#07133B] focus:ring-4 focus:ring-[#CCFF00]/35 transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Konfirmasi Sandi</label>
                    <input type="password" name="password_confirmation" required placeholder="••••••••"
                           class="w-full rounded-2xl border border-slate-300 bg-slate-50/50 px-3.5 py-2.5 text-sm focus:bg-white focus:outline-none focus:border-[#07133B] focus:ring-4 focus:ring-[#CCFF00]/35 transition">
                </div>
            </div>
            <button type="submit" class="btn-shimmer w-full inline-flex items-center justify-center gap-2 rounded-full bg-[#09090B] text-[#CCFF00] py-3.5 text-xs font-extrabold hover:opacity-95 active:scale-[0.99] transition cursor-pointer shadow-lg">
                <span>Daftar &amp; Masuk Workspace</span>
                <x-icon name="arrow-up-right" class="w-4 h-4" />
            </button>
        </form>
    </div>
</div>
@endsection
