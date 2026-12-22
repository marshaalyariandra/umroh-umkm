@extends('layouts.app')

@section('title', 'Beranda — Safar & Karya')

@section('content')
<div class="space-y-12 sm:space-y-16">
    {{-- Hero Section + Pelacak Kode Cepat --}}
    <section class="anim-up relative overflow-hidden rounded-3xl bg-white/95 backdrop-blur border border-emerald-100 p-5 sm:p-10 shadow-lg shadow-emerald-950/5">
        <div class="pointer-events-none absolute -top-24 -right-24 w-72 h-72 rounded-full bg-emerald-100/80 blur-3xl"></div>

        <div class="relative grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 items-center">
            <div class="lg:col-span-7 space-y-5">
                <div class="inline-flex flex-wrap items-center gap-2 px-3 py-1 rounded-full text-[11px] sm:text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                    <span>Akses Terbuka Umum</span>
                    <span>•</span>
                    <span>Daftar Akun untuk Transaksi</span>
                </div>

                <h1 class="text-2xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-slate-900 leading-tight">
                    Perjalanan Umroh Tenang &amp; <span class="text-emerald-700">Oleh-Oleh UMKM</span>
                </h1>

                <p class="text-slate-600 text-xs sm:text-base leading-relaxed">
                    Lihat sekilas visual Makkah &amp; Masjid Nabawi, pilih paket umroh beserta benefitnya, dan telusuri produk UMKM lokal. Untuk mendaftar paket atau memesan produk, silakan masuk ke akun Anda terlebih dahulu.
                </p>

                <div class="flex flex-wrap gap-2.5 sm:gap-3">
                    <a href="#paket-umroh" class="px-4 sm:px-5 py-2.5 sm:py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-semibold transition-all duration-200 hover:-translate-y-0.5 shadow-sm">
                        Lihat Paket Umroh
                    </a>
                    <a href="#oleh-oleh" class="px-4 sm:px-5 py-2.5 sm:py-3 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-xs sm:text-sm font-semibold transition-all duration-200 hover:-translate-y-0.5">
                        Katalog Oleh-Oleh
                    </a>
                    <a href="https://wa.me/6285877027736?text={{ urlencode('Assalamualaikum, saya ingin bertanya info paket umroh dan oleh-oleh UMKM.') }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="px-4 sm:px-5 py-2.5 sm:py-3 rounded-xl bg-white hover:bg-emerald-50 text-emerald-800 border border-emerald-300 text-xs sm:text-sm font-semibold transition-all duration-200 hover:-translate-y-0.5">
                        Tanya WA
                    </a>
                    @guest
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="px-4 sm:px-5 py-2.5 sm:py-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs sm:text-sm font-semibold transition-colors">
                                Masuk Akun
                            </a>
                        @endif
                    @endguest
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 sm:gap-3 pt-1">
                    <div class="soft-card rounded-2xl bg-[#F4FAF7] border border-emerald-100 p-3 sm:p-3.5">
                        <p class="text-[11px] text-slate-500">Paket Aktif</p>
                        <p class="text-lg sm:text-xl font-extrabold text-slate-900 mt-0.5">{{ $stats['total_packages'] ?? 0 }}</p>
                    </div>
                    <div class="soft-card rounded-2xl bg-[#F4FAF7] border border-emerald-100 p-3 sm:p-3.5">
                        <p class="text-[11px] text-slate-500">Sisa Kuota</p>
                        <p class="text-lg sm:text-xl font-extrabold text-emerald-700 mt-0.5">{{ $stats['available_seats'] ?? 0 }}</p>
                    </div>
                    <div class="soft-card rounded-2xl bg-[#F4FAF7] border border-emerald-100 p-3 sm:p-3.5">
                        <p class="text-[11px] text-slate-500">Produk UMKM</p>
                        <p class="text-lg sm:text-xl font-extrabold text-slate-900 mt-0.5">{{ $stats['total_souvenirs'] ?? 0 }}</p>
                    </div>
                    <div class="soft-card rounded-2xl bg-[#F4FAF7] border border-emerald-100 p-3 sm:p-3.5">
                        <p class="text-[11px] text-slate-500">Dana Sosial (2,5%)</p>
                        <p class="text-xs sm:text-base font-extrabold text-emerald-800 mt-1">Rp {{ number_format($stats['social_fund'] ?? 0, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Cek Kode Cepat --}}
            <div id="lacak" class="lg:col-span-5 rounded-2xl bg-[#F4FAF7] border border-emerald-200/80 p-5 sm:p-6 space-y-4">
                <div>
                    <span class="text-[11px] uppercase tracking-wider font-bold text-emerald-700">Lacak Status</span>
                    <h2 class="text-base sm:text-lg font-bold text-slate-900 mt-0.5">Cek Kode Pendaftaran / Pesanan</h2>
                    <p class="text-xs text-slate-500 mt-1">Coba kode contoh <span class="font-mono font-semibold text-emerald-800">REG-001</span> atau <span class="font-mono font-semibold text-emerald-800">ORD-001</span>.</p>
                </div>

                <form method="GET" action="{{ route('home') }}#lacak" class="flex gap-2">
                    <input type="text"
                           name="kode"
                           value="{{ $trackingCode ?? '' }}"
                           placeholder="Contoh: REG-001"
                           class="min-w-0 flex-1 rounded-xl bg-white border border-emerald-200 focus:border-emerald-500 focus:outline-none text-xs sm:text-sm text-slate-800 placeholder-slate-400 px-3.5 py-2.5">
                    <button type="submit" class="shrink-0 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-semibold transition active:scale-95">
                        Cek
                    </button>
                </form>

                @if (!empty($trackingResult))
                    @if (!empty($trackingResult['not_found']))
                        <div class="rounded-xl bg-rose-50 border border-rose-200 p-3.5 text-xs text-rose-700">
                            Kode <strong class="font-mono">{{ $trackingResult['code'] }}</strong> tidak ditemukan.
                        </div>
                    @else
                        <div class="rounded-xl bg-white border border-emerald-200 p-4 space-y-1.5 text-xs shadow-xs">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-bold text-emerald-700">{{ $trackingResult['type'] }}</span>
                                <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-semibold">
                                    {{ str_replace('_', ' ', ucfirst($trackingResult['status'])) }}
                                </span>
                            </div>
                            <p class="text-slate-900 font-bold font-mono text-sm">{{ $trackingResult['code'] }}</p>
                            <p class="text-slate-600">Nama: <span class="text-slate-900 font-semibold">{{ $trackingResult['name'] }}</span></p>
                            <p class="text-slate-600">Item: <span class="text-slate-900 font-semibold">{{ $trackingResult['item'] }}</span></p>
                            <p class="text-slate-600">Total: <span class="text-emerald-700 font-bold">Rp {{ number_format($trackingResult['amount'], 0, ',', '.') }}</span></p>
                        </div>
                    @endif
                @endif

                <div class="rounded-xl bg-white border border-emerald-100 p-3.5 sm:p-4 flex items-center justify-between gap-3">
                    <div class="text-xs">
                        <p class="font-semibold text-slate-800">Siap mendaftar atau pesan?</p>
                        <p class="text-slate-500 mt-0.5">Masuk dulu agar transaksi tersimpan di akun Anda.</p>
                    </div>
                    @auth
                        <a href="{{ route('bookings.index') }}" class="shrink-0 px-3.5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition">
                            Pesanan Saya
                        </a>
                    @else
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="shrink-0 px-3.5 py-2 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-xs font-semibold transition">
                                Login
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </section>

    {{-- Visual Sekilas Makkah & Masjid Nabawi --}}
    <section id="galeri-suci" class="anim-up space-y-5">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Visual Sekilas Perjalanan</span>
            <h2 class="text-xl sm:text-3xl font-bold text-slate-900 mt-0.5">Makkah Al-Mukarramah &amp; Masjid Nabawi</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Gambaran nuansa destinasi utama ibadah umroh yang dapat dilihat langsung oleh pengunjung.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
            <div class="soft-card rounded-2xl bg-white border border-emerald-100 overflow-hidden shadow-xs">
                <div class="relative h-48 bg-emerald-50 overflow-hidden">
                    <img src="{{ asset('images/makkah.jfif') }}"
                         alt="Ka'bah dan Menara Jam Makkah"
                         loading="lazy"
                         class="w-full h-full object-cover transition-transform duration-500 hover:scale-105">
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[11px] font-bold bg-white/95 text-emerald-800 border border-emerald-200 shadow-xs">
                        Makkah • Masjidil Haram
                    </span>
                </div>
                <div class="p-4 sm:p-5">
                    <h3 class="text-sm sm:text-base font-bold text-slate-900">Masjidil Haram &amp; Ka'bah</h3>
                    <p class="text-xs text-slate-500 mt-1">Pusat ibadah thawaf dan sa'i di jantung Kota Makkah.</p>
                </div>
            </div>

            <div class="soft-card rounded-2xl bg-white border border-emerald-100 overflow-hidden shadow-xs">
                <div class="relative h-48 bg-emerald-50 overflow-hidden">
                    <img src="{{ asset('images/nabawi.jfif') }}"
                         alt="Masjid Nabawi dan Kubah Hijau"
                         loading="lazy"
                         class="w-full h-full object-cover transition-transform duration-500 hover:scale-105">
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[11px] font-bold bg-white/95 text-emerald-800 border border-emerald-200 shadow-xs">
                        Madinah • Masjid Nabawi
                    </span>
                </div>
                <div class="p-4 sm:p-5">
                    <h3 class="text-sm sm:text-base font-bold text-slate-900">Masjid Nabawi &amp; Kubah Hijau</h3>
                    <p class="text-xs text-slate-500 mt-1">Suasana ziarah dan ibadah yang teduh di Kota Madinah.</p>
                </div>
            </div>

            <div class="soft-card rounded-2xl bg-white border border-emerald-100 overflow-hidden shadow-xs">
                <div class="relative h-48 bg-emerald-50 overflow-hidden">
                    <img src="{{ asset('images/zamzam-dispenser.jfif') }}"
                         alt="Fasilitas Air Zamzam di Masjid"
                         loading="lazy"
                         class="w-full h-full object-cover transition-transform duration-500 hover:scale-105">
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[11px] font-bold bg-white/95 text-emerald-800 border border-emerald-200 shadow-xs">
                        Fasilitas Ibadah &amp; Zamzam
                    </span>
                </div>
                <div class="p-4 sm:p-5">
                    <h3 class="text-sm sm:text-base font-bold text-slate-900">Suasana &amp; Fasilitas Perjalanan</h3>
                    <p class="text-xs text-slate-500 mt-1">Kelengkapan informasi perjalanan dan layanan jamaah yang nyaman.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Katalog Paket Umroh + Benefit Per Paket --}}
    <section id="paket-umroh" class="space-y-6">
        <div class="anim-up flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Program Perjalanan</span>
                <h2 class="text-xl sm:text-3xl font-bold text-slate-900 mt-0.5">Paket Umroh &amp; Benefitnya</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">Pilih kategori dan bandingkan benefit tiap paket sebelum mendaftar.</p>
            </div>

            @php
                $categories = ['Semua', 'Reguler', 'Plus', 'Hemat'];
                $activeCategory = $category ?? 'Semua';
                $packagePhotos = [
                    asset('images/makkah.jfif'),
                    asset('images/nabawi.jfif'),
                    file_exists(public_path('images/nabawi-burung.jfif')) ? asset('images/nabawi-burung.jfif') : asset('images/nabawi.jfif'),
                ];
            @endphp

            <div class="flex flex-wrap gap-2">
                @foreach ($categories as $cat)
                    <a href="{{ $cat === 'Semua' ? route('home') . '#paket-umroh' : route('home', ['kategori' => $cat]) . '#paket-umroh' }}"
                       class="px-3.5 sm:px-4 py-2 rounded-xl text-xs font-semibold transition {{ $activeCategory === $cat ? 'bg-emerald-600 text-white shadow-xs' : 'bg-white text-slate-600 border border-emerald-100 hover:border-emerald-300' }}">
                        {{ $cat }}
                    </a>
                @endforeach
            </div>
        </div>

        @if ($packages->isEmpty())
            <div class="rounded-2xl bg-white border border-emerald-100 p-10 text-center text-slate-500">
                Belum ada paket umroh yang tersedia untuk kategori ini.
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
                @foreach ($packages as $package)
                    @php
                        $quotaTotal = max((int) $package->quota, 1);
                        $quotaLeft = max((int) $package->available_quota, 0);
                        $quotaPercent = min(100, max(6, (int) round(($quotaLeft / $quotaTotal) * 100)));
                        $monthlyEstimate = (int) ceil(((float) $package->price) / 12);
                        $pkgPhoto = $packagePhotos[$loop->index % count($packagePhotos)];
                        $catLower = strtolower((string) $package->category);

                        $packageBenefits = [
                            'Tiket PP & bagasi sesuai ketentuan maskapai',
                            'Akomodasi hotel Makkah & Madinah + konsumsi 3x/hari',
                            'Bimbingan manasik, muthawif & air zamzam 5 liter',
                        ];

                        if ($catLower === 'plus') {
                            $packageBenefits[] = 'Program ziarah/city tour tambahan & pendampingan prioritas';
                        } elseif ($catLower === 'hemat') {
                            $packageBenefits[] = 'Harga lebih ekonomis untuk keluarga & perlengkapan inti';
                        } else {
                            $packageBenefits[] = 'Perlengkapan ibadah lengkap & panduan dokumen perjalanan';
                        }
                    @endphp

                    <article style="--d: {{ $loop->index * 60 }}ms;" class="anim-up soft-card rounded-2xl bg-white border border-emerald-100 overflow-hidden flex flex-col justify-between shadow-xs">
                        <div>
                            <div class="relative h-44 bg-emerald-50 overflow-hidden">
                                <img src="{{ $pkgPhoto }}"
                                     alt="{{ $package->title }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover transition-transform duration-500 hover:scale-105">
                                <div class="absolute top-3 left-3 flex gap-1.5">
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-white/95 text-emerald-800 border border-emerald-200">
                                        {{ $package->category }}
                                    </span>
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-700 text-white">
                                        {{ $package->duration_days }} Hari
                                    </span>
                                </div>
                            </div>

                            <div class="p-5 sm:p-6 space-y-4">
                                <div>
                                    <h3 class="text-base sm:text-lg font-bold text-slate-900 leading-snug">{{ $package->title }}</h3>
                                    <p class="text-xs sm:text-sm text-slate-500 mt-1 line-clamp-2">{{ $package->description }}</p>
                                </div>

                                <div class="space-y-1.5 text-xs border-t border-emerald-50 pt-3">
                                    <div class="flex justify-between gap-2">
                                        <span class="text-slate-500">Keberangkatan</span>
                                        <span class="font-semibold text-slate-800">{{ \Carbon\Carbon::parse($package->departure_date)->translatedFormat('d M Y') }}</span>
                                    </div>
                                    <div class="flex justify-between gap-2">
                                        <span class="text-slate-500">Maskapai</span>
                                        <span class="font-semibold text-slate-800">{{ $package->airline }}</span>
                                    </div>
                                    <div class="flex justify-between gap-2">
                                        <span class="text-slate-500">Hotel Makkah</span>
                                        <span class="font-semibold text-slate-800 text-right">{{ $package->hotel_makkah }}</span>
                                    </div>
                                    <div class="flex justify-between gap-2">
                                        <span class="text-slate-500">Hotel Madinah</span>
                                        <span class="font-semibold text-slate-800 text-right">{{ $package->hotel_madinah }}</span>
                                    </div>
                                </div>

                                <div class="rounded-xl bg-[#F4FAF7] border border-emerald-100 p-3.5 space-y-2">
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-800">Benefit Paket</p>
                                    <ul class="space-y-1.5 text-xs text-slate-600">
                                        @foreach ($packageBenefits as $benefit)
                                            <li class="flex items-start gap-2">
                                                <span class="mt-1 w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span>
                                                <span>{{ $benefit }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>

                                <div class="space-y-1.5">
                                    <div class="flex justify-between text-xs">
                                        <span class="text-slate-500">Sisa Kuota</span>
                                        <span class="font-bold text-emerald-700">{{ $quotaLeft }} / {{ $package->quota }} seat</span>
                                    </div>
                                    <div class="w-full h-2 rounded-full bg-emerald-100 overflow-hidden">
                                        <div class="h-full rounded-full bg-emerald-500" style="width: {{ $quotaPercent }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="px-5 sm:px-6 pb-5 sm:pb-6 pt-3 border-t border-emerald-50 space-y-3">
                            <div class="flex items-baseline justify-between gap-2">
                                <div>
                                    <span class="block text-[11px] text-slate-500">Biaya Paket</span>
                                    <span class="text-base sm:text-lg font-extrabold text-emerald-700">Rp {{ number_format($package->price, 0, ',', '.') }}</span>
                                </div>
                                <span class="text-[11px] text-slate-500">
                                    ~Rp {{ number_format($monthlyEstimate, 0, ',', '.') }}/bln
                                </span>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <a href="{{ route('packages.show', $package->slug) }}"
                                   class="text-center px-3 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition-colors">
                                    Detail &amp; Daftar
                                </a>
                                <a href="https://wa.me/6285877027736?text={{ urlencode('Assalamualaikum, saya ingin bertanya info paket: ' . $package->title) }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="text-center px-3 py-2.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-xs font-semibold transition-colors">
                                    Tanya WA
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    {{-- Katalog Oleh-Oleh UMKM + Foto Asli --}}
    <section id="oleh-oleh" class="space-y-6">
        <div class="anim-up">
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Buah Tangan &amp; Produk Lokal</span>
            <h2 class="text-xl sm:text-3xl font-bold text-slate-900 mt-0.5">Oleh-Oleh Khas UMKM</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Produk pilihan dari pelaku usaha lokal dengan informasi stok dan harga yang jelas.</p>
        </div>

        @if ($souvenirs->isEmpty())
            <div class="rounded-2xl bg-white border border-emerald-100 p-10 text-center text-slate-500">
                Belum ada produk oleh-oleh yang tersedia saat ini.
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-6">
                @foreach ($souvenirs as $souvenir)
                    @php
                        $catText = strtolower((string) $souvenir->category . ' ' . (string) $souvenir->name);
                        if (str_contains($catText, 'zamzam') || str_contains($catText, 'air')) {
                            $sImg = asset('images/zamzam.jfif');
                        } elseif (str_contains($catText, 'cokelat') || str_contains($catText, 'kacang') || str_contains($catText, 'paket')) {
                            $sImg = asset('images/hampers.jfif');
                        } elseif (str_contains($catText, 'kurma')) {
                            $sImg = asset('images/kurma.jfif');
                        } elseif (str_contains($catText, 'sajadah')) {
                            $sImg = file_exists(public_path('images/sajadah.jfif'))
                                ? asset('images/sajadah.jfif')
                                : asset('images/box-oleh-oleh.jfif');
                        } else {
                            $sImg = asset('images/box-oleh-oleh.jfif');
                        }
                    @endphp

                    <article style="--d: {{ $loop->index * 60 }}ms;" class="anim-up soft-card rounded-2xl bg-white border border-emerald-100 overflow-hidden flex flex-col justify-between shadow-xs">
                        <div>
                            <div class="relative h-44 bg-emerald-50 overflow-hidden">
                                <img src="{{ $sImg }}"
                                     alt="{{ $souvenir->name }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover transition-transform duration-500 hover:scale-105">
                                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[11px] font-bold bg-white/95 text-emerald-800 border border-emerald-200 shadow-xs">
                                    {{ $souvenir->category }}
                                </span>
                            </div>

                            <div class="p-5 space-y-2.5">
                                <div class="flex items-center justify-between text-xs text-slate-500">
                                    <span>Stok tersedia</span>
                                    <span class="font-bold text-slate-800">{{ $souvenir->stock }} {{ $souvenir->unit }}</span>
                                </div>

                                <h3 class="text-sm sm:text-base font-bold text-slate-900 leading-snug">{{ $souvenir->name }}</h3>
                                <p class="text-xs text-slate-500 line-clamp-2">{{ $souvenir->description }}</p>

                                <div class="rounded-xl bg-[#F4FAF7] border border-emerald-100 px-3 py-2 text-[11px] text-emerald-800 font-medium">
                                    {{ $souvenir->umkm_origin ?? 'UMKM Mitra Lokal' }}
                                </div>
                            </div>
                        </div>

                        <div class="px-5 pb-5 pt-3 border-t border-emerald-50 flex items-center justify-between gap-2">
                            <span class="text-sm font-extrabold text-emerald-700">
                                Rp {{ number_format($souvenir->price, 0, ',', '.') }}
                            </span>

                            @auth
                                <a href="{{ route('bookings.index') }}"
                                   class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition-colors">
                                    Pesan
                                </a>
                            @else
                                @if (Route::has('login'))
                                    <a href="{{ route('login') }}"
                                       class="px-3.5 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-xs font-semibold transition-colors">
                                        Login Pesan
                                    </a>
                                @endif
                            @endauth
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    {{-- Komitmen Layanan, 5 Pasti & Form Masukan --}}
    <section id="keunggulan" class="anim-up space-y-8 rounded-3xl bg-white/95 backdrop-blur border border-emerald-100 p-5 sm:p-10 shadow-xs">
        <div class="max-w-3xl space-y-2">
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Komitmen Layanan</span>
            <h2 class="text-xl sm:text-3xl font-bold text-slate-900">Kenyamanan, Mitra Lokal &amp; Kejelasan Informasi</h2>
            <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                Dirancang agar pelanggan mendapatkan informasi yang jelas, dukungan terhadap usaha lokal, serta standar perjalanan yang terukur.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ($civicsPillars as $pillar)
                <div class="soft-card rounded-2xl bg-[#F7FBF9] border border-emerald-100 p-5 space-y-2">
                    <span class="inline-block px-2.5 py-0.5 rounded-md text-[11px] font-bold bg-emerald-100 text-emerald-800">
                        {{ $pillar['badge'] }}
                    </span>
                    <h3 class="text-sm sm:text-base font-bold text-slate-900">{{ $pillar['title'] }}</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">{{ $pillar['desc'] }}</p>
                </div>
            @endforeach
        </div>

        <div class="space-y-3">
            <h3 class="text-sm sm:text-base font-bold text-slate-900">Standar Kepastian Perjalanan (5 Pasti)</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                @foreach ($fiveCertainUmroh as $item)
                    <div class="soft-card rounded-xl bg-[#ECFDF5]/70 border border-emerald-200/70 p-4 space-y-1">
                        <p class="text-xs sm:text-sm font-bold text-emerald-900">{{ $item['title'] }}</p>
                        <p class="text-xs text-slate-600 leading-relaxed">{{ $item['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div id="aspirasi-pkn" class="rounded-2xl bg-[#F7FBF9] border border-emerald-100 p-5 sm:p-6 space-y-4">
            <div>
                <h3 class="text-base sm:text-lg font-bold text-slate-900">Kirim Masukan atau Pertanyaan</h3>
                <p class="text-xs text-slate-500 mt-0.5">Sampaikan saran layanan, pertanyaan jadwal, atau masukan produk UMKM.</p>
            </div>

            @if (session('feedback_success'))
                <div class="rounded-xl bg-emerald-100 border border-emerald-200 p-3.5 text-xs text-emerald-900 font-medium">
                    {{ session('feedback_success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('feedback.store') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama</label>
                    <input type="text"
                           name="sender_name"
                           value="{{ old('sender_name') }}"
                           required
                           placeholder="Nama Anda"
                           class="w-full rounded-xl bg-white border border-emerald-200 focus:border-emerald-500 focus:outline-none text-xs sm:text-sm text-slate-800 px-3.5 py-2.5">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Topik</label>
                    <select name="category"
                            class="w-full rounded-xl bg-white border border-emerald-200 focus:border-emerald-500 focus:outline-none text-xs sm:text-sm text-slate-800 px-3.5 py-2.5">
                        <option value="Informasi Paket Umroh">Informasi Paket Umroh</option>
                        <option value="Produk Oleh-Oleh UMKM">Produk Oleh-Oleh UMKM</option>
                        <option value="Layanan & Transparansi">Layanan &amp; Transparansi</option>
                    </select>
                </div>
                <div class="md:col-span-3">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Pesan</label>
                    <textarea name="message"
                              rows="3"
                              required
                              placeholder="Tuliskan pesan atau masukan Anda..."
                              class="w-full rounded-xl bg-white border border-emerald-200 focus:border-emerald-500 focus:outline-none text-xs sm:text-sm text-slate-800 px-3.5 py-2.5">{{ old('message') }}</textarea>
                </div>
                <div class="md:col-span-3 flex justify-end">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-semibold transition-all duration-200 hover:-translate-y-0.5 shadow-xs">
                        Kirim Pesan
                    </button>
                </div>
            </form>
        </div>
    </section>
</div>
@endsection