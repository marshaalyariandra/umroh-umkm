@extends('layouts.app')

@section('title', 'Daftar Akun - Umroh & Oleh-Oleh UMKM')

@section('content')
<div class="max-w-md mx-auto my-6 rounded-3xl bg-slate-900 border border-slate-800 p-6 sm:p-8 shadow-2xl space-y-6">
    <div class="space-y-1">
        <span class="text-xs font-semibold uppercase tracking-wider text-emerald-400">Registrasi Pelanggan</span>
        <h1 class="text-2xl font-bold text-white">Buat Akun Baru</h1>
        <p class="text-xs text-slate-400">Daftar untuk melakukan pendaftaran paket umroh dan pemesanan produk UMKM.</p>
    </div>

    @if ($errors->any())
        <div class="rounded-xl bg-rose-500/10 border border-rose-500/30 p-3.5 text-xs text-rose-300 space-y-1">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('register.post') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs text-slate-300 mb-1">Nama Lengkap</label>
            <input type="text"
                   name="name"
                   value="{{ old('name') }}"
                   required
                   class="w-full rounded-xl bg-slate-950 border border-slate-700 focus:border-emerald-500 focus:outline-none text-sm text-white px-3.5 py-2.5">
        </div>

        <div>
            <label class="block text-xs text-slate-300 mb-1">Email</label>
            <input type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   class="w-full rounded-xl bg-slate-950 border border-slate-700 focus:border-emerald-500 focus:outline-none text-sm text-white px-3.5 py-2.5">
        </div>

        <div>
            <label class="block text-xs text-slate-300 mb-1">Password (minimal 6 karakter)</label>
            <input type="password"
                   name="password"
                   required
                   class="w-full rounded-xl bg-slate-950 border border-slate-700 focus:border-emerald-500 focus:outline-none text-sm text-white px-3.5 py-2.5">
        </div>

        <div>
            <label class="block text-xs text-slate-300 mb-1">Konfirmasi Password</label>
            <input type="password"
                   name="password_confirmation"
                   required
                   class="w-full rounded-xl bg-slate-950 border border-slate-700 focus:border-emerald-500 focus:outline-none text-sm text-white px-3.5 py-2.5">
        </div>

        <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-semibold transition">
            Daftar Sekarang
        </button>
    </form>

    <p class="text-xs text-slate-400 text-center">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="text-emerald-400 hover:underline font-semibold">Masuk di sini</a>
    </p>
</div>
@endsection