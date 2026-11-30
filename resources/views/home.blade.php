@extends('layouts.app')

@section('content')
<div class="pb-16">

    <!-- 1. HERO SECTION: Trust-First & Direct Search -->
    <section class="bg-stone-50/80 border-b border-slate-200/80 pt-10 pb-14 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">

                <!-- Hero Left: Clear Value Proposition -->
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-flex items-center space-x-2 text-xs font-semibold text-emerald-800 bg-emerald-50 border border-emerald-200/80 px-3 py-1 rounded-md">
                        <svg class="w-3.5 h-3.5 text-emerald-700 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                        <span>Dilindungi Sistem Rekening Bersama (Rekber)</span>
                    </div>

                    <h1 class="text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-tight leading-[1.12]">
                        Asisten Rumah Tangga Terpercaya untuk <span class="text-blue-700">Kenyamanan Keluarga</span>
                    </h1>

                    <p class="text-slate-600 text-base sm:text-lg leading-relaxed max-w-2xl">
                        Pesan Mitra ART harian maupun mingguan dengan tarif transparan. Dana ditahan aman di Rekber MyBantu dan baru diteruskan setelah pekerjaan selesai sesuai kesepakatan.
                    </p>

                    <!-- Concise 3-Point Trust List -->
                    <ul class="flex flex-wrap gap-x-6 gap-y-2.5 text-sm font-medium text-slate-700 pt-1">
                        <li class="inline-flex items-center space-x-2">
                            <svg class="w-4 h-4 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>Pemeriksaan KTP &amp; SKCK</span>
                        </li>
                        <li class="inline-flex items-center space-x-2">
                            <svg class="w-4 h-4 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>Gaji Cair Pasca Selesai</span>
                        </li>
                        <li class="inline-flex items-center space-x-2">
                            <svg class="w-4 h-4 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>Tarif Jelas Tanpa Biaya Tersembunyi</span>
                        </li>
                    </ul>

                    <!-- Real Verifiable Metrics Strip (From Database) -->
                    <div class="pt-5 border-t border-slate-200/80 grid grid-cols-3 gap-6 max-w-lg">
                        <div>
                            <p class="text-2xl font-extrabold text-slate-900 tabular-nums">{{ $stats['active_workers'] ?? ($workers->count() ?? 0) }}</p>
                            <p class="text-xs text-slate-500 font-medium mt-0.5">Mitra ART Aktif</p>
                        </div>
                        <div>
                            <p class="text-2xl font-extrabold text-slate-900 tabular-nums">{{ $stats['provinces_count'] ?? ($provinsis->count() ?? 0) }}</p>
                            <p class="text-xs text-slate-500 font-medium mt-0.5">Provinsi Tersedia</p>
                        </div>
                        <div>
                            @if(($stats['review_count'] ?? 0) > 0 && !empty($stats['avg_rating']))
                                <p class="text-2xl font-extrabold text-slate-900 tabular-nums">{{ number_format($stats['avg_rating'], 1) }}<span class="text-sm font-semibold text-slate-400">/5</span></p>
                                <p class="text-xs text-slate-500 font-medium mt-0.5">Dari {{ $stats['review_count'] }} ulasan</p>
                            @else
                                <p class="text-2xl font-extrabold text-slate-900 tabular-nums">{{ $stats['verified_workers'] ?? 0 }}</p>
                                <p class="text-xs text-slate-500 font-medium mt-0.5">Mitra Terverifikasi</p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Hero Right: Focused Province Search Card -->
                <div class="lg:col-span-5">
                    <div class="bg-white rounded-2xl p-6 sm:p-7 shadow-sm border border-slate-200/90">
                        <div class="flex items-start justify-between gap-3 pb-4 mb-5 border-b border-slate-100">
                            <div>
                                <h2 class="text-lg font-bold text-slate-900">Cari Mitra ART di Daerah Anda</h2>
                                <p class="text-xs text-slate-500 mt-1">Pilih provinsi domisili untuk melihat daftar pekerja yang siap bertugas.</p>
                            </div>
                            <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                        </div>

                        <form id="formProvinsi" onsubmit="handleProvinsiSearch(event)" class="space-y-4">
                            <div>
                                <label for="selectProvinsi" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                    Provinsi Domisili
                                </label>
                                <div class="relative">
                                    <select id="selectProvinsi" class="w-full appearance-none bg-slate-50 border border-slate-300 hover:border-slate-400 focus:border-blue-600 focus:bg-white rounded-xl px-4 py-3 text-sm text-slate-800 font-medium focus:outline-none focus:ring-2 focus:ring-blue-600/20 transition">
                                        <option value="">Tampilkan Semua Provinsi</option>
                                        @if(isset($provinsis) && $provinsis->count() > 0)
                                            @foreach($provinsis as $prov)
                                                <option value="{{ Str::slug($prov) }}">{{ $prov }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3.5 text-slate-500">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 active:bg-blue-900 text-white font-bold py-3.5 px-4 rounded-xl text-sm transition-colors duration-150 shadow-xs flex items-center justify-center space-x-2 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                                <span>Cari Mitra ART</span>
                            </button>
                        </form>

                        <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                            <span class="text-slate-500">Ingin mendaftar sebagai Mitra ART?</span>
                            <a href="{{ route('register.seller') }}" class="font-semibold text-emerald-700 hover:text-emerald-800 inline-flex items-center space-x-1 transition-colors">
                                <span>Daftar Mitra</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 2. KATALOG MITRA ART (Product-First: Directly After Hero) -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 pb-16">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-blue-700">Katalog Mitra Aktif</p>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1 tracking-tight">Rekomendasi Mitra ART</h2>
                <p class="text-sm text-slate-500 mt-1">Mitra aktif yang siap dipesan harian maupun mingguan. Periksa lencana verifikasi pada setiap profil.</p>
            </div>
            <a href="{{ route('product') }}" class="inline-flex items-center text-sm font-semibold text-blue-700 hover:text-blue-800 group transition-colors">
                <span>Lihat Seluruh Mitra</span>
                <svg class="w-4 h-4 ml-1.5 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($workers ?? [] as $worker)
                @php
                    $activePrices = $worker->prices->filter(fn($p) => $p->harga > 0);
                    $minPrice = $activePrices->min('harga') ?? 0;
                    $minPriceRow = $activePrices->firstWhere('harga', $minPrice);
                    $priceTypes = $activePrices->pluck('tipe_pekerjaan')->map(fn($t) => trim($t))->unique()->values();
                    $avgRating = $worker->ratings && $worker->ratings->count() > 0 ? round($worker->ratings->avg('rating'), 1) : null;
                    $reviewCount = $worker->ratings ? $worker->ratings->count() : 0;
                    $isVerified = ($worker->status_data ?? '') === 'sudah terverifikasi';
                @endphp
                <article class="bg-white rounded-2xl overflow-hidden border border-slate-200/90 hover:border-slate-300 shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all duration-150 flex flex-col justify-between group">
                    <div>
                        <!-- Foto Worker -->
                        <div class="h-52 bg-slate-100 relative overflow-hidden">
                            @if(!empty($worker->foto_path))
                                <img src="{{ asset('storage/' . $worker->foto_path) }}"
                                     alt="Foto profil {{ $worker->fullname }}"
                                     class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-300">
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center bg-slate-100/90 px-4">
                                    <div class="w-20 h-20 rounded-full bg-slate-200/90 border-2 border-white shadow-xs flex items-end justify-center overflow-hidden">
                                        <svg class="w-16 h-16 text-slate-400 translate-y-1.5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M12 12a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9Zm0 2.25c-4.418 0-8 2.462-8 5.5V21h16v-1.25c0-3.038-3.582-5.5-8-5.5Z"/>
                                        </svg>
                                    </div>
                                    <span class="text-[11px] font-medium text-slate-400 mt-2.5">Belum ada foto profil</span>
                                </div>
                            @endif

                            <!-- Single Clean Verification Badge -->
                            <div class="absolute top-3 left-3">
                                @if($isVerified)
                                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold bg-emerald-700 text-white px-2.5 py-1 rounded-md shadow-xs">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        Terverifikasi
                                    </span>
                                @else
                                    <span class="inline-flex items-center text-[11px] font-semibold bg-amber-100 text-amber-900 border border-amber-200 px-2.5 py-1 rounded-md shadow-xs">
                                        Proses Verifikasi
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Info Worker -->
                        <div class="p-5 space-y-3">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <h3 class="font-bold text-slate-900 text-base leading-snug group-hover:text-blue-700 transition-colors truncate">
                                        {{ $worker->fullname }}
                                    </h3>
                                    <p class="flex items-center text-xs text-slate-500 mt-1 truncate">
                                        <svg class="w-3.5 h-3.5 mr-1 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        </svg>
                                        <span class="truncate">{{ $worker->kabupaten }}, {{ $worker->provinsi }}</span>
                                    </p>
                                </div>

                                @if($reviewCount > 0 && $avgRating !== null)
                                    <div class="inline-flex items-center gap-1 text-xs font-semibold text-slate-800 bg-amber-50 border border-amber-200/80 px-2 py-0.5 rounded-md flex-shrink-0">
                                        <svg class="w-3.5 h-3.5 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                        </svg>
                                        <span>{{ number_format($avgRating, 1) }}</span>
                                        <span class="text-slate-400 font-normal">({{ $reviewCount }})</span>
                                    </div>
                                @else
                                    <span class="text-[11px] font-medium text-slate-500 bg-slate-100 px-2 py-0.5 rounded-md flex-shrink-0">
                                        Mitra Baru
                                    </span>
                                @endif
                            </div>

                            <!-- Single Clean Price Block (No Duplication) -->
                            <div class="pt-3 border-t border-slate-100 flex items-baseline justify-between gap-2">
                                <div>
                                    <p class="text-[11px] text-slate-400 font-medium">
                                        {{ $priceTypes->isNotEmpty() ? $priceTypes->implode(' & ') : 'Layanan ART' }}
                                    </p>
                                    @if($minPrice > 0)
                                        <p class="text-base font-extrabold text-slate-900 mt-0.5 tabular-nums">
                                            Rp {{ number_format($minPrice, 0, ',', '.') }}
                                            <span class="text-xs font-normal text-slate-500">/{{ $minPriceRow && stripos($minPriceRow->tipe_pekerjaan, 'mingguan') !== false ? 'minggu' : 'hari' }}</span>
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="px-5 pb-5">
                        <a href="{{ route('product.detail', $worker->id) }}"
                           class="block w-full text-center bg-slate-900 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-xl text-xs transition-colors duration-150">
                            Lihat Profil &amp; Pesan
                        </a>
                    </div>
                </article>
            @empty
                <div class="col-span-full bg-white rounded-2xl p-12 text-center border border-slate-200/80 space-y-4">
                    <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-500 flex items-center justify-center mx-auto">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <div class="max-w-md mx-auto">
                        <h3 class="text-base font-bold text-slate-900">Belum Ada Mitra ART Aktif</h3>
                        <p class="text-sm text-slate-500 mt-1">Saat ini belum ada data mitra asisten rumah tangga yang tersedia. Daftarkan diri Anda sebagai mitra sekarang.</p>
                    </div>
                    <a href="{{ route('register.seller') }}" class="inline-block bg-slate-900 hover:bg-blue-700 text-white font-semibold text-xs px-5 py-2.5 rounded-xl transition-colors">
                        Daftar Sebagai Mitra ART
                    </a>
                </div>
            @endforelse
        </div>
    </section>

    <!-- 3. CARA KERJA REKBER: Light Editorial Section (No Dark-on-Dark Stack) -->
    <section class="bg-stone-50 border-y border-slate-200/80 py-16 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="max-w-2xl mb-10 space-y-2">
                <p class="text-xs font-bold uppercase tracking-wider text-emerald-700">Perlindungan Transaksi</p>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Bagaimana Sistem Rekber Melindungi Anda</h2>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Dana majikan disimpan aman di rekening bersama hingga pekerjaan selesai, sehingga kedua belah pihak terlindungi secara adil.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="bg-white p-6 rounded-2xl border border-slate-200/90 space-y-3">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-slate-900 text-white font-bold text-xs tabular-nums">01</span>
                    <h3 class="font-bold text-sm text-slate-900">Pilih &amp; Buat Pesanan</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">Pilih mitra sesuai domisili, lalu tentukan tanggal mulai dan durasi kerja harian atau mingguan.</p>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-slate-200/90 space-y-3">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-slate-900 text-white font-bold text-xs tabular-nums">02</span>
                    <h3 class="font-bold text-sm text-slate-900">Bayar ke Rekber</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">Selesaikan pembayaran melalui Midtrans (VA Bank, QRIS, atau gerai retail). Dana ditahan di sistem penampung.</p>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-slate-200/90 space-y-3">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-slate-900 text-white font-bold text-xs tabular-nums">03</span>
                    <h3 class="font-bold text-sm text-slate-900">Mitra Bertugas</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">Setelah pesanan dikonfirmasi, Mitra ART datang sesuai jadwal dan menyelesaikan pekerjaan rumah tangga.</p>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-emerald-200 space-y-3">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-emerald-700 text-white font-bold text-xs tabular-nums">04</span>
                    <h3 class="font-bold text-sm text-slate-900">Konfirmasi &amp; Dana Cair</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">Majikan mengonfirmasi pekerjaan selesai di aplikasi, kemudian upah diteruskan ke rekening Mitra ART.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. PILIH PERAN ANDA: Compact, Honest 2-Column Split -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16">
        <div class="max-w-2xl mb-10 space-y-2">
            <p class="text-xs font-bold uppercase tracking-wider text-blue-700">Mulai Bersama MyBantu</p>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Pilih Peran Anda di Platform</h2>
            <p class="text-sm text-slate-600">Daftar sesuai kebutuhan Anda — baik mencari bantuan rumah tangga maupun menawarkan jasa sebagai Mitra ART.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch">

            <!-- Card 1: Majikan -->
            <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/90 flex flex-col justify-between space-y-6">
                <div class="space-y-5">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center space-x-3">
                            <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-700 border border-blue-100 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-slate-900">Untuk Majikan &amp; Keluarga</h3>
                                <p class="text-xs text-slate-500">Rekrut ART harian atau mingguan secara aman</p>
                            </div>
                        </div>
                    </div>

                    <ul class="space-y-2.5 text-sm text-slate-700">
                        <li class="flex items-start space-x-2.5">
                            <svg class="w-4 h-4 text-blue-700 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>Pilih langsung mitra berdasarkan kabupaten dan provinsi domisili Anda.</span>
                        </li>
                        <li class="flex items-start space-x-2.5">
                            <svg class="w-4 h-4 text-blue-700 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>Pembayaran melalui Rekening Bersama: dana hanya cair setelah pekerjaan dikonfirmasi selesai.</span>
                        </li>
                        <li class="flex items-start space-x-2.5">
                            <svg class="w-4 h-4 text-blue-700 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>Pantau status pesanan, riwayat pembayaran, dan ulasan dalam satu dashboard.</span>
                        </li>
                    </ul>
                </div>

                <div class="pt-5 border-t border-slate-100 flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('register') }}"
                       class="flex-1 text-center bg-blue-700 hover:bg-blue-800 text-white font-semibold py-3 px-4 rounded-xl text-sm transition-colors duration-150">
                        Daftar Akun Majikan
                    </a>
                    <a href="{{ route('login', ['role' => 'user']) }}"
                       class="flex-1 text-center bg-white hover:bg-slate-50 text-slate-700 font-semibold py-3 px-4 rounded-xl text-sm border border-slate-200 transition-colors duration-150">
                        Masuk Majikan
                    </a>
                </div>
            </div>

            <!-- Card 2: Mitra ART -->
            <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/90 flex flex-col justify-between space-y-6">
                <div class="space-y-5">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center space-x-3">
                            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-100 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-slate-900">Untuk Mitra ART &amp; Pekerja</h3>
                                <p class="text-xs text-slate-500">Jadwal fleksibel dengan jaminan pembayaran pasti</p>
                            </div>
                        </div>
                    </div>

                    <ul class="space-y-2.5 text-sm text-slate-700">
                        <li class="flex items-start space-x-2.5">
                            <svg class="w-4 h-4 text-emerald-700 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>Atur tarif harian dan mingguan Anda sendiri melalui panel profil mitra.</span>
                        </li>
                        <li class="flex items-start space-x-2.5">
                            <svg class="w-4 h-4 text-emerald-700 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>Upah bersih 85% diterima langsung ke rekening bank atau e-wallet setelah tugas tuntas (biaya layanan platform 15%).</span>
                        </li>
                        <li class="flex items-start space-x-2.5">
                            <svg class="w-4 h-4 text-emerald-700 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>Pendaftaran gratis tanpa biaya di muka dan terlindungi dari risiko upah tidak dibayar.</span>
                        </li>
                    </ul>
                </div>

                <div class="pt-5 border-t border-slate-100 flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('register.seller') }}"
                       class="flex-1 text-center bg-emerald-700 hover:bg-emerald-800 text-white font-semibold py-3 px-4 rounded-xl text-sm transition-colors duration-150">
                        Gabung Mitra ART
                    </a>
                    <a href="{{ route('login', ['role' => 'worker']) }}"
                       class="flex-1 text-center bg-white hover:bg-slate-50 text-slate-700 font-semibold py-3 px-4 rounded-xl text-sm border border-slate-200 transition-colors duration-150">
                        Masuk Panel Mitra
                    </a>
                </div>
            </div>

        </div>
    </section>

</div>

<!-- JAVASCRIPT REDIRECT SEARCH KE FORMAT SLUG URL -->
<script>
    function handleProvinsiSearch(event) {
        event.preventDefault();

        const selectElement = document.getElementById('selectProvinsi');
        const selectedValue = selectElement.value;

        if (selectedValue) {
            window.location.href = "{{ url('/product/provinsi') }}/" + selectedValue;
        } else {
            window.location.href = "{{ route('product') }}";
        }
    }
</script>
@endsection
