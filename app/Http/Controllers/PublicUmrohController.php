<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Package;
use App\Models\Registration;
use App\Models\Souvenir;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PublicUmrohController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('kategori', 'Semua');

        $packagesQuery = Package::where('is_active', true)->orderBy('departure_date', 'asc');
        if ($category && $category !== 'Semua') {
            $packagesQuery->where('category', $category);
        }

        $packages = $packagesQuery->get();
        $souvenirs = Souvenir::where('is_active', true)->orderBy('category', 'asc')->get();

        $totalSouvenirSales = (float) Order::where('status', '!=', 'dibatalkan')->sum('total_price');
        $socialFundEstimate = (int) round($totalSouvenirSales * 0.025);

        $stats = [
            'total_packages' => Package::where('is_active', true)->count(),
            'available_seats' => (int) Package::where('is_active', true)->sum('available_quota'),
            'total_souvenirs' => Souvenir::where('is_active', true)->count(),
            'starting_price' => (float) (Package::where('is_active', true)->min('price') ?? 0),
            'social_fund' => $socialFundEstimate,
        ];

        $trackingResult = null;
        $trackingCode = strtoupper(trim((string) $request->query('kode', '')));

        if ($trackingCode !== '') {
            $registration = Registration::with('package')
                ->whereRaw('UPPER(registration_code) = ?', [$trackingCode])
                ->first();

            if ($registration) {
                $trackingResult = [
                    'type' => 'Pendaftaran Umroh',
                    'code' => $registration->registration_code,
                    'name' => $registration->full_name,
                    'item' => $registration->package->title ?? 'Paket Umroh',
                    'amount' => (float) ($registration->package->price ?? 0),
                    'status' => $registration->status,
                ];
            } else {
                $order = Order::with(['souvenir', 'user'])
                    ->whereRaw('UPPER(order_code) = ?', [$trackingCode])
                    ->first();

                if ($order) {
                    $trackingResult = [
                        'type' => 'Pesanan Oleh-Oleh UMKM',
                        'code' => $order->order_code,
                        'name' => $order->user->name ?? 'Pelanggan',
                        'item' => ($order->souvenir->name ?? 'Produk UMKM') . ' (' . $order->quantity . ' ' . ($order->souvenir->unit ?? 'item') . ')',
                        'amount' => (float) $order->total_price,
                        'status' => $order->status,
                    ];
                } else {
                    $trackingResult = [
                        'not_found' => true,
                        'code' => $trackingCode,
                    ];
                }
            }
        }

        $fiveCertainUmroh = [
            ['title' => 'Pasti Travel Berizin', 'desc' => 'Memastikan legalitas penyelenggara agar hak pelanggan terlindungi secara jelas.'],
            ['title' => 'Pasti Jadwal', 'desc' => 'Keberangkatan dan kepulangan terinformasi jelas sejak awal.'],
            ['title' => 'Pasti Terbang', 'desc' => 'Kepastian tiket dan maskapai sesuai program yang dipilih.'],
            ['title' => 'Pasti Hotel', 'desc' => 'Akomodasi di Makkah dan Madinah transparan dan terdata.'],
            ['title' => 'Pasti Visa', 'desc' => 'Proses administrasi dan dokumen perjalanan sesuai ketentuan.'],
        ];

        $civicsPillars = [
            [
                'badge' => 'Ekonomi Kerakyatan',
                'title' => 'Pemberdayaan UMKM Lokal',
                'desc' => 'Produk buah tangan bersumber dari pelaku usaha dan pengrajin lokal untuk mendorong pemerataan ekonomi.',
            ],
            [
                'badge' => 'Perlindungan Konsumen',
                'title' => 'Transparansi & Keamanan Data',
                'desc' => 'Informasi harga, sisa kuota, dan data peserta dikelola secara terbuka serta menjaga kerahasiaan data pribadi.',
            ],
            [
                'badge' => 'Tanggung Jawab Sosial',
                'title' => 'Alokasi Dana Sosial 2,5%',
                'desc' => 'Sebagian nilai transaksi oleh-oleh diarahkan untuk dukungan sosial dan kemaslahatan masyarakat.',
            ],
            [
                'badge' => 'Etika Perjalanan',
                'title' => 'Tertib & Ramah Jamaah',
                'desc' => 'Mendorong sikap tertib, saling menghormati, mematuhi aturan setempat, dan menjaga kenyamanan bersama.',
            ],
        ];

        return view('dashboard', compact(
            'packages',
            'souvenirs',
            'stats',
            'category',
            'trackingCode',
            'trackingResult',
            'fiveCertainUmroh',
            'civicsPillars'
        ));
    }

    public function showPackage($slug)
    {
        $package = Package::where('slug', $slug)->where('is_active', true)->firstOrFail();

        return view('package-detail', compact('package'));
    }

    public function registerPackage(Request $request, $slug)
    {
        $package = Package::where('slug', $slug)->where('is_active', true)->firstOrFail();

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'nik' => ['required', 'string', 'max:20'],
            'passport_number' => ['nullable', 'string', 'max:30'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:500'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        if ($package->available_quota <= 0) {
            return back()->withErrors(['quota' => 'Kuota untuk paket ini sudah penuh.']);
        }

        $code = 'REG-' . strtoupper(Str::random(6));

        DB::transaction(function () use ($package, $validated, $code) {
            $lockedPackage = Package::lockForUpdate()->findOrFail($package->id);
            if ($lockedPackage->available_quota <= 0) {
                throw new \RuntimeException('Kuota paket habis.');
            }

            Registration::create([
                'registration_code' => $code,
                'user_id' => Auth::id(),
                'package_id' => $lockedPackage->id,
                'full_name' => $validated['full_name'],
                'nik' => $validated['nik'],
                'passport_number' => $validated['passport_number'] ?? null,
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'notes' => $validated['notes'] ?? null,
                'status' => 'menunggu_verifikasi',
            ]);

            $lockedPackage->decrement('available_quota', 1);
        });

        return redirect()->route('bookings.index')
            ->with('success', "Pendaftaran paket berhasil dibuat dengan kode {$code}.");
    }

    public function orderSouvenir(Request $request)
    {
        $validated = $request->validate([
            'souvenir_id' => ['required', 'integer', 'exists:souvenirs,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
            'phone' => ['required', 'string', 'max:30'],
            'shipping_address' => ['required', 'string', 'max:500'],
        ]);

        $code = 'ORD-' . strtoupper(Str::random(6));

        DB::transaction(function () use ($validated, $code) {
            $souvenir = Souvenir::lockForUpdate()->findOrFail($validated['souvenir_id']);
            $qty = (int) $validated['quantity'];

            if ($souvenir->stock < $qty) {
                throw new \RuntimeException('Stok produk tidak mencukupi.');
            }

            Order::create([
                'order_code' => $code,
                'user_id' => Auth::id(),
                'souvenir_id' => $souvenir->id,
                'quantity' => $qty,
                'total_price' => (float) $souvenir->price * $qty,
                'phone' => $validated['phone'],
                'shipping_address' => $validated['shipping_address'],
                'status' => 'menunggu_pembayaran',
            ]);

            $souvenir->decrement('stock', $qty);
        });

        return redirect()->route('bookings.index')
            ->with('success', "Pesanan oleh-oleh berhasil dibuat dengan kode {$code}.");
    }

    public function myBookings()
    {
        $userId = Auth::id();

        $registrations = Registration::with('package')
            ->where('user_id', $userId)
            ->latest()
            ->get();

        $orders = Order::with('souvenir')
            ->where('user_id', $userId)
            ->latest()
            ->get();

        $souvenirs = Souvenir::where('is_active', true)
            ->where('stock', '>', 0)
            ->orderBy('name', 'asc')
            ->get();

        return view('my-bookings', compact('registrations', 'orders', 'souvenirs'));
    }

    public function cancelRegistration($id)
    {
        DB::transaction(function () use ($id) {
            $registration = Registration::where('user_id', Auth::id())->lockForUpdate()->findOrFail($id);
            if ($registration->status !== 'dibatalkan') {
                $registration->update(['status' => 'dibatalkan']);
                Package::where('id', $registration->package_id)->increment('available_quota', 1);
            }
        });

        return redirect()->route('bookings.index')->with('success', 'Pendaftaran paket telah dibatalkan.');
    }

    public function cancelOrder($id)
    {
        DB::transaction(function () use ($id) {
            $order = Order::where('user_id', Auth::id())->lockForUpdate()->findOrFail($id);
            if ($order->status !== 'dibatalkan') {
                $order->update(['status' => 'dibatalkan']);
                Souvenir::where('id', $order->souvenir_id)->increment('stock', $order->quantity);
            }
        });

        return redirect()->route('bookings.index')->with('success', 'Pesanan oleh-oleh telah dibatalkan.');
    }

    public function submitFeedback(Request $request)
    {
        $request->validate([
            'sender_name' => 'required|string|max:120',
            'category' => 'required|string|max:80',
            'message' => 'required|string|max:1000',
        ]);

        return redirect()->to(route('home') . '#keunggulan')
            ->with('feedback_success', 'Terima kasih, pesan atau masukan Anda telah diterima.');
    }
}