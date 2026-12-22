@extends('layouts.app')

@section('title', $package->title . ' — Safar & Karya')

@section('content')
@php
    $catLower = strtolower((string) $package->category);
    $benefits = [
        'Tiket pesawat PP & bagasi sesuai ketentuan maskapai',
        'Akomodasi hotel Makkah & Madinah + konsumsi 3x sehari',
        'Bimbingan manasik, muthawif pendamping & air zamzam 5 liter',
    ];
    if ($catLower === 'plus') {
        $benefits[] = 'Program ziarah/city tour tambahan & pendampingan prioritas';
    } elseif ($catLower === 'hemat') {
        $benefits[] = 'Harga lebih ekonomis untuk keluarga & perlengkapan inti';
    } else {
        $benefits[] = 'Perlengkapan ibadah lengkap & pendampingan dokumen perjalanan';
    }
@endphp

<div class="space-y-8 anim-up">
    <div class="flex items-center justify-between gap-4">
        <a href="{{ route('home') }}#paket-umroh" class="text-xs font-semibold text-emerald-700 hover:underline">
            &larr; Kembali ke Katalog Paket
        </a>
        <a href="https://wa.me/6285877027736?text={{ urlencode('Assalamualaikum, saya ingin tanya detail paket: ' . $package->title) }}"
           target="_blank"
           rel="noopener noreferrer"
           class="px-4 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-xs font-semibold transition">
            Tanya WA (085877027736)
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        {{-- Detail Paket --}}
        <div class="lg:col-span-5 rounded-3xl bg-white border border-emerald-100 p-6 sm:p-8 space-y-5 shadow-sm h-fit">
            <div class="flex items-center gap-2">
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                    {{ $package->category }}
                </span>
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-700 text-white">
                    {{ $package->duration_days }} Hari
                </span>
            </div>

            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">{{ $package->title }}</h1>
                <p class="text-sm text-slate-500 mt-2 leading-relaxed">{{ $package->description }}</p>
            </div>

            <div class="space-y-2 text-xs border-t border-emerald-50 pt-4">
                <div class="flex justify-between">
                    <span class="text-slate-500">Keberangkatan</span>
                    <span class="font-semibold text-slate-800">{{ \Carbon\Carbon::parse($package->departure_date)->translatedFormat('d M Y') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Maskapai</span>
                    <span class="font-semibold text-slate-800">{{ $package->airline }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Hotel Makkah</span>
                    <span class="font-semibold text-slate-800 text-right">{{ $package->hotel_makkah }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Hotel Madinah</span>
                    <span class="font-semibold text-slate-800 text-right">{{ $package->hotel_madinah }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Sisa Kuota</span>
                    <span class="font-bold text-emerald-700">{{ $package->available_quota }} / {{ $package->quota }} seat</span>
                </div>
            </div>

            <div class="rounded-2xl bg-[#F4FAF7] border border-emerald-100 p-4 space-y-2">
                <p class="text-xs font-bold uppercase tracking-wider text-emerald-800">Benefit Paket</p>
                <ul class="space-y-1.5 text-xs text-slate-600">
                    @foreach ($benefits as $benefit)
                        <li class="flex items-start gap-2">
                            <span class="mt-1 w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span>
                            <span>{{ $benefit }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="pt-3 border-t border-emerald-50 flex items-baseline justify-between">
                <span class="text-xs text-slate-500">Biaya Paket</span>
                <span class="text-2xl font-extrabold text-emerald-700">Rp {{ number_format($package->price, 0, ',', '.') }}</span>
            </div>
        </div>

        {{-- Form Pendaftaran Paket (Wajib Login untuk Submit) --}}
        <div class="lg:col-span-7 rounded-3xl bg-white border border-emerald-100 p-6 sm:p-8 space-y-6 shadow-sm">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Formulir Pendaftaran</span>
                <h2 class="text-xl font-extrabold text-slate-900 mt-0.5">Daftar Paket Umroh</h2>
                <p class="text-xs text-slate-500 mt-1">Isi data calon jamaah secara lengkap untuk mendapatkan kode registrasi.</p>
            </div>

            @if ($errors->any())
                <div class="rounded-xl bg-rose-50 border border-rose-200 p-4 text-xs text-rose-700 space-y-1">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @auth
                <form method="POST" action="{{ route('packages.register', $package->slug) }}" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap (sesuai KTP/Paspor)</label>
                            <input type="text"
                                   name="full_name"
                                   value="{{ old('full_name', auth()->user()->name) }}"
                                   required
                                   class="w-full rounded-xl bg-[#F7FBF9] border border-emerald-200 focus:border-emerald-500 focus:bg-white focus:outline-none text-sm text-slate-800 px-3.5 py-2.5">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">NIK</label>
                            <input type="text"
                                   name="nik"
                                   value="{{ old('nik') }}"
                                   required
                                   placeholder="16 digit NIK"
                                   class="w-full rounded-xl bg-[#F7FBF9] border border-emerald-200 focus:border-emerald-500 focus:bg-white focus:outline-none text-sm text-slate-800 px-3.5 py-2.5">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor Paspor (Opsional)</label>
                            <input type="text"
                                   name="passport_number"
                                   value="{{ old('passport_number') }}"
                                   placeholder="Jika sudah tersedia"
                                   class="w-full rounded-xl bg-[#F7FBF9] border border-emerald-200 focus:border-emerald-500 focus:bg-white focus:outline-none text-sm text-slate-800 px-3.5 py-2.5">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor HP / WhatsApp</label>
                            <input type="text"
                                   name="phone"
                                   value="{{ old('phone') }}"
                                   required
                                   placeholder="08xxxxxxxxxx"
                                   class="w-full rounded-xl bg-[#F7FBF9] border border-emerald-200 focus:border-emerald-500 focus:bg-white focus:outline-none text-sm text-slate-800 px-3.5 py-2.5">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Domisili</label>
                        <textarea name="address"
                                  rows="3"
                                  required
                                  placeholder="Alamat lengkap sesuai domisili"
                                  class="w-full rounded-xl bg-[#F7FBF9] border border-emerald-200 focus:border-emerald-500 focus:bg-white focus:outline-none text-sm text-slate-800 px-3.5 py-2.5">{{ old('address') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Tambahan (Opsional)</label>
                        <input type="text"
                               name="notes"
                               value="{{ old('notes') }}"
                               placeholder="Misalnya: berangkat bersama keluarga"
                               class="w-full rounded-xl bg-[#F7FBF9] border border-emerald-200 focus:border-emerald-500 focus:bg-white focus:outline-none text-sm text-slate-800 px-3.5 py-2.5">
                    </div>

                    <div class="pt-2 flex flex-wrap items-center justify-between gap-3">
                        <a href="https://wa.me/6285877027736?text={{ urlencode('Assalamualaikum, saya ingin konsultasi pendaftaran paket: ' . $package->title) }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="px-4 py-2.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-xs sm:text-sm font-semibold transition">
                            Konsultasi WA Dulu
                        </a>

                        <button type="submit"
                                @if ($package->available_quota <= 0) disabled @endif
                                class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 disabled:opacity-50 text-white text-xs sm:text-sm font-semibold transition shadow-sm">
                            Kirim Pendaftaran
                        </button>
                    </div>
                </form>
            @else
                <div class="rounded-2xl bg-[#F4FAF7] border border-emerald-200 p-6 space-y-4">
                    <p class="text-sm font-semibold text-slate-800">Masuk atau daftar akun terlebih dahulu untuk mengirim pendaftaran paket.</p>
                    <p class="text-xs text-slate-500">Setelah masuk, pendaftaran Anda akan tersimpan otomatis di halaman Pesanan Saya dan mendapat kode registrasi.</p>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-semibold transition">
                            Masuk Akun
                        </a>
                        <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-xl bg-white hover:bg-emerald-50 text-emerald-800 border border-emerald-200 text-xs sm:text-sm font-semibold transition">
                            Daftar Akun Baru
                        </a>
                    </div>
                </div>
            @endauth
        </div>
    </div>
</div>
@endsection