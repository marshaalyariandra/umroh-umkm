<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Package;
use App\Models\Registration;
use App\Models\Souvenir;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function myBookings()
    {
        $registrations = Registration::with('package')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        $orders = Order::with('souvenir')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('my-bookings', compact('registrations', 'orders'));
    }

    public function storeRegistration(Request $request, Package $package)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'digits:16'],
            'passport_number' => ['nullable', 'string', 'max:30'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        if ($package->available_quota < 1) {
            return back()->with('error', 'Maaf, kuota untuk paket ini sudah penuh.');
        }

        Registration::create([
            'registration_code' => 'UMR-' . strtoupper(Str::random(6)),
            'user_id' => Auth::id(),
            'package_id' => $package->id,
            'full_name' => $validated['full_name'],
            'nik' => $validated['nik'],
            'passport_number' => $validated['passport_number'] ?? null,
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'status' => 'pending',
            'notes' => $validated['notes'] ?? null,
        ]);

        $package->decrement('available_quota');

        return redirect()->route('bookings.index')->with('success', 'Pendaftaran paket umroh berhasil dikirim!');
    }

    public function storeOrder(Request $request, Souvenir $souvenir)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:' . $souvenir->stock],
            'phone' => ['required', 'string', 'max:20'],
            'shipping_address' => ['required', 'string'],
        ]);

        $totalPrice = $souvenir->price * $validated['quantity'];

        Order::create([
            'order_code' => 'ORD-' . strtoupper(Str::random(6)),
            'user_id' => Auth::id(),
            'souvenir_id' => $souvenir->id,
            'quantity' => $validated['quantity'],
            'total_price' => $totalPrice,
            'phone' => $validated['phone'],
            'shipping_address' => $validated['shipping_address'],
            'status' => 'pending',
        ]);

        $souvenir->decrement('stock', $validated['quantity']);

        return redirect()->route('bookings.index')->with('success', 'Pesanan oleh-oleh umroh berhasil dibuat!');
    }
}