<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Safar & Karya — Umroh & Oleh-Oleh UMKM')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes softFadeUp {
            from {
                opacity: 0;
                transform: translateY(16px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes floatSlow {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-7px);
            }
        }

        @keyframes blobMoveA {
            0%, 100% {
                transform: translate(0px, 0px) scale(1);
            }
            50% {
                transform: translate(36px, 24px) scale(1.08);
            }
        }

        @keyframes blobMoveB {
            0%, 100% {
                transform: translate(0px, 0px) scale(1);
            }
            50% {
                transform: translate(-32px, -24px) scale(1.06);
            }
        }

        .anim-up {
            animation: softFadeUp 0.65s cubic-bezier(0.22, 1, 0.36, 1) both;
            animation-delay: var(--d, 0ms);
        }

        .anim-float {
            animation: floatSlow 4.8s ease-in-out infinite;
        }

        .bg-blob-a {
            animation: blobMoveA 12s ease-in-out infinite;
        }

        .bg-blob-b {
            animation: blobMoveB 14s ease-in-out infinite;
        }

        .soft-card {
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
                        box-shadow 0.28s cubic-bezier(0.22, 1, 0.36, 1),
                        border-color 0.28s ease;
        }

        .soft-card:hover {
            transform: translateY(-4px);
            border-color: #34D399;
            box-shadow: 0 18px 34px -16px rgba(5, 150, 105, 0.2);
        }

        @media (prefers-reduced-motion: reduce) {
            .anim-up,
            .anim-float,
            .bg-blob-a,
            .bg-blob-b,
            .soft-card {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>
</head>
<body class="relative min-h-screen bg-[#F5FBF8] text-slate-800 antialiased flex flex-col pb-16 md:pb-0 overflow-x-hidden selection:bg-emerald-200 selection:text-emerald-950">
    {{-- Animasi Latar Belakang: Soft Green Orbs + Grid Halus + Canvas Partikel --}}
    <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden" aria-hidden="true">
        <div class="absolute inset-0 bg-[radial-gradient(#10b98118_1px,transparent_1px)] [background-size:22px_22px]"></div>
        <div class="bg-blob-a absolute -top-24 -left-24 w-[26rem] h-[26rem] rounded-full bg-emerald-200/50 blur-3xl"></div>
        <div class="bg-blob-b absolute top-1/3 -right-24 w-[28rem] h-[28rem] rounded-full bg-teal-200/45 blur-3xl"></div>
        <div class="bg-blob-a absolute -bottom-28 left-1/4 w-[24rem] h-[24rem] rounded-full bg-emerald-100/70 blur-3xl" style="animation-delay: -5s;"></div>
        <canvas id="bg-particles" class="w-full h-full opacity-80"></canvas>
    </div>

    <header class="sticky top-0 z-40 bg-white/90 backdrop-blur-lg border-b border-emerald-100">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-2">
            <a href="{{ route('home') }}" class="group flex items-center gap-2.5 shrink-0">
                <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white font-black text-sm flex items-center justify-center shadow-sm transition-transform duration-300 group-hover:scale-105 group-hover:-rotate-3">
                    S
                </span>
                <div class="leading-tight">
                    <span class="block text-sm sm:text-base font-extrabold text-slate-900 tracking-tight">
                        Safar &amp; <span class="text-emerald-700">Karya</span>
                    </span>
                    <span class="hidden sm:block text-[10px] uppercase tracking-widest text-emerald-700/75">
                        Umroh &amp; Oleh-Oleh UMKM
                    </span>
                </div>
            </a>

            {{-- Menu Lengkap Desktop --}}
            <nav class="hidden lg:flex items-center gap-6 text-xs font-semibold text-slate-600">
                <a href="{{ route('home') }}#galeri-suci" class="hover:text-emerald-700 transition-colors">Makkah &amp; Nabawi</a>
                <a href="{{ route('home') }}#paket-umroh" class="hover:text-emerald-700 transition-colors">Paket Umroh</a>
                <a href="{{ route('home') }}#oleh-oleh" class="hover:text-emerald-700 transition-colors">Oleh-Oleh UMKM</a>
                <a href="{{ route('home') }}#lacak" class="hover:text-emerald-700 transition-colors">Cek Kode</a>
                <a href="{{ route('home') }}#keunggulan" class="hover:text-emerald-700 transition-colors">Layanan</a>
                <a href="https://wa.me/6285877027736?text={{ urlencode('Assalamualaikum, saya ingin bertanya seputar layanan Safar & Karya.') }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="text-emerald-700 hover:text-emerald-800 font-bold transition-colors">
                    WhatsApp
                </a>
            </nav>

            {{-- Tombol Akun & Menu Mobile --}}
            <div class="flex items-center gap-1.5 sm:gap-2 text-xs shrink-0">
                @auth
                    <a href="{{ route('bookings.index') }}" class="px-3 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold transition shadow-xs">
                        Pesanan Saya
                    </a>
                    @if (Route::has('logout'))
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="px-2.5 py-2 rounded-xl bg-white hover:bg-emerald-50 text-slate-700 border border-emerald-200 font-semibold transition">
                                Keluar
                            </button>
                        </form>
                    @endif
                @else
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="px-3 py-2 rounded-xl bg-white hover:bg-emerald-50 text-emerald-800 border border-emerald-200 font-semibold transition">
                            Masuk
                        </a>
                    @endif
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="px-3 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold transition shadow-xs">
                            Daftar
                        </a>
                    @endif
                @endauth

                <button type="button"
                        id="mobile-menu-btn"
                        aria-label="Buka Menu Navigasi"
                        aria-expanded="false"
                        class="lg:hidden p-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 transition">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                        <path d="M4 7h16M4 12h16M4 17h16"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Dropdown Menu Lengkap untuk HP / Tablet --}}
        <div id="mobile-menu-panel" class="hidden lg:hidden border-t border-emerald-100 bg-white/95 px-4 py-3 space-y-1 text-xs font-semibold text-slate-700">
            <a href="{{ route('home') }}" class="block py-2 px-3 rounded-lg hover:bg-emerald-50 hover:text-emerald-800">Beranda</a>
            <a href="{{ route('home') }}#galeri-suci" class="block py-2 px-3 rounded-lg hover:bg-emerald-50 hover:text-emerald-800">Visual Makkah &amp; Masjid Nabawi</a>
            <a href="{{ route('home') }}#paket-umroh" class="block py-2 px-3 rounded-lg hover:bg-emerald-50 hover:text-emerald-800">Paket Umroh &amp; Benefit</a>
            <a href="{{ route('home') }}#oleh-oleh" class="block py-2 px-3 rounded-lg hover:bg-emerald-50 hover:text-emerald-800">Oleh-Oleh Khas UMKM</a>
            <a href="{{ route('home') }}#lacak" class="block py-2 px-3 rounded-lg hover:bg-emerald-50 hover:text-emerald-800">Cek Kode Pendaftaran / Pesanan</a>
            <a href="{{ route('home') }}#keunggulan" class="block py-2 px-3 rounded-lg hover:bg-emerald-50 hover:text-emerald-800">Komitmen Layanan &amp; Masukan</a>
            <a href="https://wa.me/6285877027736?text={{ urlencode('Assalamualaikum, saya ingin bertanya seputar paket umroh dan oleh-oleh UMKM.') }}"
               target="_blank"
               rel="noopener noreferrer"
               class="block py-2 px-3 rounded-lg bg-emerald-50 text-emerald-800 font-bold">
                Chat WhatsApp (085877027736)
            </a>
        </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-3 sm:px-6 lg:px-8 py-6 sm:py-10">
        @yield('content')
    </main>

    {{-- Navigasi Bawah Praktis di Handphone --}}
    <div class="md:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur-md border-t border-emerald-200 px-2 py-1.5 flex items-center justify-around text-[11px] font-semibold text-slate-600">
        <a href="{{ route('home') }}#paket-umroh" class="flex flex-col items-center py-1 px-2 rounded-lg hover:text-emerald-700">
            <span>Paket</span>
        </a>
        <a href="{{ route('home') }}#oleh-oleh" class="flex flex-col items-center py-1 px-2 rounded-lg hover:text-emerald-700">
            <span>Oleh-Oleh</span>
        </a>
        <a href="{{ route('home') }}#lacak" class="flex flex-col items-center py-1 px-2 rounded-lg hover:text-emerald-700">
            <span>Cek Kode</span>
        </a>
        <a href="https://wa.me/6285877027736?text={{ urlencode('Assalamualaikum, saya ingin bertanya info paket umroh / oleh-oleh UMKM.') }}"
           target="_blank"
           rel="noopener noreferrer"
           class="flex flex-col items-center py-1 px-2.5 rounded-lg bg-emerald-600 text-white">
            <span>WA Admin</span>
        </a>
    </div>

    <footer class="border-t border-emerald-100 bg-white/90 backdrop-blur-sm py-8 mt-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
            <p>Safar &amp; Karya • Layanan Informasi Umroh &amp; Produk UMKM Lokal • WA: 085877027736</p>
            <p class="text-emerald-700 font-medium">Laravel {{ app()->version() }}</p>
        </div>
    </footer>

    <script>
        (function () {
            const btn = document.getElementById('mobile-menu-btn');
            const panel = document.getElementById('mobile-menu-panel');
            if (btn && panel) {
                btn.addEventListener('click', () => {
                    const isHidden = panel.classList.contains('hidden');
                    panel.classList.toggle('hidden', !isHidden);
                    btn.setAttribute('aria-expanded', String(isHidden));
                });
            }

            const canvas = document.getElementById('bg-particles');
            if (!canvas || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

            const ctx = canvas.getContext('2d');
            let w = 0;
            let h = 0;
            let particles = [];

            function resize() {
                w = canvas.width = window.innerWidth;
                h = canvas.height = window.innerHeight;
                const count = Math.min(26, Math.max(10, Math.floor((w * h) / 60000)));
                particles = Array.from({ length: count }, () => ({
                    x: Math.random() * w,
                    y: Math.random() * h,
                    r: 2 + Math.random() * 3,
                    vx: (Math.random() - 0.5) * 0.25,
                    vy: (Math.random() - 0.5) * 0.25,
                    a: 0.14 + Math.random() * 0.18
                }));
            }

            function draw() {
                ctx.clearRect(0, 0, w, h);
                for (const p of particles) {
                    p.x += p.vx;
                    p.y += p.vy;
                    if (p.x < -12) p.x = w + 12;
                    if (p.x > w + 12) p.x = -12;
                    if (p.y < -12) p.y = h + 12;
                    if (p.y > h + 12) p.y = -12;

                    ctx.beginPath();
                    ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                    ctx.fillStyle = `rgba(16, 185, 129, ${p.a})`;
                    ctx.fill();
                }
                requestAnimationFrame(draw);
            }

            resize();
            window.addEventListener('resize', resize);
            requestAnimationFrame(draw);
        })();
    </script>
</body>
</html>