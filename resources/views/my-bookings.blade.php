@extends('layouts.app')

@section('title', 'Pesanan Saya — Safar & Karya')

@section('content')
<div class="space-y-10 anim-up">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Akun Pelanggan</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-0.5">Pesanan &amp; Pendaftaran Saya</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Masuk sebagai <strong class="text-slate-800">{{ auth()->user()->name }}</strong> ({{ auth()->user()->email }}).</p>
        </div>

        <a href="https://wa.me/6285877027736?text={{ urlencode('Assalamualaikum, saya ' . auth()->user()->name . ' ingin konfirmasi pendaftaran/pesanan saya.') }}"
           target="_blank"
           rel="noopener noreferrer"
           class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition shadow-sm w-fit">
            Konfirmasi via WA (085877027736)
        </a>
    </div>

    @if (session('success'))
        <div class="rounded-2xl bg-emerald-100 border border-emerald-200 p-4 text-xs sm:text-sm text-emerald-900 font-semibold">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-2xl bg-rose-50 border border-rose-200 p-4 text-xs text-rose-700 space-y-1">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Form Pemesanan Oleh-Oleh UMKM --}}
    <section class="rounded-3xl bg-white border border-emerald-100 p-6 sm:p-8 space-y-5 shadow-sm">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Pemesanan Produk Lokal</span>
            <h2 class="text-xl font-extrabold text-slate-900 mt-0.5">Pesan Oleh-Oleh UMKM</h2>
        </div>

        <form method="POST" action="{{ route('orders.store') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            @csrf
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Pilih Produk Oleh-Oleh</label>
                <select name="souvenir_id" required class="w-full rounded-xl bg-[#F7FBF9] border border-emerald-200 focus:border-emerald-500 focus:outline-none text-xs sm:text-sm text-slate-800 px-3.5 py-2.5">
                    @foreach ($souvenirs as $item)
                        <option value="{{ $item->id }}">
                            {{ $item->name }} — Rp {{ number_format($item->price, 0, ',', '.') }} (Stok: {{ $item->stock }} {{ $item->unit }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Jumlah</label>
                <input type="number" name="quantity" min="1" value="{{ old('quantity', 1) }}" required class="w-full rounded-xl bg-[#F7FBF9] border border-emerald-200 focus:border-emerald-500 focus:outline-none text-xs sm:text-sm text-slate-800 px-3.5 py-2.5">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor HP / WhatsApp</label>
                <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="08xxxxxxxxxx" class="w-full rounded-xl bg-[#F7FBF9] border border-emerald-200 focus:border-emerald-500 focus:outline-none text-xs sm:text-sm text-slate-800 px-3.5 py-2.5">
            </div>

            <div class="md:col-span-4">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Pengiriman</label>
                <input type="text" name="shipping_address" value="{{ old('shipping_address') }}" required placeholder="Alamat lengkap tujuan pengiriman" class="w-full rounded-xl bg-[#F7FBF9] border border-emerald-200 focus:border-emerald-500 focus:outline-none text-xs sm:text-sm text-slate-800 px-3.5 py-2.5">
            </div>

            <div class="md:col-span-4 flex justify-end">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-semibold transition shadow-sm">
                    Buat Pesanan Oleh-Oleh
                </button>
            </div>
        </form>
    </section>

    {{-- Riwayat Pendaftaran Paket Umroh --}}
    <section class="rounded-3xl bg-white border border-emerald-100 p-6 sm:p-8 space-y-4 shadow-sm">
        <h2 class="text-xl font-extrabold text-slate-900">Riwayat Pendaftaran Paket Umroh</h2>

        @if ($registrations->isEmpty())
            <p class="text-xs sm:text-sm text-slate-500">Belum ada pendaftaran paket umroh pada akun ini.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs sm:text-sm">
                    <thead>
                        <tr class="border-b border-emerald-100 text-slate-500">
                            <th class="py-3 pr-4">Kode</th>
                            <th class="py-3 pr-4">Paket</th>
                            <th class="py-3 pr-4">Nama Jamaah</th>
                            <th class="py-3 pr-4">Status</th>
                            <th class="py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-emerald-50">
                        @foreach ($registrations as $reg)
                            <tr>
                                <td class="py-3 pr-4 font-mono font-bold text-emerald-800">{{ $reg->registration_code }}</td>
                                <td class="py-3 pr-4 font-semibold text-slate-800">{{ $reg->package->title ?? '-' }}</td>
                                <td class="py-3 pr-4 text-slate-600">{{ $reg->full_name }}</td>
                                <td class="py-3 pr-4">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                        {{ str_replace('_', ' ', ucfirst($reg->status)) }}
                                    </span>
                                </td>
                                <td class="py-3 text-right">
                                    @if ($reg->status !== 'dibatalkan')
                                        <form method="POST" action="{{ route('registrations.cancel', $reg->id) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="px-3 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-semibold transition">
                                                Batalkan
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-slate-400">Dibatalkan</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    {{-- Riwayat Pesanan Oleh-Oleh UMKM --}}
    <section class="rounded-3xl bg-white border border-emerald-100 p-6 sm:p-8 space-y-4 shadow-sm">
        <h2 class="text-xl font-extrabold text-slate-900">Riwayat Pesanan Oleh-Oleh UMKM</h2>

        @if ($orders->isEmpty())
            <p class="text-xs sm:text-sm text-slate-500">Belum ada pesanan produk UMKM pada akun ini.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs sm:text-sm">
                    <thead>
                        <tr class="border-b border-emerald-100 text-slate-500">
                            <th class="py-3 pr-4">Kode</th>
                            <th class="py-3 pr-4">Produk</th>
                            <th class="py-3 pr-4">Jumlah</th>
                            <th class="py-3 pr-4">Total</th>
                            <th class="py-3 pr-4">Status</th>
                            <th class="py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-emerald-50">
                        @foreach ($orders as $ord)
                            <tr>
                                <td class="py-3 pr-4 font-mono font-bold text-emerald-800">{{ $ord->order_code }}</td>
                                <td class="py-3 pr-4 font-semibold text-slate-800">{{ $ord->souvenir->name ?? '-' }}</td>
                                <td class="py-3 pr-4 text-slate-600">{{ $ord->quantity }} {{ $ord->souvenir->unit ?? '' }}</td>
                                <td class="py-3 pr-4 font-bold text-emerald-700">Rp {{ number_format($ord->total_price, 0, ',', '.') }}</td>
                                <td class="py-3 pr-4">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                        {{ str_replace('_', ' ', ucfirst($ord->status)) }}
                                    </span>
                                </td>
                                <td class="py-3 text-right">
                                    @if ($ord->status !== 'dibatalkan')
                                        <form method="POST" action="{{ route('orders.cancel', $ord->id) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="px-3 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-semibold transition">
                                                Batalkan
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-slate-400">Dibatalkan</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</div>
@endsection