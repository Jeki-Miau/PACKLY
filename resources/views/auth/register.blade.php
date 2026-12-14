@extends('layouts.app')

@section('title', 'Daftar Akun — SKL-Validator')

@section('content')
<div class="max-w-lg mx-auto rounded-[26px] bg-white border border-slate-200 p-7 sm:p-8 shadow-sm">
    <span class="inline-block px-3 py-1 rounded-full bg-[#CCFF00] text-[#09090B] text-[11px] font-extrabold uppercase">Registrasi</span>
    <h1 class="mt-3 text-2xl font-extrabold tracking-tight">Buat Akun SKL-Validator</h1>

    <form method="POST" action="{{ route('register.post') }}" class="mt-6 space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">NISN (untuk Murid)</label>
                <input type="text" name="nisn" value="{{ old('nisn') }}" placeholder="0074819201" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Jurusan</label>
                <select name="department_code" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    <option value="RPL">RPL</option>
                    <option value="TKJ">TKJ</option>
                    <option value="DKV">DKV</option>
                </select>
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Peran</label>
            <select name="role" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                <option value="student">Murid (Pengumpul Proyek SKL)</option>
                <option value="examiner">Guru Penguji</option>
                <option value="kaprog">Kaprog (Admin Rule Engine)</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Kata Sandi</label>
                <input type="password" name="password" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Konfirmasi Sandi</label>
                <input type="password" name="password_confirmation" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
        </div>
        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-full bg-[#09090B] text-[#CCFF00] py-3 text-xs font-extrabold cursor-pointer">
            <span>Daftar &amp; Masuk Workspace</span>
            <x-icon name="arrow-up-right" class="w-3.5 h-3.5" />
        </button>
    </form>
</div>
@endsection
