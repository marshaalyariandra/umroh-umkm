<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Package;
use App\Models\Registration;
use App\Models\Souvenir;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UmrohSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'jamaah@umroh.test'],
            [
                'name' => 'Jamaah Demo',
                'password' => Hash::make('password123'),
            ]
        );

        $packages = [
            [
                'title' => 'Umroh Reguler 9 Hari Syawal',
                'slug' => 'umroh-reguler-9-hari-syawal',
                'category' => 'Reguler',
                'departure_date' => '2027-04-15',
                'duration_days' => 9,
                'price' => 28500000,
                'quota' => 45,
                'available_quota' => 32,
                'hotel_makkah' => 'Pullman ZamZam / Setaraf (Bintang 4)',
                'hotel_madinah' => 'Emaar Royal / Setaraf (Bintang 4)',
                'airline' => 'Saudia Airlines',
                'description' => 'Program umroh reguler 9 hari dengan bimbingan ibadah terarah, manasik terstruktur, dan transparansi fasilitas.',
                'is_active' => true,
            ],
            [
                'title' => 'Umroh Reguler 9 Hari Dzulhijjah Awal',
                'slug' => 'umroh-reguler-9-hari-dzulhijjah-awal',
                'category' => 'Reguler',
                'departure_date' => '2027-06-08',
                'duration_days' => 9,
                'price' => 29900000,
                'quota' => 40,
                'available_quota' => 21,
                'hotel_makkah' => 'Makkah Towers / Setaraf (Bintang 4)',
                'hotel_madinah' => 'Dallah Taibah / Setaraf (Bintang 4)',
                'airline' => 'Garuda Indonesia',
                'description' => 'Jadwal keberangkatan nyaman dengan pendampingan muthawif berpengalaman serta rincian biaya dan kuota terbuka.',
                'is_active' => true,
            ],
            [
                'title' => 'Umroh Plus Thaif & City Tour 12 Hari',
                'slug' => 'umroh-plus-thaif-city-tour-12-hari',
                'category' => 'Plus',
                'departure_date' => '2027-05-10',
                'duration_days' => 12,
                'price' => 34900000,
                'quota' => 35,
                'available_quota' => 18,
                'hotel_makkah' => 'Swissotel Al Maqam / Setaraf (Bintang 5)',
                'hotel_madinah' => 'Anwar Al Madinah / Setaraf (Bintang 4)',
                'airline' => 'Garuda Indonesia',
                'description' => 'Perjalanan ibadah 12 hari dengan ziarah Thaif, city tour bersejarah, dan pendampingan prioritas.',
                'is_active' => true,
            ],
            [
                'title' => 'Umroh Plus Dubai & Al-Ula 13 Hari',
                'slug' => 'umroh-plus-dubai-al-ula-13-hari',
                'category' => 'Plus',
                'departure_date' => '2027-08-20',
                'duration_days' => 13,
                'price' => 39500000,
                'quota' => 30,
                'available_quota' => 11,
                'hotel_makkah' => 'Fairmont Makkah / Setaraf (Bintang 5)',
                'hotel_madinah' => 'Oberoi Madinah / Setaraf (Bintang 5)',
                'airline' => 'Emirates',
                'description' => 'Program umroh plus eksklusif dengan transit kota modern dan kunjungan destinasi unggulan.',
                'is_active' => true,
            ],
            [
                'title' => 'Umroh Hemat Keluarga 9 Hari',
                'slug' => 'umroh-hemat-keluarga-9-hari',
                'category' => 'Hemat',
                'departure_date' => '2027-07-12',
                'duration_days' => 9,
                'price' => 25500000,
                'quota' => 50,
                'available_quota' => 28,
                'hotel_makkah' => 'Al Kiswah Towers / Setaraf (Bintang 3)',
                'hotel_madinah' => 'Odyssey Hotel / Setaraf (Bintang 3)',
                'airline' => 'Lion Air / Charter',
                'description' => 'Pilihan ekonomis untuk keluarga dan rombongan dengan fasilitas inti lengkap serta harga bersahabat.',
                'is_active' => true,
            ],
            [
                'title' => 'Umroh Keluarga & Lansia Ramah Ibadah 10 Hari',
                'slug' => 'umroh-keluarga-lansia-ramah-ibadah-10-hari',
                'category' => 'Hemat',
                'departure_date' => '2027-09-14',
                'duration_days' => 10,
                'price' => 27200000,
                'quota' => 40,
                'available_quota' => 19,
                'hotel_makkah' => 'Le Meridien Towers / Setaraf (Bintang 4)',
                'hotel_madinah' => 'Golden Tulip / Setaraf (Bintang 3)',
                'airline' => 'Saudia Airlines',
                'description' => 'Dirancang dengan ritme perjalanan santai, akses transportasi mudah, dan pendampingan penuh bagi jamaah.',
                'is_active' => true,
            ],
        ];

        $firstPackage = null;
        foreach ($packages as $index => $pkg) {
            $createdPkg = Package::updateOrCreate(['slug' => $pkg['slug']], $pkg);
            if ($index === 0) {
                $firstPackage = $createdPkg;
            }
        }

        $souvenirs = [
            [
                'name' => 'Kurma Ajwa Madinah Premium 500g',
                'slug' => 'kurma-ajwa-madinah-premium-500g',
                'category' => 'Kurma',
                'unit' => 'Box',
                'umkm_origin' => 'UMKM Mitra Pengemasan Lokal',
                'price' => 135000,
                'stock' => 60,
                'description' => 'Kurma pilihan dengan kemasan higienis untuk buah tangan keluarga dan kerabat.',
                'is_active' => true,
            ],
            [
                'name' => 'Air Zamzam Kemasan 5 Liter',
                'slug' => 'air-zamzam-kemasan-5-liter',
                'category' => 'Air Zamzam',
                'unit' => 'Galon/Dirigen',
                'umkm_origin' => 'Sentra Distribusi & Logistik Lokal',
                'price' => 420000,
                'stock' => 25,
                'description' => 'Air Zamzam dalam kemasan tersegel rapi untuk kebutuhan keluarga dan acara syukuran.',
                'is_active' => true,
            ],
            [
                'name' => 'Paket Oleh-Oleh Haji & Umroh (10 Pack)',
                'slug' => 'paket-oleh-oleh-haji-umroh-campuran',
                'category' => 'Cokelat & Kacang',
                'unit' => 'Paket',
                'umkm_origin' => 'Koperasi & Ibu Rumah Tangga Mitra',
                'price' => 185000,
                'stock' => 40,
                'description' => 'Paket praktis 10 bungkus aneka kacang dan camilan khas Timur Tengah hasil pemberdayaan lokal.',
                'is_active' => true,
            ],
            [
                'name' => 'Sajadah Travel Lipat Motif Islami',
                'slug' => 'sajadah-travel-lipat-motif-islami',
                'category' => 'Perlengkapan Ibadah',
                'unit' => 'Pcs',
                'umkm_origin' => 'Pengrajin Tekstil & Konveksi Lokal',
                'price' => 45000,
                'stock' => 80,
                'description' => 'Sajadah ringan dan ringkas dibawa bepergian maupun dijadikan bingkisan.',
                'is_active' => true,
            ],
        ];

        $firstSouvenir = null;
        foreach ($souvenirs as $index => $item) {
            $createdSouvenir = Souvenir::updateOrCreate(['slug' => $item['slug']], $item);
            if ($index === 0) {
                $firstSouvenir = $createdSouvenir;
            }
        }

        if ($firstPackage) {
            Registration::updateOrCreate(
                ['registration_code' => 'REG-001'],
                [
                    'user_id' => $user->id,
                    'package_id' => $firstPackage->id,
                    'full_name' => 'Jamaah Demo',
                    'nik' => '3376010101010001',
                    'passport_number' => 'X1234567',
                    'phone' => '081234567890',
                    'address' => 'Jl. Jend. Sudirman No. 10, Tegal',
                    'notes' => 'Data contoh untuk uji pelacakan kode registrasi.',
                    'status' => 'menunggu_verifikasi',
                ]
            );
        }

        if ($firstSouvenir) {
            Order::updateOrCreate(
                ['order_code' => 'ORD-001'],
                [
                    'user_id' => $user->id,
                    'souvenir_id' => $firstSouvenir->id,
                    'quantity' => 2,
                    'total_price' => (float) $firstSouvenir->price * 2,
                    'phone' => '081234567890',
                    'shipping_address' => 'Jl. Jend. Sudirman No. 10, Tegal',
                    'status' => 'menunggu_pembayaran',
                ]
            );
        }
    }
}