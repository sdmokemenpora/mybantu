@extends('layouts.app')

@section('title', 'Cari Mitra ART Tersedia & Terdekat — MyBantu')

@section('content')
@php
    $areas = $jabodetabekAreas ?? \App\Http\Controllers\WorkerController::jabodetabekAreas();
    $activeArea = $selectedArea ?? '';
    $activeSub = $selectedSubregion ?? '';
    $activeKec = $selectedKecamatan ?? '';
    $counts = $areaCounts ?? [];
    $subCounts = $subregionCounts ?? [];
    $kecCounts = $kecamatanCounts ?? [];

    $booking = $bookingSearch ?? [
        'is_date_selected' => false,
        'tanggal_mulai' => null,
        'tanggal_selesai' => null,
        'tipe_pekerjaan' => 'Harian',
        'jumlah_qty' => 1,
        'total_hari' => 1,
        'range_label' => null,
    ];
    $ready = $isReadyToShowWorkers ?? false;
    $hiddenCount = $hiddenUnavailableCount ?? 0;
    $loc = $requesterLocation ?? null;
    $originOptions = $selectableLocations ?? [];
    $activeSort = $sort ?? 'nearest';

    $activeAreaConfig = ($activeArea !== '' && isset($areas[$activeArea])) ? $areas[$activeArea] : null;
    $isDirectArea = $activeAreaConfig && !empty($activeAreaConfig['direct_kecamatan']);
    $activeSubConfig = ($activeAreaConfig && $activeSub !== '' && isset($activeAreaConfig['subregions'][$activeSub]))
        ? $activeAreaConfig['subregions'][$activeSub]
        : null;

    $bookingQueryParams = $booking['is_date_selected'] ? [
        'tanggal_mulai' => $booking['tanggal_mulai'],
        'tipe_pekerjaan' => $booking['tipe_pekerjaan'],
        'jumlah_qty' => $booking['jumlah_qty'],
    ] : [];

    $baseFilterParams = array_filter(array_merge($bookingQueryParams, [
        'q' => request('q'),
        'sort' => $activeSort,
    ]), fn ($v) => $v !== null && $v !== '');
@endphp

<div>

    <!-- RICH OCEAN-BLUE PAGE BANNER -->
    <section class="ocean-banner text-white py-12 sm:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div class="space-y-3 max-w-2xl">
                    <span class="inline-flex items-center gap-2 text-sm font-medium bg-white/15 border border-white/25 px-4 py-1.5 rounded-full">
                        <svg class="w-4 h-4 text-ocean-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span>Cek Ketersediaan Jadwal Real-Time</span>
                    </span>
                    <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-white leading-tight">
                        Cari Asisten Rumah Tangga Tersedia
                    </h1>
                    <p class="text-base text-ocean-100 leading-relaxed">
                        Pilih tanggal kerja dan lokasi Anda terlebih dahulu. Kami hanya menampilkan Mitra ART yang benar-benar tersedia pada tanggal tersebut, diurutkan dari jarak terdekat.
                    </p>
                </div>

                <div class="flex-shrink-0">
                    <a href="{{ route('register.seller') }}"
                       class="inline-flex items-center gap-2 text-[15px] font-semibold text-ocean-800 bg-white hover:bg-ocean-50 px-5 py-3 rounded-full shadow-soft transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Gabung Mitra ART</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-7 space-y-8 relative z-10">

        <!-- PANEL PENCARIAN 2 LANGKAH: 1. TANGGAL KERJA -> 2. LOKASI PENUGASAN -->
        <div class="bg-white rounded-3xl p-6 sm:p-7 border-2 border-ocean-200/80 shadow-card space-y-6">

            <form id="bookingSearchForm" action="{{ route('product') }}" method="GET" class="space-y-6">
                <input type="hidden" name="sort" value="{{ $activeSort }}">
                @if(request()->filled('lat') && request()->filled('lng'))
                    <input type="hidden" name="lat" id="inputSearchLat" value="{{ request('lat') }}">
                    <input type="hidden" name="lng" id="inputSearchLng" value="{{ request('lng') }}">
                    <input type="hidden" name="loc_label" id="inputSearchLocLabel" value="{{ request('loc_label', 'Lokasi GPS Anda') }}">
                @else
                    <input type="hidden" name="lat" id="inputSearchLat" value="">
                    <input type="hidden" name="lng" id="inputSearchLng" value="">
                    <input type="hidden" name="loc_label" id="inputSearchLocLabel" value="">
                @endif

                <!-- LANGKAH 1: PILIH TANGGAL & DURASI KERJA -->
                <div class="space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-full text-xs font-bold flex items-center justify-center {{ $booking['is_date_selected'] ? 'bg-sage-600 text-white' : 'bg-ocean-600 text-white' }}">
                                {{ $booking['is_date_selected'] ? '✓' : '1' }}
                            </span>
                            <span class="text-sm sm:text-base font-bold text-ocean-900">1. Pilih Tanggal &amp; Durasi Kerja</span>
                        </div>
                        <span id="liveDateRangeLabel" class="text-xs font-semibold text-ocean-700 bg-ocean-50 border border-ocean-200 px-3 py-1 rounded-full tabular-nums">
                            {{ $booking['range_label'] ?? 'Pilih tanggal mulai kerja terlebih dahulu' }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                        <div class="md:col-span-5">
                            <label for="inputTanggalMulai" class="block text-xs font-semibold text-ink-muted mb-1">Tanggal Mulai Kerja</label>
                            <input type="date"
                                   name="tanggal_mulai"
                                   id="inputTanggalMulai"
                                   min="{{ date('Y-m-d') }}"
                                   value="{{ $booking['tanggal_mulai'] ?? '' }}"
                                   onchange="updateLiveDateRange()"
                                   required
                                   class="w-full bg-ocean-50/60 border border-ocean-200 hover:border-ocean-400 focus:bg-white focus:border-ocean-600 rounded-2xl px-4 py-3 text-sm font-semibold text-ocean-900 focus:outline-none focus:ring-2 focus:ring-ocean-500/20 transition-colors">
                        </div>

                        <div class="md:col-span-4">
                            <label for="selectTipePekerjaan" class="block text-xs font-semibold text-ink-muted mb-1">Tipe Layanan</label>
                            <div class="relative">
                                <select name="tipe_pekerjaan"
                                        id="selectTipePekerjaan"
                                        onchange="updateLiveDateRange()"
                                        class="w-full appearance-none bg-ocean-50/60 border border-ocean-200 hover:border-ocean-400 focus:bg-white focus:border-ocean-600 rounded-2xl pl-4 pr-9 py-3 text-sm font-semibold text-ocean-900 focus:outline-none focus:ring-2 focus:ring-ocean-500/20 transition-colors">
                                    <option value="Harian" {{ ($booking['tipe_pekerjaan'] ?? 'Harian') === 'Harian' ? 'selected' : '' }}>Harian (per hari)</option>
                                    <option value="Mingguan" {{ ($booking['tipe_pekerjaan'] ?? '') === 'Mingguan' ? 'selected' : '' }}>Mingguan (7 hari / minggu)</option>
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-ocean-600">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                                </div>
                            </div>
                        </div>

                        <div class="md:col-span-3">
                            <label for="inputJumlahQty" class="block text-xs font-semibold text-ink-muted mb-1">Durasi</label>
                            <div class="relative">
                                <input type="number"
                                       name="jumlah_qty"
                                       id="inputJumlahQty"
                                       min="1"
                                       max="30"
                                       value="{{ $booking['jumlah_qty'] ?? 1 }}"
                                       oninput="updateLiveDateRange()"
                                       class="w-full bg-ocean-50/60 border border-ocean-200 focus:bg-white focus:border-ocean-600 rounded-2xl pl-4 pr-16 py-3 text-sm font-semibold text-ocean-900 tabular-nums focus:outline-none focus:ring-2 focus:ring-ocean-500/20">
                                <span id="searchQtyUnit" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5 text-xs font-semibold text-ocean-700">
                                    {{ ($booking['tipe_pekerjaan'] ?? 'Harian') === 'Mingguan' ? 'Minggu' : 'Hari' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- LANGKAH 2: PILIH LOKASI PENUGASAN (RATA KANAN SEJAJAR BORDER) -->
                <div class="bg-sage-50/70 border-2 border-sage-200/80 rounded-2xl p-4 sm:p-5 space-y-4">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <div class="flex items-start gap-3 flex-1 min-w-0">
                            <span class="w-9 h-9 rounded-2xl text-sm font-bold flex items-center justify-center flex-shrink-0 {{ $loc ? 'bg-sage-600 text-white' : 'bg-ocean-600 text-white' }}">
                                {{ $loc ? '✓' : '2' }}
                            </span>
                            <div class="min-w-0">
                                <span class="text-xs font-semibold uppercase tracking-wider text-sage-800 block">
                                    2. Lokasi Penugasan Anda
                                </span>
                                @if($loc)
                                    <p class="text-sm sm:text-[15px] font-semibold text-ocean-900 mt-0.5">
                                        Titik Anda: <span class="text-sage-800">{{ $loc['label'] }}</span>
                                        <span class="ml-1.5 text-[11px] font-semibold bg-white text-sage-800 border border-sage-200 px-2 py-0.5 rounded-full">
                                            {{ $loc['source'] === 'gps' ? 'GPS' : ($loc['source'] === 'profile' ? 'Profil' : 'Pilihan Anda') }}
                                        </span>
                                    </p>
                                @else
                                    <p class="text-sm text-ink-muted mt-0.5">
                                        Deteksi GPS atau pilih area rumah Anda agar ART yang tersedia langsung diurutkan dari jarak terdekat.
                                    </p>
                                @endif
                                <p id="stepGpsStatus" class="text-xs text-ink-muted mt-1 hidden" aria-live="polite"></p>
                            </div>
                        </div>

                        <!-- Kontrol GPS & Area Pemesan (Rata Kanan Penuh) -->
                        <div class="flex flex-col gap-2.5 flex-shrink-0 w-full lg:w-60 lg:ml-auto">
                            <button type="button"
                                    id="btnStepDetectGps"
                                    onclick="detectStepLocationGps()"
                                    class="w-full inline-flex items-center justify-center gap-2 bg-ocean-600 hover:bg-ocean-700 text-white text-xs sm:text-sm font-semibold px-4 py-2.5 rounded-xl shadow-xs transition-colors cursor-pointer">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4-1.79-4-4-4zm8.94 3A8.994 8.994 0 0013 3.06V1h-2v2.06A8.994 8.994 0 003.06 11H1v2h2.06A8.994 8.994 0 0011 20.94V23h2v-2.06A8.994 8.994 0 0020.94 13H23v-2h-2.06z" />
                                </svg>
                                <span id="btnStepDetectGpsText">{{ ($loc['source'] ?? '') === 'gps' ? 'Perbarui Lokasi GPS' : 'Deteksi Lokasi Saya' }}</span>
                            </button>

                            <div class="relative w-full">
                                <label for="selectStepOrigin" class="sr-only">Pilih area lokasi Anda</label>
                                <select name="origin"
                                        id="selectStepOrigin"
                                        onchange="onStepOriginSelected()"
                                        class="w-full appearance-none bg-white border border-sage-300 hover:border-ocean-500 focus:border-ocean-600 rounded-xl pl-3.5 pr-9 py-2.5 text-xs sm:text-sm font-medium text-ocean-900 focus:outline-none focus:ring-2 focus:ring-ocean-500/20 transition-colors">
                                    <option value="">Pilih Area Anda...</option>
                                    @foreach($originOptions as $optName)
                                        <option value="{{ $optName }}" {{ ($loc && strcasecmp($loc['label'], $optName) === 0) ? 'selected' : '' }}>
                                            {{ $optName }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2.5 text-ocean-600">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Submit Utama & Reset -->
                    <div class="pt-3 border-t border-sage-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-2 text-xs text-ink-muted">
                            @if($booking['is_date_selected'] || $loc)
                                <a href="{{ route('product', ['reset_search' => 1, 'reset_location' => 1]) }}"
                                   class="font-semibold text-ocean-700 hover:text-ocean-900 underline underline-offset-2">
                                    Reset pencarian
                                </a>
                            @else
                                <span>Mitra yang sudah memiliki jadwal di tanggal pilihan otomatis disembunyikan.</span>
                            @endif
                        </div>

                        <button type="submit"
                                class="w-full sm:w-auto lg:w-60 bg-sage-600 hover:bg-sage-700 text-white font-semibold py-3 px-6 rounded-xl text-sm shadow-soft transition-colors cursor-pointer">
                            Tampilkan ART Tersedia
                        </button>
                    </div>
                </div>
            </form>

            <!-- FILTER TAMBAHAN WILAYAH JABODETABEK (MUNCUL SAAT HASIL SUDAH AKTIF) -->
            @if($ready)
                <div class="pt-4 border-t border-ocean-100 space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="text-xs font-semibold uppercase tracking-wider text-ocean-800">Persempit Wilayah Domisili Mitra (Opsional)</span>
                        @if($activeArea !== '' || $activeSub !== '' || $activeKec !== '' || request()->filled('q'))
                            <a href="{{ route('product', $baseFilterParams) }}" class="text-xs font-semibold text-ocean-600 hover:text-ocean-800">
                                Tampilkan semua wilayah
                            </a>
                        @endif
                    </div>

                    <nav aria-label="Filter Wilayah Jabodetabek" class="flex items-center gap-2 overflow-x-auto pb-1">
                        <a href="{{ route('product', $baseFilterParams) }}"
                           class="px-3.5 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-colors flex-shrink-0 {{ $activeArea === '' ? 'bg-ocean-600 text-white' : 'bg-ocean-50 text-ocean-900 border border-ocean-200 hover:bg-ocean-100' }}">
                            Semua Wilayah
                        </a>
                        @foreach($areas as $areaKey => $area)
                            @php
                                $isAreaActive = strcasecmp($activeArea, $areaKey) === 0;
                                $areaCount = $counts[$areaKey] ?? null;
                            @endphp
                            <a href="{{ route('product', array_merge($baseFilterParams, ['area' => $areaKey])) }}"
                               class="px-3.5 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-colors flex-shrink-0 inline-flex items-center gap-1.5 {{ $isAreaActive ? 'bg-ocean-600 text-white' : 'bg-ocean-50 text-ocean-900 border border-ocean-200 hover:bg-ocean-100' }}">
                                <span>{{ $area['label'] }}</span>
                                @if($areaCount !== null)
                                    <span class="text-[11px] px-1.5 py-0.5 rounded-full tabular-nums {{ $isAreaActive ? 'bg-white/20 text-white' : 'bg-white text-ocean-700' }}">{{ $areaCount }}</span>
                                @endif
                            </a>
                        @endforeach
                    </nav>

                    @if($activeAreaConfig && !$isDirectArea)
                        <div class="flex flex-wrap items-center gap-2 pt-1">
                            @foreach($activeAreaConfig['subregions'] as $subKey => $sub)
                                @php $isSubActive = strcasecmp($activeSub, $subKey) === 0; @endphp
                                <a href="{{ route('product', array_merge($baseFilterParams, ['area' => $activeArea, 'wilayah' => $subKey])) }}"
                                   class="px-3 py-1.5 rounded-full text-xs font-semibold transition-colors {{ $isSubActive ? 'bg-ocean-700 text-white' : 'bg-ocean-50/70 text-ocean-900 border border-ocean-200 hover:border-ocean-400' }}">
                                    {{ $sub['label'] }}
                                </a>
                            @endforeach
                        </div>
                    @endif

                    @if($activeSubConfig)
                        <div class="flex flex-wrap items-center gap-1.5 pt-1">
                            @foreach($activeSubConfig['kecamatans'] as $kecName)
                                @php $isKecActive = strcasecmp($activeKec, $kecName) === 0; @endphp
                                <a href="{{ route('product', array_merge($baseFilterParams, ['area' => $activeArea, 'wilayah' => $activeSub, 'kecamatan' => $kecName])) }}"
                                   class="px-3 py-1 rounded-full text-xs font-medium transition-colors {{ $isKecActive ? 'bg-ocean-600 text-white font-semibold' : 'bg-white text-ocean-900 border border-ocean-200 hover:border-ocean-400' }}">
                                    {{ $kecName }}
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <!-- LANGKAH 3: HASIL MITRA ART YANG AVAILABLE & TERDEKAT -->
        <div class="space-y-6 pb-10">
            @if(!$ready)
                <div class="bg-white rounded-3xl p-10 sm:p-12 text-center border-2 border-ocean-100 shadow-soft space-y-5">
                    <div class="w-14 h-14 rounded-2xl bg-ocean-50 text-ocean-600 border border-ocean-200 flex items-center justify-center mx-auto">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div class="max-w-lg mx-auto space-y-2">
                        <h2 class="font-display text-2xl font-bold text-ocean-900">
                            Pilih Tanggal Kerja &amp; Lokasi Anda Terlebih Dahulu
                        </h2>
                        <p class="text-sm text-ink-muted leading-relaxed">
                            Isi <strong>Langkah 1 (Tanggal Kerja)</strong> dan <strong>Langkah 2 (Lokasi Anda)</strong> di atas agar kami menampilkan hanya Mitra ART yang benar-benar bebas jadwal pada tanggal tersebut dan diurutkan dari jarak terdekat.
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center justify-center gap-3 pt-1">
                        <button type="button"
                                onclick="quickFillTomorrowAndDetect()"
                                class="inline-flex items-center justify-center bg-ocean-600 hover:bg-ocean-700 text-white font-semibold text-sm px-6 py-3 rounded-full shadow-soft transition-colors cursor-pointer">
                            Isi Tanggal Besok &amp; Deteksi Lokasi
                        </button>
                    </div>
                </div>
            @else
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                    <div class="space-y-1">
                        <h2 class="font-display text-2xl font-bold text-ocean-900 tabular-nums">
                            {{ $workers->count() }} Mitra ART Tersedia
                            @if($booking['range_label'])
                                <span class="text-ocean-600">· {{ $booking['range_label'] }}</span>
                            @endif
                        </h2>
                        <p class="text-sm text-ink-muted">
                            @if($loc && $activeSort === 'nearest')
                                Diurutkan berdasarkan jarak terdekat dari <strong class="text-ocean-900">{{ $loc['label'] }}</strong>
                            @else
                                Menampilkan mitra yang siap bertugas pada jadwal pilihan Anda
                            @endif
                            @if($hiddenCount > 0)
                                · <span class="text-ink-subtle">{{ $hiddenCount }} mitra lain sedang bertugas pada tanggal ini</span>
                            @endif
                        </p>
                    </div>

                    <div class="flex items-center gap-2 text-xs sm:text-sm flex-shrink-0">
                        <span class="font-semibold text-ocean-900">Urutkan:</span>
                        <a href="{{ route('product', array_merge(request()->query(), ['sort' => 'nearest'])) }}"
                           class="px-4 py-1.5 rounded-full font-semibold transition-colors {{ $activeSort === 'nearest' ? 'bg-sage-600 text-white shadow-xs' : 'bg-white text-ocean-800 border border-ocean-200 hover:border-ocean-400' }}">
                            Terdekat
                        </a>
                        <a href="{{ route('product', array_merge(request()->query(), ['sort' => 'latest'])) }}"
                           class="px-4 py-1.5 rounded-full font-semibold transition-colors {{ $activeSort === 'latest' ? 'bg-ocean-700 text-white shadow-xs' : 'bg-white text-ocean-800 border border-ocean-200 hover:border-ocean-400' }}">
                            Terbaru
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @forelse($workers as $w)
                        @include('partials.worker-card', [
                            'worker' => $w,
                            'isClosest' => ($activeSort === 'nearest' && $loop->first && !empty($w->distance_info) && ($w->distance_info['distance_km'] ?? 999) <= 25),
                            'bookingQuery' => $bookingQueryParams,
                            'bookingRangeLabel' => $booking['range_label'],
                        ])
                    @empty
                        <div class="col-span-full bg-white rounded-3xl p-12 text-center border-2 border-ocean-100 shadow-soft space-y-4">
                            <h3 class="font-display text-xl font-bold text-ocean-900">Belum Ada Mitra Tersedia pada Tanggal Ini</h3>
                            <p class="text-sm text-ink-muted max-w-md mx-auto leading-relaxed">
                                Seluruh mitra pada filter pilihan Anda sedang bertugas di jadwal <strong>{{ $booking['range_label'] }}</strong> atau belum membuka paket <strong>{{ $booking['tipe_pekerjaan'] }}</strong>. Coba pilih tanggal lain atau perluas ke semua wilayah.
                            </p>
                            @if($activeArea !== '' || $activeSub !== '' || $activeKec !== '')
                                <a href="{{ route('product', $baseFilterParams) }}"
                                   class="inline-flex items-center justify-center bg-ocean-600 hover:bg-ocean-700 text-white font-semibold text-sm px-6 py-3 rounded-full transition-colors">
                                    Cari di Semua Wilayah
                                </a>
                            @endif
                        </div>
                    @endforelse
                </div>
            @endif
        </div>

    </div>

</div>

<script>
    function updateLiveDateRange() {
        const startVal = document.getElementById('inputTanggalMulai')?.value;
        const tipe = document.getElementById('selectTipePekerjaan')?.value || 'Harian';
        const qty = Math.max(1, parseInt(document.getElementById('inputJumlahQty')?.value || '1', 10));
        const isMingguan = tipe.toLowerCase().includes('mingguan');

        const unitEl = document.getElementById('searchQtyUnit');
        if (unitEl) unitEl.textContent = isMingguan ? 'Minggu' : 'Hari';

        const labelEl = document.getElementById('liveDateRangeLabel');
        if (!labelEl) return;

        if (!startVal) {
            labelEl.textContent = 'Pilih tanggal mulai kerja terlebih dahulu';
            return;
        }

        const totalDays = qty * (isMingguan ? 7 : 1);
        const start = new Date(startVal + 'T00:00:00');
        const end = new Date(start);
        end.setDate(start.getDate() + (totalDays - 1));

        const fmt = (d) => d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
        labelEl.textContent = totalDays === 1
            ? fmt(start)
            : `${fmt(start)} – ${fmt(end)} (${totalDays} Hari)`;
    }

    function onStepOriginSelected() {
        const latInput = document.getElementById('inputSearchLat');
        const lngInput = document.getElementById('inputSearchLng');
        if (latInput) latInput.value = '';
        if (lngInput) lngInput.value = '';
    }

    function detectStepLocationGps() {
        const statusEl = document.getElementById('stepGpsStatus');
        const btnText = document.getElementById('btnStepDetectGpsText');
        const dateInput = document.getElementById('inputTanggalMulai');

        if (dateInput && !dateInput.value) {
            const tomorrow = new Date();
            tomorrow.setDate(tomorrow.getDate() + 1);
            dateInput.value = tomorrow.toISOString().split('T')[0];
            updateLiveDateRange();
        }

        if (!navigator.geolocation) {
            if (statusEl) {
                statusEl.textContent = 'Browser tidak mendukung GPS. Silakan pilih area Anda di dropdown.';
                statusEl.className = 'text-xs font-medium text-amber-800 mt-1';
            }
            return;
        }

        if (btnText) btnText.textContent = 'Mendeteksi...';
        if (statusEl) {
            statusEl.textContent = 'Meminta izin lokasi perangkat Anda...';
            statusEl.className = 'text-xs font-medium text-ocean-700 mt-1';
        }

        navigator.geolocation.getCurrentPosition(
            function (pos) {
                document.getElementById('inputSearchLat').value = pos.coords.latitude.toFixed(6);
                document.getElementById('inputSearchLng').value = pos.coords.longitude.toFixed(6);
                document.getElementById('inputSearchLocLabel').value = 'Lokasi GPS Anda';
                const originSelect = document.getElementById('selectStepOrigin');
                if (originSelect) originSelect.value = '';
                document.getElementById('bookingSearchForm').submit();
            },
            function () {
                if (btnText) btnText.textContent = 'Deteksi Lokasi Saya';
                if (statusEl) {
                    statusEl.textContent = 'Izin GPS ditolak atau tidak tersedia. Pilih area Anda dari dropdown di samping.';
                    statusEl.className = 'text-xs font-medium text-amber-800 mt-1';
                }
            },
            { enableHighAccuracy: true, timeout: 10000, maximumAge: 60000 }
        );
    }

    function quickFillTomorrowAndDetect() {
        const tomorrow = new Date();
        tomorrow.setDate(tomorrow.getDate() + 1);
        const dateInput = document.getElementById('inputTanggalMulai');
        if (dateInput) {
            dateInput.value = tomorrow.toISOString().split('T')[0];
            updateLiveDateRange();
        }
        detectStepLocationGps();
    }

    document.addEventListener('DOMContentLoaded', updateLiveDateRange);
</script>
@endsection
