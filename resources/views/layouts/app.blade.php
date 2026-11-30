<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MyBantu — Jasa Asisten Rumah Tangga Keluarga Jabodetabek')</title>
    <meta name="description" content="Temukan dan pesan Asisten Rumah Tangga (ART) harian maupun mingguan di Jabodetabek yang ramah, terverifikasi KTP & SKCK, dan dilindungi Rekening Bersama MyBantu.">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-mybantu-icon.png') }}">

    <!-- Family-Friendly Readable Font Pairing: Quicksand (Warm Headings) + Lexend (Large, Effortless Reading) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&family=Quicksand:wght@600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Lexend"', 'system-ui', '-apple-system', 'sans-serif'],
                        display: ['"Quicksand"', 'system-ui', 'sans-serif'],
                        serif: ['"Quicksand"', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        ocean: {
                            50: '#EEF7FE',
                            100: '#D9EEFC',
                            200: '#B5DCFA',
                            300: '#7EC1F4',
                            400: '#42A0EB',
                            500: '#1D82D4',
                            600: '#1469B0',
                            700: '#10558F',
                            800: '#0E4474',
                            900: '#0B3257',
                            950: '#07223D',
                        },
                        skycanvas: '#EAF4FC',
                        mist: {
                            50: '#F2F8FE',
                            100: '#E5F1FC',
                            200: '#C8E1F5',
                            300: '#A5CDEC',
                        },
                        ink: {
                            DEFAULT: '#0B3257',
                            muted: '#385A7C',
                            subtle: '#5B7D9E',
                        },
                        sage: {
                            50: '#ECF8F4',
                            100: '#D2EFE6',
                            200: '#A8DEC9',
                            600: '#17826B',
                            700: '#126956',
                            800: '#0F5445',
                        },
                        brand: {
                            50: '#EEF7FE',
                            100: '#D9EEFC',
                            200: '#B5DCFA',
                            500: '#1D82D4',
                            600: '#1469B0',
                            700: '#10558F',
                            900: '#0B3257',
                        }
                    },
                    boxShadow: {
                        'soft': '0 10px 28px -12px rgba(16, 85, 143, 0.14)',
                        'card': '0 16px 38px -16px rgba(16, 85, 143, 0.18)',
                        'popover': '0 20px 42px -12px rgba(11, 50, 87, 0.22)',
                    }
                }
            }
        }
    </script>
    <style>
        html {
            font-size: 17px;
        }
        @media (min-width: 1024px) {
            html {
                font-size: 18px;
            }
        }
        body {
            font-family: 'Lexend', system-ui, -apple-system, sans-serif;
            background-color: #EAF4FC;
            color: #0B3257;
            line-height: 1.65;
        }
        h1, h2, h3, .font-display {
            font-family: 'Quicksand', system-ui, sans-serif;
        }
        .tabular-nums {
            font-variant-numeric: tabular-nums;
        }

        /* Rich Calming Ocean-Blue Page Banner */
        .ocean-banner {
            background: linear-gradient(135deg, #10558F 0%, #1672B8 52%, #248AD6 100%);
        }

        /* Smooth Slide-In Animations (Left & Right) */
        .reveal-left,
        .reveal-right,
        .reveal-up {
            opacity: 0;
            transition: opacity 720ms cubic-bezier(0.22, 1, 0.36, 1), transform 780ms cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform, opacity;
        }
        .reveal-left {
            transform: translateX(-56px);
        }
        .reveal-right {
            transform: translateX(56px);
        }
        .reveal-up {
            transform: translateY(28px);
        }
        .reveal-left.is-visible,
        .reveal-right.is-visible,
        .reveal-up.is-visible {
            opacity: 1;
            transform: translate(0, 0);
        }
        @media (prefers-reduced-motion: reduce) {
            .reveal-left, .reveal-right, .reveal-up {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
        }
    </style>
</head>
<body class="bg-skycanvas text-ink antialiased flex flex-col min-h-screen text-base selection:bg-ocean-200 selection:text-ocean-950">

    @php
        $isWorker = Auth::guard('worker')->check();
        $isUser = !$isWorker && Auth::guard('web')->check();
        $currentWorker = $isWorker ? Auth::guard('worker')->user() : null;
        $currentUser = $isUser ? Auth::guard('web')->user() : null;
    @endphp

    @if($isWorker && $currentWorker)
        <!-- ====================================================================== -->
        <!-- PANEL MITRA ART: SIDEBAR KIRI PUTIH-BIRU (GAYA PORTAL MITRA RESMI)     -->
        <!-- ====================================================================== -->
        <div class="min-h-screen flex bg-skycanvas">

            <!-- Mobile Sidebar Backdrop -->
            <div id="workerSidebarBackdrop"
                 onclick="toggleWorkerSidebar()"
                 class="fixed inset-0 z-40 bg-ocean-950/50 backdrop-blur-xs hidden lg:hidden"></div>

            <!-- Sidebar Kiri Putih-Biru -->
            <aside id="workerSidebar"
                   aria-label="Navigasi Panel Mitra ART"
                   class="fixed lg:sticky top-0 left-0 z-50 h-screen w-[276px] flex-shrink-0 bg-white border-r border-ocean-200/80 shadow-[4px_0_24px_-16px_rgba(11,50,87,0.14)] flex flex-col justify-between transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-out">

                <!-- Atas: Brand MyBantu + Menu Vertikal -->
                <div class="flex flex-col flex-1 min-h-0">
                    <!-- Brand Header -->
                    <div class="px-6 py-6 border-b border-ocean-100 border-t-[4px] border-t-ocean-600 flex items-center justify-between gap-3">
                        <a href="{{ route('worker.transaksi') }}" class="flex items-center gap-3 group focus:outline-none">
                            <img src="{{ asset('images/logo-mybantu-icon.png') }}"
                                 alt="Logo MyBantu"
                                 class="h-10 w-auto object-contain group-hover:scale-[1.03] transition-transform">
                            <div class="flex flex-col leading-none">
                                <span class="font-display text-[25px] font-bold tracking-tight text-ocean-900 leading-none">
                                    My<span class="text-ocean-600">Bantu</span>
                                </span>
                                <span class="text-xs font-semibold text-ocean-600 mt-1">Panel Mitra ART</span>
                            </div>
                        </a>

                        <button type="button"
                                onclick="toggleWorkerSidebar()"
                                aria-label="Tutup menu samping"
                                class="lg:hidden p-2 rounded-xl text-ink-muted hover:text-ocean-900 hover:bg-ocean-50 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <!-- Menu Utama -->
                    <nav class="flex-1 overflow-y-auto px-4 py-6 space-y-1.5">
                        <p class="px-3 pb-2 text-xs font-semibold text-ink-subtle">Menu Utama</p>

                        <a href="{{ route('worker.transaksi') }}"
                           class="flex items-center gap-3.5 px-4 py-3.5 text-[16px] transition-colors {{ request()->routeIs('worker.transaksi*') ? 'bg-ocean-50 text-ocean-700 font-bold border-l-4 border-ocean-600 rounded-r-2xl rounded-l-md' : 'text-ink-muted hover:text-ocean-900 hover:bg-skycanvas/80 font-medium rounded-2xl' }}">
                            <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('worker.transaksi*') ? 'text-ocean-600' : 'text-ink-subtle' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            <span>Transaksi</span>
                        </a>

                        <a href="{{ route('worker.pendapatan') }}"
                           class="flex items-center gap-3.5 px-4 py-3.5 text-[16px] transition-colors {{ request()->routeIs('worker.pendapatan*') ? 'bg-ocean-50 text-ocean-700 font-bold border-l-4 border-ocean-600 rounded-r-2xl rounded-l-md' : 'text-ink-muted hover:text-ocean-900 hover:bg-skycanvas/80 font-medium rounded-2xl' }}">
                            <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('worker.pendapatan*') ? 'text-ocean-600' : 'text-ink-subtle' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Pendapatan</span>
                        </a>

                        <a href="{{ route('worker.profile') }}"
                           class="flex items-center gap-3.5 px-4 py-3.5 text-[16px] transition-colors {{ request()->routeIs('worker.profile*') ? 'bg-ocean-50 text-ocean-700 font-bold border-l-4 border-ocean-600 rounded-r-2xl rounded-l-md' : 'text-ink-muted hover:text-ocean-900 hover:bg-skycanvas/80 font-medium rounded-2xl' }}">
                            <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('worker.profile*') ? 'text-ocean-600' : 'text-ink-subtle' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            <span>Profil &amp; Tarif</span>
                        </a>

                        <div class="pt-4 mt-4 border-t border-ocean-100">
                            <p class="px-3 pb-2 text-xs font-semibold text-ink-subtle">Halaman Publik</p>
                            <a href="{{ route('product.detail', $currentWorker->id) }}"
                               target="_blank"
                               class="flex items-center justify-between px-4 py-3 text-[15px] font-medium text-ocean-700 hover:bg-ocean-50 rounded-2xl transition-colors">
                                <span class="inline-flex items-center gap-3">
                                    <svg class="w-5 h-5 text-ocean-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <span>Lihat Profil Publik</span>
                                </span>
                                <svg class="w-4 h-4 text-ocean-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                </svg>
                            </a>
                        </div>
                    </nav>
                </div>

                <!-- Bawah: Kartu Profil Mitra & Tombol Keluar -->
                <div class="p-4 border-t border-ocean-100 space-y-3 bg-white">
                    <a href="{{ route('worker.profile') }}" class="flex items-center gap-3 p-3 rounded-2xl bg-skycanvas/80 hover:bg-ocean-50 border border-ocean-100 transition-colors">
                        @if(!empty($currentWorker->foto_path))
                            <img src="{{ asset('storage/' . $currentWorker->foto_path) }}"
                                 alt="{{ $currentWorker->fullname }}"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                 class="w-11 h-11 rounded-xl object-cover border border-ocean-200 flex-shrink-0">
                            <span style="display:none" class="w-11 h-11 rounded-xl bg-ocean-600 text-white items-center justify-center text-base font-bold flex-shrink-0">
                                {{ strtoupper(substr($currentWorker->fullname, 0, 1)) }}
                            </span>
                        @else
                            <span class="w-11 h-11 rounded-xl bg-ocean-600 text-white flex items-center justify-center text-base font-bold flex-shrink-0">
                                {{ strtoupper(substr($currentWorker->fullname, 0, 1)) }}
                            </span>
                        @endif
                        <div class="min-w-0 leading-tight">
                            <p class="text-[15px] font-bold text-ocean-900 truncate">{{ $currentWorker->fullname }}</p>
                            <p class="text-xs text-ink-subtle truncate mt-0.5">{{ $currentWorker->kabupaten ?? 'Mitra ART Aktif' }}</p>
                        </div>
                    </a>

                    <form method="POST" action="{{ route('worker.logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold text-rose-700 bg-white hover:bg-rose-50 border border-rose-200/90 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <span>Keluar dari Akun</span>
                        </button>
                    </form>
                </div>
            </aside>

            <!-- Area Kerja Kanan (Konten Panel Mitra) -->
            <div class="flex-1 min-w-0 flex flex-col min-h-screen">

                <!-- Header Mobile/Tablet saja (Desktop bebas top bar dobel) -->
                <header class="lg:hidden sticky top-0 z-30 bg-white/95 backdrop-blur-md border-b border-ocean-200 px-4 h-16 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <button type="button"
                                onclick="toggleWorkerSidebar()"
                                aria-label="Buka menu navigasi"
                                class="w-10 h-10 inline-flex items-center justify-center rounded-xl text-ocean-800 bg-ocean-50 hover:bg-ocean-100 border border-ocean-200 transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                            </svg>
                        </button>
                        <a href="{{ route('worker.transaksi') }}" class="flex items-center gap-2.5">
                            <img src="{{ asset('images/logo-mybantu-icon.png') }}" alt="Logo MyBantu" class="h-8 w-auto object-contain">
                            <span class="font-display text-xl font-bold text-ocean-900">My<span class="text-ocean-600">Bantu</span></span>
                        </a>
                    </div>

                    <a href="{{ route('worker.profile') }}" class="flex items-center gap-2">
                        @if(!empty($currentWorker->foto_path))
                            <img src="{{ asset('storage/' . $currentWorker->foto_path) }}" alt="{{ $currentWorker->fullname }}" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';" class="w-9 h-9 rounded-full object-cover border border-ocean-200">
                            <span style="display:none" class="w-9 h-9 rounded-full bg-ocean-600 text-white items-center justify-center text-sm font-bold">{{ strtoupper(substr($currentWorker->fullname, 0, 1)) }}</span>
                        @else
                            <span class="w-9 h-9 rounded-full bg-ocean-600 text-white flex items-center justify-center text-sm font-bold">{{ strtoupper(substr($currentWorker->fullname, 0, 1)) }}</span>
                        @endif
                    </a>
                </header>

                <!-- FLASH NOTIFICATIONS (PANEL MITRA) -->
                @if(session('success') || session('error'))
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 w-full">
                        @if(session('success'))
                            <div class="flex items-start justify-between gap-3 p-4 rounded-2xl bg-sage-50 border border-sage-200 text-sage-800 text-sm shadow-soft" role="alert">
                                <div class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-sage-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <p class="leading-relaxed">{{ session('success') }}</p>
                                </div>
                                <button type="button" onclick="this.parentElement.remove()" class="text-sage-700/70 hover:text-sage-900 p-1" aria-label="Tutup notifikasi">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="flex items-start justify-between gap-3 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm shadow-soft" role="alert">
                                <div class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-rose-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <p class="leading-relaxed">{{ session('error') }}</p>
                                </div>
                                <button type="button" onclick="this.parentElement.remove()" class="text-rose-700/70 hover:text-rose-900 p-1" aria-label="Tutup notifikasi">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        @endif
                    </div>
                @endif

                <!-- MAIN CONTENT (PANEL MITRA) -->
                <main class="flex-1">
                    @yield('content')
                </main>

                <!-- FOOTER RINGKAS PANEL MITRA -->
                <footer class="border-t border-ocean-200/70 bg-white/70 px-6 py-4 mt-10">
                    <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-ink-subtle">
                        <p>&copy; {{ date('Y') }} MyBantu Indonesia &middot; Panel Mitra Asisten Rumah Tangga</p>
                        <p>Bantuan Mitra: <span class="font-semibold text-ocean-700">bantuan@mybantu.id</span></p>
                    </div>
                </footer>

            </div>
        </div>
    @else
    <!-- ====================================================================== -->
    <!-- UNIFIED SINGLE-BAR STICKY NAVBAR (PUBLIK & MAJIKAN — BIRU LAUT PENUH)  -->
    <!-- ====================================================================== -->
    <header class="sticky top-0 z-50 bg-gradient-to-r from-ocean-800 via-ocean-700 to-ocean-600 text-white border-b border-ocean-900/20 shadow-[0_10px_28px_-14px_rgba(11,50,87,0.45)]">
        <div class="max-w-[1400px] mx-auto px-5 sm:px-8 lg:px-10">
            <div class="flex items-center justify-between h-[88px] gap-6">

                <!-- KIRI: LOGO MYBANTU + MENU NAVIGASI GARIS BAWAH TEGAS -->
                <div class="flex items-center gap-7 lg:gap-10 h-full min-w-0">
                    <a href="{{ $isWorker ? route('worker.transaksi') : route('home') }}"
                       class="flex items-center gap-3.5 group flex-shrink-0 focus:outline-none">
                        <span class="bg-white rounded-2xl px-2.5 py-2 shadow-soft inline-flex items-center justify-center group-hover:scale-[1.03] transition-transform">
                            <img src="{{ asset('images/logo-mybantu-icon.png') }}"
                                 alt="Logo MyBantu"
                                 class="h-8 w-auto object-contain">
                        </span>
                        <div class="flex flex-col leading-none">
                            <span class="font-display text-[28px] font-bold tracking-tight text-white leading-none">
                                My<span class="text-ocean-200">Bantu</span>
                            </span>
                            @if($isWorker)
                                <span class="text-xs font-semibold text-ocean-100 mt-1 tracking-wide">Panel Mitra ART</span>
                            @endif
                        </div>
                    </a>

                    <span class="hidden lg:inline-block h-8 w-px bg-white/25 flex-shrink-0" aria-hidden="true"></span>

                    <!-- DESKTOP NAV LINKS (TEKS PUTIH BESAR 18PX, GARIS BAWAH 4PX, TANPA PIL) -->
                    <nav aria-label="Menu Navigasi Utama" class="hidden lg:flex items-center gap-8 h-full text-[18px]">
                        @if($isWorker && $currentWorker)
                            <a href="{{ route('worker.transaksi') }}"
                               class="h-full inline-flex items-center gap-2.5 border-b-[4px] whitespace-nowrap transition-colors {{ request()->routeIs('worker.transaksi*') ? 'border-white text-white font-bold' : 'border-transparent text-ocean-100/90 hover:text-white hover:border-white/40 font-medium' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                                <span>Transaksi</span>
                            </a>

                            <a href="{{ route('worker.pendapatan') }}"
                               class="h-full inline-flex items-center gap-2.5 border-b-[4px] whitespace-nowrap transition-colors {{ request()->routeIs('worker.pendapatan*') ? 'border-white text-white font-bold' : 'border-transparent text-ocean-100/90 hover:text-white hover:border-white/40 font-medium' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Pendapatan</span>
                            </a>

                            <a href="{{ route('worker.profile') }}"
                               class="h-full inline-flex items-center gap-2.5 border-b-[4px] whitespace-nowrap transition-colors {{ request()->routeIs('worker.profile*') ? 'border-white text-white font-bold' : 'border-transparent text-ocean-100/90 hover:text-white hover:border-white/40 font-medium' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                <span>Profil &amp; Tarif</span>
                            </a>
                        @else
                            <a href="{{ route('home') }}"
                               class="h-full inline-flex items-center border-b-[4px] whitespace-nowrap transition-colors {{ request()->routeIs('home') ? 'border-white text-white font-bold' : 'border-transparent text-ocean-100/90 hover:text-white hover:border-white/40 font-medium' }}">
                                Beranda
                            </a>

                            <a href="{{ route('product') }}"
                               class="h-full inline-flex items-center border-b-[4px] whitespace-nowrap transition-colors {{ request()->routeIs('product*') ? 'border-white text-white font-bold' : 'border-transparent text-ocean-100/90 hover:text-white hover:border-white/40 font-medium' }}">
                                Cari ART
                            </a>

                            <a href="{{ route('about') }}"
                               class="h-full inline-flex items-center border-b-[4px] whitespace-nowrap transition-colors {{ request()->routeIs('about') ? 'border-white text-white font-bold' : 'border-transparent text-ocean-100/90 hover:text-white hover:border-white/40 font-medium' }}">
                                Cara Kerja
                            </a>

                            <a href="{{ route('contact') }}"
                               class="h-full inline-flex items-center border-b-[4px] whitespace-nowrap transition-colors {{ request()->routeIs('contact') ? 'border-white text-white font-bold' : 'border-transparent text-ocean-100/90 hover:text-white hover:border-white/40 font-medium' }}">
                                Bantuan
                            </a>

                            @if($isUser)
                                <a href="{{ route('transaksi') }}"
                                   class="h-full inline-flex items-center border-b-[4px] whitespace-nowrap transition-colors {{ request()->routeIs('transaksi*') ? 'border-white text-white font-bold' : 'border-transparent text-ocean-100/90 hover:text-white hover:border-white/40 font-medium' }}">
                                    Pesanan Saya
                                </a>
                            @endif
                        @endif
                    </nav>
                </div>

                <!-- KANAN: AKUN / LOGIN-DAFTAR (KONTRAS TINGGI, SELALU TERLIHAT) -->
                <div class="hidden lg:flex items-center gap-5 flex-shrink-0">
                    @if($isWorker && $currentWorker)
                        <!-- Dropdown Profil Mitra ART -->
                        <div class="relative" data-dropdown-container>
                            <button type="button"
                                    onclick="toggleAccountDropdown('workerAccountMenu')"
                                    aria-expanded="false"
                                    class="flex items-center gap-3.5 px-3 py-2 rounded-2xl hover:bg-white/15 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-white/40">
                                @if(!empty($currentWorker->foto_path))
                                    <img src="{{ asset('storage/' . $currentWorker->foto_path) }}"
                                         alt="{{ $currentWorker->fullname }}"
                                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                         class="w-11 h-11 rounded-full object-cover border-2 border-white/75">
                                    <span style="display:none" class="w-11 h-11 rounded-full bg-white text-ocean-800 items-center justify-center text-base font-bold">
                                        {{ strtoupper(substr($currentWorker->fullname, 0, 1)) }}
                                    </span>
                                @else
                                    <span class="w-11 h-11 rounded-full bg-white text-ocean-800 flex items-center justify-center text-base font-bold">
                                        {{ strtoupper(substr($currentWorker->fullname, 0, 1)) }}
                                    </span>
                                @endif
                                <div class="text-left leading-tight">
                                    <span class="block text-[16px] font-semibold text-white max-w-[180px] truncate">{{ $currentWorker->fullname }}</span>
                                    <span class="block text-[13px] text-ocean-100 max-w-[180px] truncate">{{ $currentWorker->kabupaten ?? 'Mitra ART Aktif' }}</span>
                                </div>
                                <svg class="w-4 h-4 text-ocean-100 ml-0.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <div id="workerAccountMenu" class="hidden absolute right-0 mt-2.5 w-64 bg-white rounded-2xl border border-ocean-200 shadow-popover py-2 z-50 text-ocean-900">
                                <div class="px-4 py-3 border-b border-ocean-100">
                                    <p class="text-sm font-semibold text-ocean-900 truncate">{{ $currentWorker->fullname }}</p>
                                    <p class="text-xs text-ink-subtle truncate mt-0.5">{{ $currentWorker->email }}</p>
                                </div>
                                <div class="py-1 text-sm">
                                    <a href="{{ route('worker.transaksi') }}" class="block px-4 py-2.5 text-ink-muted hover:text-ocean-900 hover:bg-ocean-50 transition-colors">Transaksi Masuk</a>
                                    <a href="{{ route('worker.pendapatan') }}" class="block px-4 py-2.5 text-ink-muted hover:text-ocean-900 hover:bg-ocean-50 transition-colors">Rekap Pendapatan</a>
                                    <a href="{{ route('worker.profile') }}" class="block px-4 py-2.5 text-ink-muted hover:text-ocean-900 hover:bg-ocean-50 transition-colors">Profil &amp; Tarif</a>
                                    <a href="{{ route('product.detail', $currentWorker->id) }}" target="_blank" class="flex items-center justify-between px-4 py-2.5 text-ocean-700 font-medium hover:bg-ocean-50 transition-colors">
                                        <span>Lihat Profil Publik</span>
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    </a>
                                </div>
                                <div class="border-t border-ocean-100 pt-1">
                                    <form method="POST" action="{{ route('worker.logout') }}">
                                        @csrf
                                        <button type="submit" class="w-full text-left flex items-center gap-2.5 px-4 py-2.5 text-sm font-semibold text-rose-700 hover:bg-rose-50 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                            </svg>
                                            <span>Keluar dari Akun</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                    @elseif($isUser && $currentUser)
                        <!-- Dropdown Profil Majikan -->
                        <div class="relative" data-dropdown-container>
                            <button type="button"
                                    onclick="toggleAccountDropdown('userAccountMenu')"
                                    aria-expanded="false"
                                    class="flex items-center gap-3.5 px-3 py-2 rounded-2xl hover:bg-white/15 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-white/40">
                                @if(!empty($currentUser->foto_path))
                                    <img src="{{ asset('storage/' . $currentUser->foto_path) }}"
                                         alt="{{ $currentUser->name }}"
                                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                         class="w-11 h-11 rounded-full object-cover border-2 border-white/75">
                                    <span style="display:none" class="w-11 h-11 rounded-full bg-white text-ocean-800 items-center justify-center text-base font-bold">
                                        {{ strtoupper(substr($currentUser->name, 0, 1)) }}
                                    </span>
                                @else
                                    <span class="w-11 h-11 rounded-full bg-white text-ocean-800 flex items-center justify-center text-base font-bold">
                                        {{ strtoupper(substr($currentUser->name, 0, 1)) }}
                                    </span>
                                @endif
                                <div class="text-left leading-tight">
                                    <span class="block text-[16px] font-semibold text-white max-w-[175px] truncate">{{ $currentUser->name }}</span>
                                    <span class="block text-[13px] font-medium text-ocean-100 tabular-nums">Saldo: Rp {{ number_format($currentUser->saldo ?? 0, 0, ',', '.') }}</span>
                                </div>
                                <svg class="w-4 h-4 text-ocean-100 ml-0.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <div id="userAccountMenu" class="hidden absolute right-0 mt-2.5 w-64 bg-white rounded-2xl border border-ocean-200 shadow-popover py-2 z-50 text-ocean-900">
                                <div class="px-4 py-3 border-b border-ocean-100">
                                    <p class="text-sm font-semibold text-ocean-900 truncate">{{ $currentUser->name }}</p>
                                    <div class="flex items-center justify-between mt-1.5 text-xs">
                                        <span class="text-ink-subtle">Saldo Akun</span>
                                        <span class="font-semibold text-sage-700 tabular-nums">Rp {{ number_format($currentUser->saldo ?? 0, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                                <div class="py-1 text-sm">
                                    <a href="{{ route('transaksi') }}" class="block px-4 py-2.5 text-ink-muted hover:text-ocean-900 hover:bg-ocean-50 transition-colors">Pesanan Saya</a>
                                    <a href="{{ route('user.profile') }}" class="block px-4 py-2.5 text-ink-muted hover:text-ocean-900 hover:bg-ocean-50 transition-colors">Profil Saya</a>
                                </div>
                                <div class="border-t border-ocean-100 pt-1">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="w-full text-left flex items-center gap-2.5 px-4 py-2.5 text-sm font-semibold text-rose-700 hover:bg-rose-50 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                            </svg>
                                            <span>Keluar dari Akun</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                    @else
                        <!-- Guest Actions (Bersih, Tegas, Kontras Tinggi) -->
                        <a href="{{ route('register.seller') }}"
                           class="text-[16px] font-medium text-ocean-100 hover:text-white whitespace-nowrap transition-colors">
                            Gabung Mitra ART
                        </a>
                        <span class="h-6 w-px bg-white/25" aria-hidden="true"></span>
                        <a href="{{ route('login') }}"
                           class="text-[16px] font-semibold text-white hover:text-ocean-100 px-2.5 py-2 whitespace-nowrap transition-colors">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center justify-center text-[16px] font-bold text-ocean-800 bg-white hover:bg-ocean-50 px-5 py-2.5 rounded-xl shadow-soft whitespace-nowrap transition-colors">
                            Daftar Majikan
                        </a>
                    @endif
                </div>

                <!-- MOBILE / TABLET MENU BUTTON -->
                <div class="flex lg:hidden items-center">
                    <button type="button"
                            id="mobileMenuBtn"
                            onclick="toggleMobileMenu()"
                            class="w-11 h-11 inline-flex items-center justify-center rounded-xl text-white bg-white/15 hover:bg-white/25 border border-white/25 focus:outline-none focus-visible:ring-2 focus-visible:ring-white/40 transition-colors"
                            aria-label="Buka menu navigasi">
                        <svg class="w-6 h-6" id="hamburgerIcon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                        </svg>
                        <svg class="w-6 h-6 hidden" id="closeIcon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

            </div>
        </div>

        <!-- MOBILE / TABLET NAVIGATION DRAWER -->
        <div id="mobileMenu" class="hidden lg:hidden border-t border-ocean-200 bg-white text-ocean-900 px-4 pt-4 pb-6 space-y-4 shadow-popover">
            @if($isWorker && $currentWorker)
                <div class="flex items-center justify-between p-4 bg-ocean-50 rounded-2xl border border-ocean-200">
                    <div class="flex items-center gap-3 min-w-0">
                        @if(!empty($currentWorker->foto_path))
                            <img src="{{ asset('storage/' . $currentWorker->foto_path) }}" alt="{{ $currentWorker->fullname }}" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';" class="w-11 h-11 rounded-full object-cover border border-ocean-200">
                            <span style="display:none" class="w-11 h-11 rounded-full bg-ocean-600 text-white items-center justify-center text-base font-bold">{{ strtoupper(substr($currentWorker->fullname, 0, 1)) }}</span>
                        @else
                            <span class="w-11 h-11 rounded-full bg-ocean-600 text-white flex items-center justify-center text-base font-bold">{{ strtoupper(substr($currentWorker->fullname, 0, 1)) }}</span>
                        @endif
                        <div class="min-w-0">
                            <p class="text-base font-semibold text-ocean-900 truncate">{{ $currentWorker->fullname }}</p>
                            <p class="text-xs text-ocean-700">{{ $currentWorker->kabupaten ?? 'Panel Mitra ART' }}</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('worker.logout') }}">
                        @csrf
                        <button type="submit" class="text-sm font-semibold text-rose-700 bg-white px-3.5 py-2 rounded-xl border border-rose-200">Keluar</button>
                    </form>
                </div>

                <div class="space-y-1 text-base">
                    <a href="{{ route('worker.transaksi') }}" class="block px-4 py-3 rounded-xl font-medium {{ request()->routeIs('worker.transaksi*') ? 'bg-ocean-100 text-ocean-800 font-semibold' : 'text-ink-muted hover:bg-ocean-50' }}">Transaksi</a>
                    <a href="{{ route('worker.pendapatan') }}" class="block px-4 py-3 rounded-xl font-medium {{ request()->routeIs('worker.pendapatan*') ? 'bg-ocean-100 text-ocean-800 font-semibold' : 'text-ink-muted hover:bg-ocean-50' }}">Pendapatan</a>
                    <a href="{{ route('worker.profile') }}" class="block px-4 py-3 rounded-xl font-medium {{ request()->routeIs('worker.profile*') ? 'bg-ocean-100 text-ocean-800 font-semibold' : 'text-ink-muted hover:bg-ocean-50' }}">Profil &amp; Tarif</a>
                    <a href="{{ route('product.detail', $currentWorker->id) }}" target="_blank" class="flex items-center justify-between px-4 py-3 rounded-xl text-ocean-700 font-medium hover:bg-ocean-50">
                        <span>Lihat Profil Publik</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                </div>
            @else
                <div class="space-y-1 text-base">
                    <a href="{{ route('home') }}" class="block px-4 py-3 rounded-xl font-medium {{ request()->routeIs('home') ? 'bg-ocean-100 text-ocean-800 font-semibold' : 'text-ink-muted hover:bg-ocean-50' }}">Beranda</a>
                    <a href="{{ route('product') }}" class="block px-4 py-3 rounded-xl font-medium {{ request()->routeIs('product*') ? 'bg-ocean-100 text-ocean-800 font-semibold' : 'text-ink-muted hover:bg-ocean-50' }}">Cari ART</a>
                    <a href="{{ route('about') }}" class="block px-4 py-3 rounded-xl font-medium {{ request()->routeIs('about') ? 'bg-ocean-100 text-ocean-800 font-semibold' : 'text-ink-muted hover:bg-ocean-50' }}">Cara Kerja &amp; Rekber</a>
                    <a href="{{ route('contact') }}" class="block px-4 py-3 rounded-xl font-medium {{ request()->routeIs('contact') ? 'bg-ocean-100 text-ocean-800 font-semibold' : 'text-ink-muted hover:bg-ocean-50' }}">Bantuan</a>
                </div>

                <div class="border-t border-ocean-100 pt-4 space-y-3">
                    @if($isUser && $currentUser)
                        <div class="flex items-center justify-between p-4 bg-ocean-50 rounded-2xl border border-ocean-200">
                            <div class="flex items-center gap-3 min-w-0">
                                @if(!empty($currentUser->foto_path))
                                    <img src="{{ asset('storage/' . $currentUser->foto_path) }}" alt="{{ $currentUser->name }}" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';" class="w-10 h-10 rounded-full object-cover">
                                    <span style="display:none" class="w-10 h-10 rounded-full bg-ocean-600 text-white items-center justify-center text-sm font-bold">{{ strtoupper(substr($currentUser->name, 0, 1)) }}</span>
                                @else
                                    <span class="w-10 h-10 rounded-full bg-ocean-600 text-white flex items-center justify-center text-sm font-bold">{{ strtoupper(substr($currentUser->name, 0, 1)) }}</span>
                                @endif
                                <div class="min-w-0">
                                    <p class="text-base font-semibold text-ocean-900 truncate">{{ $currentUser->name }}</p>
                                    <p class="text-xs font-medium text-sage-700 tabular-nums">Saldo: Rp {{ number_format($currentUser->saldo ?? 0, 0, ',', '.') }}</p>
                                </div>
                            </div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="text-sm font-semibold text-rose-700 bg-white px-3.5 py-2 rounded-xl border border-rose-200">Keluar</button>
                            </form>
                        </div>
                        <div class="grid grid-cols-2 gap-2.5 text-center text-base font-medium">
                            <a href="{{ route('transaksi') }}" class="py-3 bg-ocean-100 text-ocean-800 rounded-xl">Pesanan Saya</a>
                            <a href="{{ route('user.profile') }}" class="py-3 bg-mist-100 text-ocean-900 rounded-xl">Profil Saya</a>
                        </div>
                    @else
                        <div class="grid grid-cols-2 gap-2.5 text-base">
                            <a href="{{ route('login') }}" class="text-center font-semibold text-ocean-900 bg-ocean-50 hover:bg-ocean-100 border border-ocean-200 py-3 rounded-xl transition-colors">Masuk</a>
                            <a href="{{ route('register') }}" class="text-center font-semibold text-white bg-ocean-600 hover:bg-ocean-700 py-3 rounded-xl transition-colors">Daftar Majikan</a>
                        </div>
                        <a href="{{ route('register.seller') }}" class="block text-center text-base font-semibold text-ocean-700 bg-ocean-50 hover:bg-ocean-100 border border-ocean-200 py-3 rounded-xl transition-colors">
                            Ingin bekerja? Gabung Mitra ART
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </header>

    <!-- FLASH NOTIFICATIONS -->
    @if(session('success') || session('error'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-5 w-full">
            @if(session('success'))
                <div class="flex items-start justify-between gap-3 p-4 rounded-2xl bg-sage-50 border border-sage-200 text-sage-800 text-sm shadow-soft" role="alert">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-sage-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="leading-relaxed">{{ session('success') }}</p>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-sage-700/70 hover:text-sage-900 p-1" aria-label="Tutup notifikasi">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="flex items-start justify-between gap-3 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm shadow-soft" role="alert">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-rose-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="leading-relaxed">{{ session('error') }}</p>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-rose-700/70 hover:text-rose-900 p-1" aria-label="Tutup notifikasi">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif
        </div>
    @endif

    <!-- MAIN CONTENT -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- DEEP OCEAN ANCHOR FOOTER -->
    <footer class="bg-ocean-900 text-ocean-100/90 pt-16 pb-10 mt-20 border-t-4 border-ocean-600">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10 pb-12 border-b border-white/15">

                <!-- Brand Narrative -->
                <div class="md:col-span-4 space-y-4">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                        <span class="bg-white rounded-xl px-2.5 py-2 shadow-soft inline-flex items-center justify-center">
                            <img src="{{ asset('images/logo-mybantu-icon.png') }}"
                                 alt="Logo MyBantu"
                                 class="h-8 w-auto object-contain">
                        </span>
                        <span class="font-display text-[26px] font-bold tracking-tight text-white leading-none">
                            My<span class="text-ocean-300">Bantu</span>
                        </span>
                    </a>

                    <p class="text-sm text-ocean-100/80 leading-relaxed max-w-sm">
                        Layanan pencarian dan pemesanan Asisten Rumah Tangga keluarga wilayah Jabodetabek dengan verifikasi resmi serta perlindungan Rekening Bersama.
                    </p>

                    <div class="inline-flex items-center gap-2 text-xs font-medium text-ocean-100 bg-white/10 border border-white/15 px-3.5 py-2 rounded-xl">
                        <svg class="w-4 h-4 text-ocean-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                        <span>100% Terlindungi Rekber Resmi</span>
                    </div>
                </div>

                <!-- Navigasi -->
                <div class="md:col-span-2 md:col-start-6">
                    <h4 class="font-display text-sm font-bold text-white uppercase tracking-wider mb-4">Navigasi</h4>
                    <ul class="space-y-3 text-sm text-ocean-100/80">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a></li>
                        <li><a href="{{ route('product') }}" class="hover:text-white transition-colors">Cari ART Jabodetabek</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-white transition-colors">Cara Kerja &amp; Rekber</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-white transition-colors">Pusat Bantuan</a></li>
                    </ul>
                </div>

                <!-- Layanan & Kemitraan -->
                <div class="md:col-span-3">
                    <h4 class="font-display text-sm font-bold text-white uppercase tracking-wider mb-4">Layanan &amp; Kemitraan</h4>
                    <ul class="space-y-3 text-sm text-ocean-100/80">
                        <li><a href="{{ route('register') }}" class="hover:text-white transition-colors">Daftar Akun Majikan</a></li>
                        <li><a href="{{ route('register.seller') }}" class="hover:text-white transition-colors">Gabung Mitra ART</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-white transition-colors">Masuk Akun</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-white transition-colors">Verifikasi KTP &amp; SKCK</a></li>
                    </ul>
                </div>

                <!-- Kontak -->
                <div class="md:col-span-3">
                    <h4 class="font-display text-sm font-bold text-white uppercase tracking-wider mb-4">Layanan Pelanggan</h4>
                    <div class="space-y-3.5 text-sm text-ocean-100/80">
                        <div class="flex items-start gap-2.5">
                            <svg class="w-5 h-5 text-ocean-300 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <span>bantuan@mybantu.id</span>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <svg class="w-5 h-5 text-ocean-300 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Setiap Hari, 08.00 – 21.00 WIB</span>
                        </div>
                    </div>
                </div>

            </div>

            <div class="pt-7 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-ocean-200/75">
                <p>&copy; {{ date('Y') }} MyBantu Indonesia. Seluruh hak cipta dilindungi.</p>
                <div class="flex items-center gap-6">
                    <a href="{{ route('about') }}" class="hover:text-white transition-colors">Kebijakan Privasi</a>
                    <a href="{{ route('about') }}" class="hover:text-white transition-colors">Syarat &amp; Ketentuan</a>
                    <a href="{{ route('admin.login') }}" class="hover:text-white transition-colors inline-flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        <span>Portal Admin</span>
                    </a>
                </div>
            </div>
        </div>
    </footer>
    @endif

    <!-- Navigation, Dropdown & Scroll Slide-In Reveal Scripts -->
    <script>
        function toggleWorkerSidebar() {
            const sidebar = document.getElementById('workerSidebar');
            const backdrop = document.getElementById('workerSidebarBackdrop');
            if (!sidebar || !backdrop) return;
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }

        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            const hamburger = document.getElementById('hamburgerIcon');
            const close = document.getElementById('closeIcon');
            if (!menu) return;

            const isHidden = menu.classList.contains('hidden');
            menu.classList.toggle('hidden', !isHidden);
            hamburger.classList.toggle('hidden', isHidden);
            close.classList.toggle('hidden', !isHidden);
        }

        function toggleAccountDropdown(menuId) {
            const target = document.getElementById(menuId);
            if (!target) return;
            target.classList.toggle('hidden');
        }

        document.addEventListener('click', function (event) {
            document.querySelectorAll('[data-dropdown-container]').forEach(function (container) {
                if (!container.contains(event.target)) {
                    const panel = container.querySelector('[id$="AccountMenu"]');
                    if (panel) panel.classList.add('hidden');
                }
            });
        });

        document.addEventListener('DOMContentLoaded', function () {
            const revealEls = document.querySelectorAll('.reveal-left, .reveal-right, .reveal-up');
            if (!revealEls.length) return;

            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.14, rootMargin: '0px 0px -40px 0px' });

                revealEls.forEach(function (el) { observer.observe(el); });
            } else {
                revealEls.forEach(function (el) { el.classList.add('is-visible'); });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
