@extends('layouts.app')

@section('title', 'MyBantu — Jasa Asisten Rumah Tangga Keluarga Jabodetabek')

@section('content')
@php
    $areas = $jabodetabekAreas ?? \App\Http\Controllers\WorkerController::jabodetabekAreas();
    $heroSlides = [
        [
            'img' => asset('images/mitra-art.jpg'),
            'alt' => 'Mitra ART MyBantu ramah berseragam biru siap membantu pekerjaan rumah tangga',
            'tag' => 'Mitra Terverifikasi',
            'title' => 'Ramah, Rapi & Siap Membantu',
            'desc' => 'Setiap mitra melewati pemeriksaan KTP & SKCK sebelum melayani rumah Anda.',
        ],
        [
            'img' => asset('images/keluarga-bahagia.jpg'),
            'alt' => 'Keluarga bahagia bersantai bersama anak di ruang keluarga yang nyaman',
            'tag' => 'Nyaman untuk Keluarga',
            'title' => 'Waktu Lebih Hangat Bersama Anak',
            'desc' => 'Serahkan urusan pekerjaan rumah tangga harian agar momen dengan keluarga anda makin berkualitas.',
        ],
        [
            'img' => asset('images/rumah-bersih.jpg'),
            'alt' => 'Ruang keluarga bersih, terang, dan tertata rapi berkat bantuan Mitra ART MyBantu',
            'tag' => 'Rumah Bersih Terawat',
            'title' => 'Pulang ke Rumah yang Bersih & Nyaman',
            'desc' => 'Pembayaran dijaga 100% melalui Rekening Bersama sampai pekerjaan selesai.',
        ],
    ];
@endphp

<div class="overflow-x-hidden">

    <!-- RICH OCEAN-BLUE HERO BANNER + HORIZONTAL AUTO-SLIDE -->
    <section class="ocean-banner text-white relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20 lg:py-24">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">

                <!-- Hero Kiri: Pesan Ramah Keluarga & Pencarian Jabodetabek -->
                <div class="lg:col-span-7 space-y-7">
                    <div class="inline-flex items-center gap-2 bg-white/15 backdrop-blur-xs border border-white/25 text-white text-sm font-medium px-4 py-2 rounded-full">
                        <svg class="w-4 h-4 text-ocean-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>Melayani Area Jabodetabek · Rekber Amanah</span>
                    </div>

                    <h1 class="font-display text-4xl sm:text-5xl lg:text-[54px] font-bold text-white tracking-tight leading-[1.14]">
                        Asisten Rumah Tangga Ramah untuk Kenyamanan Keluarga Anda
                    </h1>

                    <p class="text-base sm:text-lg text-ocean-100 leading-relaxed max-w-2xl">
                        Temukan Mitra ART harian dan mingguan di wilayah <strong class="text-white font-semibold">Jakarta, Bogor, Depok, Tangerang, dan Bekasi</strong> yang terverifikasi KTP &amp; SKCK serta dilindungi sistem Rekening Bersama.
                    </p>

                    <!-- Bar Pencarian 2 Langkah: 1. Tanggal Kerja -> 2. Lokasi Anda -->
                    @php
                        $heroLocations = $selectableLocations ?? ['Jakarta Pusat', 'Jakarta Selatan', 'Jakarta Timur', 'Jakarta Barat', 'Jakarta Utara', 'Kota Depok', 'Kota Bogor', 'Kota Tangerang', 'Kota Tangerang Selatan', 'Kota Bekasi'];
                        $defaultHeroDate = ($bookingSearch['tanggal_mulai'] ?? null) ?: date('Y-m-d', strtotime('+1 day'));
                        $defaultHeroOrigin = $requesterLocation['label'] ?? '';
                    @endphp
                    <form action="{{ route('product') }}" method="GET"
                          class="bg-white rounded-3xl p-3 sm:p-4 max-w-2xl shadow-card border-2 border-ocean-200/70 space-y-3">
                        <input type="hidden" name="sort" value="nearest">
                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2.5">
                            <!-- Langkah 1: Tanggal Kerja -->
                            <div class="sm:col-span-4">
                                <label for="heroTanggal" class="block text-[11px] font-semibold uppercase tracking-wider text-ocean-700 mb-1 px-1">1. Tanggal Kerja</label>
                                <input type="date"
                                       name="tanggal_mulai"
                                       id="heroTanggal"
                                       min="{{ date('Y-m-d') }}"
                                       value="{{ $defaultHeroDate }}"
                                       required
                                       class="w-full bg-ocean-50/70 border border-ocean-200 hover:border-ocean-400 focus:bg-white focus:border-ocean-600 rounded-2xl px-3.5 py-3 text-sm font-semibold text-ocean-900 focus:outline-none focus:ring-2 focus:ring-ocean-500/20 transition-colors">
                            </div>

                            <!-- Tipe Layanan -->
                            <div class="sm:col-span-3">
                                <label for="heroTipe" class="block text-[11px] font-semibold uppercase tracking-wider text-ocean-700 mb-1 px-1">Paket</label>
                                <select name="tipe_pekerjaan"
                                        id="heroTipe"
                                        class="w-full bg-ocean-50/70 border border-ocean-200 hover:border-ocean-400 focus:bg-white focus:border-ocean-600 rounded-2xl px-3 py-3 text-sm font-semibold text-ocean-900 focus:outline-none focus:ring-2 focus:ring-ocean-500/20 transition-colors">
                                    <option value="Harian" {{ ($bookingSearch['tipe_pekerjaan'] ?? 'Harian') === 'Harian' ? 'selected' : '' }}>Harian</option>
                                    <option value="Mingguan" {{ ($bookingSearch['tipe_pekerjaan'] ?? '') === 'Mingguan' ? 'selected' : '' }}>Mingguan</option>
                                </select>
                            </div>

                            <!-- Langkah 2: Lokasi Anda -->
                            <div class="sm:col-span-5">
                                <label for="heroOrigin" class="block text-[11px] font-semibold uppercase tracking-wider text-ocean-700 mb-1 px-1">2. Lokasi Anda</label>
                                <select name="origin"
                                        id="heroOrigin"
                                        required
                                        class="w-full bg-ocean-50/70 border border-ocean-200 hover:border-ocean-400 focus:bg-white focus:border-ocean-600 rounded-2xl px-3.5 py-3 text-sm font-semibold text-ocean-900 focus:outline-none focus:ring-2 focus:ring-ocean-500/20 transition-colors">
                                    <option value="">Pilih Area Anda...</option>
                                    @foreach($heroLocations as $locName)
                                        <option value="{{ $locName }}" {{ strcasecmp($defaultHeroOrigin, $locName) === 0 ? 'selected' : '' }}>
                                            {{ $locName }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <button type="submit"
                                class="w-full inline-flex items-center justify-center gap-2 bg-ocean-600 hover:bg-ocean-700 text-white font-semibold text-[15px] px-7 py-3.5 rounded-2xl transition-colors shadow-soft cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <span>Cari Mitra ART Tersedia &amp; Terdekat</span>
                        </button>
                    </form>

                    <!-- Quick Area Chips Jabodetabek -->
                    <div class="flex flex-wrap items-center gap-2 pt-1">
                        <span class="text-sm text-ocean-100/90 mr-1">Area Populer:</span>
                        @foreach($areas as $areaKey => $area)
                            <a href="{{ route('product', ['area' => $areaKey]) }}"
                               class="text-sm font-medium bg-white/15 hover:bg-white hover:text-ocean-800 text-white border border-white/25 px-3.5 py-1.5 rounded-full transition-colors">
                                {{ $area['label'] }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Hero Kanan: Auto-Slide Horizontal Carousel dari 3 Foto User -->
                <div class="lg:col-span-5">
                    <div id="heroCarousel"
                         class="relative rounded-[28px] overflow-hidden bg-white/10 border-4 border-white/25 shadow-2xl"
                         onmouseenter="pauseHeroSlider()"
                         onmouseleave="resumeHeroSlider()">

                        <!-- Track Horizontal Slide -->
                        <div id="heroSlideTrack" class="flex transition-transform duration-700 ease-out" style="transform: translateX(0%);">
                            @foreach($heroSlides as $slide)
                                <div class="w-full flex-shrink-0 relative aspect-square">
                                    <img src="{{ $slide['img'] }}"
                                         alt="{{ $slide['alt'] }}"
                                         class="w-full h-full object-cover">
                                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-ocean-950/90 via-ocean-950/55 to-transparent p-6 pt-16 text-white">
                                        <span class="inline-block text-xs font-semibold uppercase tracking-wider bg-ocean-500/90 text-white px-3 py-1 rounded-full mb-2">
                                            {{ $slide['tag'] }}
                                        </span>
                                        <h2 class="font-display text-2xl font-bold leading-snug text-white">
                                            {{ $slide['title'] }}
                                        </h2>
                                        <p class="text-sm text-ocean-100 mt-1 leading-relaxed">
                                            {{ $slide['desc'] }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Tombol Navigasi Slide Kiri / Kanan -->
                        <button type="button"
                                onclick="stepHeroSlide(-1)"
                                aria-label="Slide sebelumnya"
                                class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/90 hover:bg-white text-ocean-900 shadow-soft flex items-center justify-center transition-transform hover:scale-105">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                            </svg>
                        </button>
                        <button type="button"
                                onclick="stepHeroSlide(1)"
                                aria-label="Slide berikutnya"
                                class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/90 hover:bg-white text-ocean-900 shadow-soft flex items-center justify-center transition-transform hover:scale-105">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>

                        <!-- Indikator Titik Slide -->
                        <div class="absolute top-4 right-4 flex items-center gap-2 bg-ocean-950/45 backdrop-blur-xs px-3 py-1.5 rounded-full">
                            @foreach($heroSlides as $idx => $s)
                                <button type="button"
                                        onclick="goToHeroSlide({{ $idx }})"
                                        data-hero-dot="{{ $idx }}"
                                        aria-label="Pilih slide {{ $idx + 1 }}"
                                        class="h-2.5 rounded-full transition-all duration-300 {{ $idx === 0 ? 'w-7 bg-white' : 'w-2.5 bg-white/50 hover:bg-white/80' }}"></button>
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- STRIP KEUNGGULAN KELUARGA (4 KARTU BIRU MUDA & PUTIH) -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-7 relative z-10">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="bg-white rounded-3xl p-6 border-2 border-ocean-100 shadow-soft space-y-2 reveal-up">
                <div class="w-11 h-11 rounded-2xl bg-ocean-100 text-ocean-700 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <p class="font-display text-2xl font-bold text-ocean-900">100% Rekber</p>
                <p class="text-sm text-ink-muted leading-relaxed">Dana dijaga di rekening bersama hingga pekerjaan Anda konfirmasi selesai.</p>
            </div>

            <div class="bg-white rounded-3xl p-6 border-2 border-ocean-100 shadow-soft space-y-2 reveal-up">
                <div class="w-11 h-11 rounded-2xl bg-ocean-100 text-ocean-700 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <p class="font-display text-2xl font-bold text-ocean-900">KTP &amp; SKCK</p>
                <p class="text-sm text-ink-muted leading-relaxed">Identitas setiap mitra diperiksa terlebih dahulu agar keluarga tenang.</p>
            </div>

            <div class="bg-white rounded-3xl p-6 border-2 border-ocean-100 shadow-soft space-y-2 reveal-up">
                <div class="w-11 h-11 rounded-2xl bg-ocean-100 text-ocean-700 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <p class="font-display text-2xl font-bold text-ocean-900">Jabodetabek</p>
                <p class="text-sm text-ink-muted leading-relaxed">Jangkauan luas mencakup Jakarta, Bogor, Depok, Tangerang, dan Bekasi.</p>
            </div>

            <div class="bg-white rounded-3xl p-6 border-2 border-ocean-100 shadow-soft space-y-2 reveal-up">
                <div class="w-11 h-11 rounded-2xl bg-ocean-100 text-ocean-700 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <p class="font-display text-2xl font-bold text-ocean-900">Fleksibel</p>
                <p class="text-sm text-ink-muted leading-relaxed">Tersedia pilihan harian maupun mingguan dengan tarif transparan.</p>
            </div>
        </div>
    </section>

    <!-- CERITA KELUARGA MYBANTU: ANIMASI SLIDE-IN BERGANTIAN KIRI & KANAN -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24 space-y-16 sm:space-y-24">
        <div class="text-center max-w-3xl mx-auto space-y-3 reveal-up">
            <span class="inline-block text-sm font-semibold text-ocean-700 bg-ocean-100 border border-ocean-200 px-4 py-1.5 rounded-full">
                Hadir untuk Kehangatan Rumah Anda
            </span>
            <h2 class="font-display text-3xl sm:text-4xl lg:text-[42px] font-bold text-ocean-900 leading-tight">
                Kenapa Banyak Keluarga di Jabodetabek Memilih MyBantu?
            </h2>
        </div>

        <!-- STORY 1: FOTO DI KIRI (SLIDE DARI KIRI), TEKS DI KANAN (SLIDE DARI KANAN) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-14 items-center">
            <div class="lg:col-span-6 reveal-left">
                <div class="bg-white p-3 sm:p-4 rounded-[32px] border-2 border-ocean-200/80 shadow-card">
                    <div class="rounded-[24px] overflow-hidden aspect-[4/3]">
                        <img src="{{ asset('images/keluarga-bahagia.jpg') }}"
                             alt="Keluarga bahagia menikmati waktu bersama anak di ruang tamu"
                             class="w-full h-full object-cover hover:scale-[1.03] transition-transform duration-500">
                    </div>
                </div>
            </div>

            <div class="lg:col-span-6 space-y-5 reveal-right">
                <span class="inline-flex items-center gap-2 text-sm font-semibold text-ocean-700 bg-white border border-ocean-200 px-4 py-1.5 rounded-full shadow-2xs">
                    01 · Ramah Keluarga
                </span>
                <h3 class="font-display text-3xl sm:text-4xl font-bold text-ocean-900 leading-snug">
                    Lebih Banyak Waktu Berkualitas Bersama Orang Tersayang
                </h3>
                <p class="text-base sm:text-[17px] text-ink-muted leading-relaxed">
                    Tidak perlu lagi mengorbankan akhir pekan atau waktu bermain bersama buah hati demi membereskan rumah. Mitra ART MyBantu membantu meringankan rutinitas harian agar keluarga Anda bisa beristirahat lebih tenang.
                </p>
                <div class="pt-1 flex flex-wrap gap-3">
                    <span class="inline-flex items-center gap-2 text-sm font-medium text-ocean-900 bg-white border border-ocean-200 px-4 py-2 rounded-2xl">
                        <svg class="w-4 h-4 text-ocean-600" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Cocok untuk keluarga muda &amp; lansia
                    </span>
                    <span class="inline-flex items-center gap-2 text-sm font-medium text-ocean-900 bg-white border border-ocean-200 px-4 py-2 rounded-2xl">
                        <svg class="w-4 h-4 text-ocean-600" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Bisa pilih jadwal harian atau mingguan
                    </span>
                </div>
            </div>
        </div>

        <!-- STORY 2: TEKS DI KIRI (SLIDE DARI KIRI), FOTO DI KANAN (SLIDE DARI KANAN) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-14 items-center">
            <div class="lg:col-span-6 order-2 lg:order-1 space-y-5 reveal-left">
                <span class="inline-flex items-center gap-2 text-sm font-semibold text-ocean-700 bg-white border border-ocean-200 px-4 py-1.5 rounded-full shadow-2xs">
                    02 · Kebersihan Menyeluruh
                </span>
                <h3 class="font-display text-3xl sm:text-4xl font-bold text-ocean-900 leading-snug">
                    Pulang ke Rumah yang Bersih, Nyaman dan Tertata Rapi
                </h3>
                <p class="text-base sm:text-[17px] text-ink-muted leading-relaxed">
                    Dari merapikan ruang keluarga, menyapu dan mengepel lantai, hingga mencuci dan menyetrika—semua dikerjakan dengan teliti sehingga suasana hunian selalu terasa lapang dan menyegarkan.
                </p>
                <div class="pt-2">
                    <a href="{{ route('product') }}"
                       class="inline-flex items-center gap-2 bg-ocean-600 hover:bg-ocean-700 text-white font-semibold text-[15px] px-6 py-3 rounded-full shadow-soft transition-colors">
                        <span>Lihat Mitra di Jabodetabek</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6 order-1 lg:order-2 reveal-right">
                <div class="bg-white p-3 sm:p-4 rounded-[32px] border-2 border-ocean-200/80 shadow-card">
                    <div class="rounded-[24px] overflow-hidden aspect-[4/3]">
                        <img src="{{ asset('images/rumah-bersih.jpg') }}"
                             alt="Ruang keluarga bersih berkilau dengan sofa dan meja kayu rapi"
                             class="w-full h-full object-cover hover:scale-[1.03] transition-transform duration-500">
                    </div>
                </div>
            </div>
        </div>

        <!-- STORY 3: FOTO DI KIRI (SLIDE DARI KIRI), TEKS DI KANAN (SLIDE DARI KANAN) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-14 items-center">
            <div class="lg:col-span-6 reveal-left">
                <div class="bg-white p-3 sm:p-4 rounded-[32px] border-2 border-ocean-200/80 shadow-card">
                    <div class="rounded-[24px] overflow-hidden aspect-[4/3]">
                        <img src="{{ asset('images/mitra-art.jpg') }}"
                             alt="Mitra ART MyBantu tersenyum ramah siap membantu pekerjaan rumah tangga"
                             class="w-full h-full object-cover object-top hover:scale-[1.03] transition-transform duration-500">
                    </div>
                </div>
            </div>

            <div class="lg:col-span-6 space-y-5 reveal-right">
                <span class="inline-flex items-center gap-2 text-sm font-semibold text-sage-800 bg-sage-50 border border-sage-200 px-4 py-1.5 rounded-full">
                    03 · Aman &amp; Bergaransi
                </span>
                <h3 class="font-display text-3xl sm:text-4xl font-bold text-ocean-900 leading-snug">
                    Mitra ART Ramah, Terverifikasi, dan Terlindungi Rekber
                </h3>
                <p class="text-base sm:text-[17px] text-ink-muted leading-relaxed">
                    Keamanan rumah adalah prioritas utama. Setiap mitra melengkapi verifikasi identitas, memiliki ulasan nyata dari majikan sebelumnya, serta transaksi yang dijaga oleh sistem Rekening Bersama resmi MyBantu.
                </p>
                <div class="pt-2 flex flex-wrap gap-3">
                    <a href="{{ route('about') }}"
                       class="inline-flex items-center gap-2 bg-white hover:bg-ocean-50 text-ocean-800 font-semibold text-[15px] px-6 py-3 rounded-full border-2 border-ocean-200 transition-colors">
                        <span>Pelajari Sistem Rekber</span>
                    </a>
                    <a href="{{ route('register.seller') }}"
                       class="inline-flex items-center gap-2 text-ocean-700 hover:text-ocean-900 font-semibold text-[15px] px-4 py-3 transition-colors">
                        <span>Gabung Jadi Mitra ART &rarr;</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- REKOMENDASI MITRA ART PILIHAN -->
    <section class="bg-white border-y-2 border-ocean-100 py-16 sm:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
                <div class="space-y-2">
                    <span class="inline-block text-sm font-semibold text-ocean-700 bg-ocean-100 px-3.5 py-1 rounded-full">
                        Siap Bertugas di Jabodetabek
                    </span>
                    <h2 class="font-display text-3xl sm:text-4xl font-bold text-ocean-900">
                        Mitra ART Pilihan untuk Keluarga Anda
                    </h2>
                    <p class="text-base text-ink-muted max-w-2xl">
                        Lihat profil, domisili, penilaian majikan, serta tarif harian dan mingguan secara terbuka.
                    </p>
                </div>

                <a href="{{ route('product') }}"
                   class="inline-flex items-center gap-2 text-[15px] font-semibold text-white bg-ocean-600 hover:bg-ocean-700 px-5 py-3 rounded-full shadow-soft transition-colors self-start sm:self-auto">
                    <span>Lihat Semua Mitra</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($workers ?? [] as $worker)
                    @include('partials.worker-card', ['worker' => $worker])
                @empty
                    <div class="col-span-full bg-ocean-50 rounded-3xl p-12 text-center border-2 border-ocean-200 space-y-4">
                        <div class="w-14 h-14 rounded-2xl bg-white text-ocean-600 border border-ocean-200 flex items-center justify-center mx-auto">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div class="max-w-md mx-auto space-y-1.5">
                            <h3 class="font-display text-xl font-bold text-ocean-900">Belum Ada Mitra Aktif</h3>
                            <p class="text-sm text-ink-muted">Saat ini belum ada mitra ART yang menayangkan jadwal. Anda dapat mendaftar sebagai mitra di wilayah Jabodetabek.</p>
                        </div>
                        <a href="{{ route('register.seller') }}"
                           class="inline-flex items-center justify-center bg-ocean-600 hover:bg-ocean-700 text-white font-semibold text-sm px-6 py-3 rounded-full transition-colors">
                            Daftar Sebagai Mitra ART
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- ALUR REKBER YANG MENENANGKAN -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
        <div class="bg-white rounded-[32px] p-8 sm:p-12 border-2 border-ocean-200/80 shadow-soft space-y-10">
            <div class="max-w-2xl space-y-2.5">
                <span class="inline-block text-sm font-semibold text-ocean-700 bg-ocean-100 px-3.5 py-1 rounded-full">
                    Alur Perlindungan Transaksi
                </span>
                <h2 class="font-display text-3xl sm:text-4xl font-bold text-ocean-900 leading-tight">
                    4 Langkah Mudah &amp; Aman Menggunakan MyBantu
                </h2>
                <p class="text-base text-ink-muted leading-relaxed">
                    Sistem Rekening Bersama melindungi kenyamanan majikan sekaligus menjamin kepastian upah bagi Mitra ART.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="bg-ocean-50/75 rounded-2xl p-6 border border-ocean-200/80 space-y-3">
                    <span class="inline-flex w-10 h-10 rounded-2xl bg-ocean-600 text-white font-display font-bold text-lg items-center justify-center">1</span>
                    <h3 class="font-display text-lg font-bold text-ocean-900">Pilih Mitra &amp; Jadwal</h3>
                    <p class="text-sm text-ink-muted leading-relaxed">Cari mitra terdekat di Jabodetabek, lalu tentukan paket harian atau mingguan.</p>
                </div>

                <div class="bg-ocean-50/75 rounded-2xl p-6 border border-ocean-200/80 space-y-3">
                    <span class="inline-flex w-10 h-10 rounded-2xl bg-ocean-600 text-white font-display font-bold text-lg items-center justify-center">2</span>
                    <h3 class="font-display text-lg font-bold text-ocean-900">Bayar via Rekber</h3>
                    <p class="text-sm text-ink-muted leading-relaxed">Dana tersimpan aman di rekening penampung MyBantu selama masa penugasan.</p>
                </div>

                <div class="bg-ocean-50/75 rounded-2xl p-6 border border-ocean-200/80 space-y-3">
                    <span class="inline-flex w-10 h-10 rounded-2xl bg-ocean-600 text-white font-display font-bold text-lg items-center justify-center">3</span>
                    <h3 class="font-display text-lg font-bold text-ocean-900">Mitra Bertugas</h3>
                    <p class="text-sm text-ink-muted leading-relaxed">Mitra ART hadir sesuai jadwal dan merawat kebersihan rumah keluarga Anda.</p>
                </div>

                <div class="bg-sage-50 rounded-2xl p-6 border border-sage-200 space-y-3">
                    <span class="inline-flex w-10 h-10 rounded-2xl bg-sage-600 text-white font-display font-bold text-lg items-center justify-center">4</span>
                    <h3 class="font-display text-lg font-bold text-ocean-900">Konfirmasi &amp; Cair</h3>
                    <p class="text-sm text-ink-muted leading-relaxed">Setelah Anda konfirmasi pekerjaan selesai, dana diteruskan ke saldo Mitra ART.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- DUA JALUR PERAN: MAJIKAN & MITRA ART -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

            <!-- Jalur Majikan -->
            <div class="bg-white rounded-[32px] p-8 sm:p-10 border-2 border-ocean-200/80 shadow-soft flex flex-col justify-between space-y-7 reveal-left">
                <div class="space-y-4">
                    <span class="inline-block text-sm font-semibold text-ocean-700 bg-ocean-100 px-3.5 py-1 rounded-full">
                        Untuk Keluarga &amp; Majikan
                    </span>
                    <h2 class="font-display text-2xl sm:text-3xl font-bold text-ocean-900 leading-snug">
                        Siap merasakan rumah yang bersih tanpa ribet?
                    </h2>
                    <p class="text-base text-ink-muted leading-relaxed">
                        Daftar akun majikan dalam beberapa menit untuk memilih Mitra ART terdekat di Jabodetabek dengan perlindungan Rekening Bersama.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-4 border-t border-ocean-100">
                    <a href="{{ route('register') }}"
                       class="inline-flex items-center justify-center bg-ocean-600 hover:bg-ocean-700 text-white text-[15px] font-semibold px-6 py-3 rounded-full shadow-soft transition-colors">
                        Daftar Akun Majikan
                    </a>
                    <a href="{{ route('login', ['role' => 'user']) }}"
                       class="inline-flex items-center justify-center text-[15px] font-semibold text-ocean-700 hover:text-ocean-900 px-4 py-3 transition-colors">
                        Sudah punya akun? Masuk
                    </a>
                </div>
            </div>

            <!-- Jalur Mitra ART -->
            <div class="ocean-banner rounded-[32px] p-8 sm:p-10 text-white shadow-card flex flex-col justify-between space-y-7 reveal-right">
                <div class="space-y-4">
                    <span class="inline-block text-sm font-semibold text-white bg-white/20 border border-white/25 px-3.5 py-1 rounded-full">
                        Untuk Mitra Asisten Rumah Tangga
                    </span>
                    <h2 class="font-display text-2xl sm:text-3xl font-bold text-white leading-snug">
                        Cari kerja aman dengan upah bersih 85% pasti cair.
                    </h2>
                    <p class="text-base text-ocean-100 leading-relaxed">
                        Atur jadwal kerja harian atau mingguan secara mandiri, tentukan tarif Anda sendiri, dan terima pencairan upah langsung ke rekening bank atau e-wallet.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-4 border-t border-white/20">
                    <a href="{{ route('register.seller') }}"
                       class="inline-flex items-center justify-center bg-white hover:bg-ocean-50 text-ocean-800 text-[15px] font-semibold px-6 py-3 rounded-full shadow-soft transition-colors">
                        Gabung Jadi Mitra ART
                    </a>
                    <a href="{{ route('login', ['role' => 'worker']) }}"
                       class="inline-flex items-center justify-center text-[15px] font-semibold text-white/95 hover:text-white px-4 py-3 transition-colors">
                        Masuk Panel Mitra
                    </a>
                </div>
            </div>

        </div>
    </section>

</div>

<!-- Script Auto-Slide Horizontal Carousel Hero -->
<script>
    let heroCurrentIndex = 0;
    const heroTotalSlides = {{ count($heroSlides) }};
    let heroSliderTimer = null;

    function updateHeroSlider() {
        const track = document.getElementById('heroSlideTrack');
        if (!track) return;
        track.style.transform = `translateX(-${heroCurrentIndex * 100}%)`;

        document.querySelectorAll('[data-hero-dot]').forEach(function (dot) {
            const idx = parseInt(dot.getAttribute('data-hero-dot'), 10);
            if (idx === heroCurrentIndex) {
                dot.className = 'h-2.5 w-7 rounded-full bg-white transition-all duration-300';
            } else {
                dot.className = 'h-2.5 w-2.5 rounded-full bg-white/50 hover:bg-white/80 transition-all duration-300';
            }
        });
    }

    function stepHeroSlide(delta) {
        heroCurrentIndex = (heroCurrentIndex + delta + heroTotalSlides) % heroTotalSlides;
        updateHeroSlider();
    }

    function goToHeroSlide(index) {
        heroCurrentIndex = index;
        updateHeroSlider();
    }

    function startHeroSlider() {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        stopHeroSlider();
        heroSliderTimer = setInterval(function () {
            stepHeroSlide(1);
        }, 4500);
    }

    function stopHeroSlider() {
        if (heroSliderTimer) {
            clearInterval(heroSliderTimer);
            heroSliderTimer = null;
        }
    }

    function pauseHeroSlider() {
        stopHeroSlider();
    }

    function resumeHeroSlider() {
        startHeroSlider();
    }

    document.addEventListener('DOMContentLoaded', function () {
        updateHeroSlider();
        startHeroSlider();
    });
</script>
@endsection
