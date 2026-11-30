@extends('layouts.app')

@section('title', 'Cari Mitra ART Jabodetabek — MyBantu')

@section('content')
@php
    $areas = $jabodetabekAreas ?? \App\Http\Controllers\WorkerController::jabodetabekAreas();
    $activeArea = $selectedArea ?? '';
    $activeSub = $selectedSubregion ?? '';
    $activeKec = $selectedKecamatan ?? '';
    $counts = $areaCounts ?? [];
    $subCounts = $subregionCounts ?? [];
    $kecCounts = $kecamatanCounts ?? [];

    $activeAreaConfig = ($activeArea !== '' && isset($areas[$activeArea])) ? $areas[$activeArea] : null;
    $isDirectArea = $activeAreaConfig && !empty($activeAreaConfig['direct_kecamatan']);
    $activeSubConfig = ($activeAreaConfig && $activeSub !== '' && isset($activeAreaConfig['subregions'][$activeSub]))
        ? $activeAreaConfig['subregions'][$activeSub]
        : null;
@endphp

<div>

    <!-- RICH OCEAN-BLUE PAGE BANNER -->
    <section class="ocean-banner text-white py-12 sm:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div class="space-y-3 max-w-2xl">
                    <span class="inline-flex items-center gap-2 text-sm font-medium bg-white/15 border border-white/25 px-4 py-1.5 rounded-full">
                        <svg class="w-4 h-4 text-ocean-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>Katalog Mitra ART Wilayah Jabodetabek</span>
                    </span>
                    <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-white leading-tight">
                        Cari Asisten Rumah Tangga Terdekat
                    </h1>
                    <p class="text-base text-ocean-100 leading-relaxed">
                        Filter hingga tingkat kecamatan di wilayah Jakarta, Bogor, Depok, Tangerang, dan Bekasi.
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

        <!-- PANEL PENCARIAN & NAVIGASI WILAYAH JABODETABEK 3 TINGKAT -->
        <div class="bg-white rounded-3xl p-6 sm:p-7 border-2 border-ocean-200/80 shadow-card space-y-5">

            <!-- TINGKAT 1: NAVIGATION BAR 5 AREA UTAMA JABODETABEK -->
            <div class="space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-sm font-semibold text-ocean-900">1. Pilih Wilayah Jabodetabek</span>
                    @if($activeArea !== '' || $activeSub !== '' || $activeKec !== '' || request()->filled('q'))
                        <a href="{{ route('product') }}" class="text-xs font-semibold text-ocean-600 hover:text-ocean-800 transition-colors">
                            Reset semua filter
                        </a>
                    @endif
                </div>

                <nav aria-label="Navigasi Area Jabodetabek" class="flex items-center gap-2.5 overflow-x-auto pb-1">
                    <a href="{{ route('product', request()->filled('q') ? ['q' => request('q')] : []) }}"
                       class="px-4 py-2.5 rounded-2xl text-[15px] font-semibold transition-colors flex-shrink-0 {{ $activeArea === '' && !request()->filled('provinsi') ? 'bg-ocean-600 text-white shadow-soft' : 'bg-ocean-50 text-ocean-900 border border-ocean-200 hover:bg-ocean-100' }}">
                        Semua Jabodetabek
                    </a>

                    @foreach($areas as $areaKey => $area)
                        @php
                            $isAreaActive = strcasecmp($activeArea, $areaKey) === 0;
                            $areaCount = $counts[$areaKey] ?? null;
                        @endphp
                        <a href="{{ route('product', array_filter(['area' => $areaKey, 'q' => request('q')])) }}"
                           class="px-4 py-2.5 rounded-2xl text-[15px] font-semibold transition-colors flex-shrink-0 inline-flex items-center gap-2 {{ $isAreaActive ? 'bg-ocean-600 text-white shadow-soft' : 'bg-ocean-50 text-ocean-900 border border-ocean-200 hover:bg-ocean-100' }}">
                            <span>{{ $area['label'] }}</span>
                            @if($areaCount !== null)
                                <span class="text-xs px-2 py-0.5 rounded-full tabular-nums {{ $isAreaActive ? 'bg-white/20 text-white' : 'bg-white text-ocean-700' }}">
                                    {{ $areaCount }}
                                </span>
                            @endif
                        </a>
                    @endforeach
                </nav>
            </div>

            <!-- TINGKAT 2: KOTA / KABUPATEN (UNTUK JAKARTA, BOGOR, TANGERANG, BEKASI) -->
            @if($activeAreaConfig && !$isDirectArea)
                <div class="bg-ocean-50/90 border-2 border-ocean-200/80 rounded-2xl p-4 sm:p-5 space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-ocean-700">
                            <svg class="w-4 h-4 text-ocean-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                            <span>2. Pilih Kota / Kabupaten di {{ $activeAreaConfig['label'] }}</span>
                        </div>
                        @if($activeSub === '')
                            <span class="text-xs text-ink-subtle">Pilih salah satu untuk melihat daftar kecamatannya</span>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('product', array_filter(['area' => $activeArea, 'q' => request('q')])) }}"
                           class="px-4 py-2 rounded-full text-sm font-semibold transition-colors {{ $activeSub === '' ? 'bg-ocean-700 text-white shadow-xs' : 'bg-white text-ocean-800 border border-ocean-200 hover:border-ocean-400 hover:bg-ocean-100/50' }}">
                            Semua {{ $activeAreaConfig['label'] }}
                        </a>

                        @foreach($activeAreaConfig['subregions'] as $subKey => $sub)
                            @php
                                $isSubActive = strcasecmp($activeSub, $subKey) === 0;
                                $subCount = $subCounts[$activeArea][$subKey] ?? null;
                            @endphp
                            <a href="{{ route('product', array_filter(['area' => $activeArea, 'wilayah' => $subKey, 'q' => request('q')])) }}"
                               class="px-4 py-2 rounded-full text-sm font-medium transition-colors inline-flex items-center gap-1.5 {{ $isSubActive ? 'bg-ocean-700 text-white shadow-xs font-semibold' : 'bg-white text-ocean-900 border border-ocean-200 hover:border-ocean-400 hover:bg-ocean-100/50' }}">
                                <span>{{ $sub['label'] }}</span>
                                @if($subCount !== null)
                                    <span class="text-xs px-2 py-0.5 rounded-full tabular-nums {{ $isSubActive ? 'bg-white/20 text-white' : 'bg-ocean-50 text-ocean-700' }}">
                                        {{ $subCount }}
                                    </span>
                                @endif
                            </a>
                        @endforeach
                    </div>

                    <!-- TINGKAT 3: DAFTAR KECAMATAN (MUNCUL LANGSUNG DI DALAM PANEL SAAT KOTA/KABUPATEN DIPILIH) -->
                    @if($activeSubConfig)
                        <div class="pt-3.5 mt-1 border-t border-ocean-200/80 space-y-2.5">
                            <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-ocean-800">
                                <svg class="w-4 h-4 text-ocean-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span>3. Pilih Kecamatan di {{ $activeSubConfig['label'] }}</span>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                <a href="{{ route('product', array_filter(['area' => $activeArea, 'wilayah' => $activeSub, 'q' => request('q')])) }}"
                                   class="px-3.5 py-1.5 rounded-full text-sm font-semibold transition-colors {{ $activeKec === '' ? 'bg-ocean-600 text-white shadow-xs' : 'bg-white text-ocean-800 border border-ocean-200 hover:border-ocean-400' }}">
                                    Semua Kecamatan
                                </a>

                                @foreach($activeSubConfig['kecamatans'] as $kecName)
                                    @php
                                        $isKecActive = strcasecmp($activeKec, $kecName) === 0;
                                        $kCount = $kecCounts[$kecName] ?? null;
                                    @endphp
                                    <a href="{{ route('product', array_filter(['area' => $activeArea, 'wilayah' => $activeSub, 'kecamatan' => $kecName, 'q' => request('q')])) }}"
                                       class="px-3.5 py-1.5 rounded-full text-sm font-medium transition-colors inline-flex items-center gap-1.5 {{ $isKecActive ? 'bg-ocean-600 text-white shadow-xs font-semibold' : 'bg-white text-ocean-900 border border-ocean-200 hover:border-ocean-400 hover:bg-ocean-100/40' }}">
                                        <span>{{ $kecName }}</span>
                                        @if($kCount !== null && $kCount > 0)
                                            <span class="text-xs px-1.5 py-0.5 rounded-full tabular-nums {{ $isKecActive ? 'bg-white/20 text-white' : 'bg-ocean-100 text-ocean-800' }}">
                                                {{ $kCount }}
                                            </span>
                                        @endif
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

            @elseif($activeAreaConfig && $isDirectArea && $activeSubConfig)
                <!-- KHUSUS DEPOK: LANGSUNG TAMPILKAN 11 KECAMATAN KOTA DEPOK -->
                <div class="bg-ocean-50/90 border-2 border-ocean-200/80 rounded-2xl p-4 sm:p-5 space-y-3">
                    <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-ocean-800">
                        <svg class="w-4 h-4 text-ocean-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>2. Pilih Kecamatan di {{ $activeSubConfig['label'] }}</span>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('product', array_filter(['area' => $activeArea, 'wilayah' => $activeSub, 'q' => request('q')])) }}"
                           class="px-4 py-2 rounded-full text-sm font-semibold transition-colors {{ $activeKec === '' ? 'bg-ocean-700 text-white shadow-xs' : 'bg-white text-ocean-800 border border-ocean-200 hover:border-ocean-400' }}">
                            Semua {{ $activeSubConfig['label'] }}
                        </a>

                        @foreach($activeSubConfig['kecamatans'] as $kecName)
                            @php
                                $isKecActive = strcasecmp($activeKec, $kecName) === 0;
                                $kCount = $kecCounts[$kecName] ?? null;
                            @endphp
                            <a href="{{ route('product', array_filter(['area' => $activeArea, 'wilayah' => $activeSub, 'kecamatan' => $kecName, 'q' => request('q')])) }}"
                               class="px-3.5 py-1.5 rounded-full text-sm font-medium transition-colors inline-flex items-center gap-1.5 {{ $isKecActive ? 'bg-ocean-700 text-white shadow-xs font-semibold' : 'bg-white text-ocean-900 border border-ocean-200 hover:border-ocean-400 hover:bg-ocean-100/40' }}">
                                <span>{{ $kecName }}</span>
                                @if($kCount !== null && $kCount > 0)
                                    <span class="text-xs px-1.5 py-0.5 rounded-full tabular-nums {{ $isKecActive ? 'bg-white/20 text-white' : 'bg-ocean-100 text-ocean-800' }}">
                                        {{ $kCount }}
                                    </span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- FORM PENCARIAN NAMA + 3 DROPDOWN BERANTAI (AREA -> KOTA/KAB -> KECAMATAN) -->
            <form action="{{ route('product') }}" method="GET" class="pt-4 border-t border-ocean-100 grid grid-cols-1 md:grid-cols-12 gap-3">
                <!-- Input Keyword -->
                <div class="md:col-span-3 relative">
                    <label for="q" class="sr-only">Cari nama mitra</label>
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-ocean-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text"
                           name="q"
                           id="q"
                           value="{{ request('q') }}"
                           placeholder="Nama ART / jalan..."
                           class="w-full pl-10 pr-3.5 py-3 bg-ocean-50/60 border border-ocean-200 hover:border-ocean-400 focus:bg-white focus:border-ocean-600 rounded-2xl text-sm text-ocean-900 placeholder-ink-subtle focus:outline-none focus:ring-2 focus:ring-ocean-500/20 transition-colors">
                </div>

                <!-- Dropdown 1: Area Utama -->
                <div class="md:col-span-2 relative">
                    <label for="selectArea" class="sr-only">Area Jabodetabek</label>
                    <select name="area"
                            id="selectArea"
                            onchange="onAreaDropdownChange(this.value)"
                            class="w-full appearance-none pl-3.5 pr-9 py-3 bg-ocean-50/60 border border-ocean-200 hover:border-ocean-400 focus:bg-white focus:border-ocean-600 rounded-2xl text-sm font-medium text-ocean-900 focus:outline-none focus:ring-2 focus:ring-ocean-500/20 transition-colors">
                        <option value="">Semua Area</option>
                        @foreach($areas as $areaKey => $area)
                            <option value="{{ $areaKey }}" {{ strcasecmp($activeArea, $areaKey) === 0 ? 'selected' : '' }}>
                                {{ $area['label'] }}
                            </option>
                        @endforeach
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-ocean-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </div>
                </div>

                <!-- Dropdown 2: Kota / Kabupaten -->
                <div class="md:col-span-3 relative">
                    <label for="selectWilayah" class="sr-only">Kota atau Kabupaten</label>
                    <select name="wilayah"
                            id="selectWilayah"
                            onchange="onSubregionDropdownChange(document.getElementById('selectArea').value, this.value)"
                            class="w-full appearance-none pl-3.5 pr-9 py-3 bg-ocean-50/60 border border-ocean-200 hover:border-ocean-400 focus:bg-white focus:border-ocean-600 rounded-2xl text-sm font-medium text-ocean-900 focus:outline-none focus:ring-2 focus:ring-ocean-500/20 transition-colors">
                        <option value="">Semua Kota / Kab.</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-ocean-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </div>
                </div>

                <!-- Dropdown 3: Kecamatan -->
                <div class="md:col-span-2 relative">
                    <label for="selectKecamatan" class="sr-only">Kecamatan</label>
                    <select name="kecamatan"
                            id="selectKecamatan"
                            class="w-full appearance-none pl-3.5 pr-9 py-3 bg-ocean-50/60 border border-ocean-200 hover:border-ocean-400 focus:bg-white focus:border-ocean-600 rounded-2xl text-sm font-medium text-ocean-900 focus:outline-none focus:ring-2 focus:ring-ocean-500/20 transition-colors">
                        <option value="">Semua Kecamatan</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-ocean-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </div>
                </div>

                <!-- Tombol Submit -->
                <div class="md:col-span-2 flex items-center">
                    <button type="submit"
                            class="w-full bg-ocean-600 hover:bg-ocean-700 text-white font-semibold py-3 px-4 rounded-2xl text-sm shadow-soft transition-colors">
                        Cari ART
                    </button>
                </div>
            </form>
        </div>

        <!-- WORKER LISTING -->
        <div class="space-y-6 pb-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <h2 class="font-display text-2xl font-bold text-ocean-900 tabular-nums">
                    Menampilkan {{ $workers->count() }} Mitra ART
                    @if($activeKec !== '')
                        <span class="text-ocean-600">· Kec. {{ $activeKec }}, {{ $activeSub }}</span>
                    @elseif($activeSub !== '')
                        <span class="text-ocean-600">· {{ $activeSub }}</span>
                    @elseif($activeArea !== '')
                        <span class="text-ocean-600">· Wilayah {{ $activeArea }}</span>
                    @endif
                </h2>
                <p class="text-sm text-ink-muted">
                    Tarif resmi harian &amp; mingguan tanpa biaya tersembunyi
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($workers as $w)
                    @include('partials.worker-card', ['worker' => $w])
                @empty
                    <div class="col-span-full bg-white rounded-3xl p-12 text-center border-2 border-ocean-100 shadow-soft space-y-4">
                        <div class="w-14 h-14 rounded-2xl bg-ocean-50 text-ocean-600 border border-ocean-200 flex items-center justify-center mx-auto">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <div class="max-w-md mx-auto space-y-1.5">
                            <h3 class="font-display text-xl font-bold text-ocean-900">Belum Ada Mitra di Pilihan Ini</h3>
                            <p class="text-sm text-ink-muted leading-relaxed">
                                @if($activeKec !== '')
                                    Belum ditemukan mitra ART di Kecamatan {{ $activeKec }} ({{ $activeSub }}). Coba perluas ke semua kecamatan di {{ $activeSub }} atau wilayah Jabodetabek lainnya.
                                @elseif(request()->filled('q') || $activeArea !== '' || $activeSub !== '')
                                    Belum ditemukan mitra ART untuk wilayah {{ $activeSub ?: ($activeArea ?: 'pilihan Anda') }}. Coba pilih kota/kabupaten terdekat lainnya atau lihat seluruh Jabodetabek.
                                @else
                                    Belum ada mitra ART yang aktif dan mengatur tarif layanan saat ini.
                                @endif
                            </p>
                        </div>
                        <div class="pt-1 flex flex-wrap justify-center gap-3">
                            @if($activeKec !== '' && $activeSub !== '' && $activeArea !== '')
                                <a href="{{ route('product', ['area' => $activeArea, 'wilayah' => $activeSub]) }}"
                                   class="inline-flex items-center justify-center bg-ocean-50 hover:bg-ocean-100 text-ocean-900 border border-ocean-200 font-semibold text-sm px-5 py-3 rounded-full transition-colors">
                                    Lihat Semua di {{ $activeSub }}
                                </a>
                            @elseif($activeSub !== '' && $activeArea !== '')
                                <a href="{{ route('product', ['area' => $activeArea]) }}"
                                   class="inline-flex items-center justify-center bg-ocean-50 hover:bg-ocean-100 text-ocean-900 border border-ocean-200 font-semibold text-sm px-5 py-3 rounded-full transition-colors">
                                    Lihat Semua di {{ $activeArea }}
                                </a>
                            @endif
                            <a href="{{ route('product') }}"
                               class="inline-flex items-center justify-center bg-ocean-600 hover:bg-ocean-700 text-white font-semibold text-sm px-6 py-3 rounded-full transition-colors">
                                Tampilkan Semua Jabodetabek
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

    </div>

</div>

<script>
    const jabodetabekTree = @json(collect($areas)->map(fn($a) => [
        'direct' => $a['direct_kecamatan'] ?? null,
        'subregions' => collect($a['subregions'])->map(fn($s) => $s['kecamatans'])->all(),
    ])->all());

    function findAreaForSubregion(subName) {
        if (!subName) return '';
        for (const [areaName, cfg] of Object.entries(jabodetabekTree)) {
            if (Object.prototype.hasOwnProperty.call(cfg.subregions, subName)) {
                return areaName;
            }
        }
        return '';
    }

    function populateSubregions(areaValue, selectedSub = '') {
        const subSelect = document.getElementById('selectWilayah');
        if (!subSelect) return;
        subSelect.innerHTML = '';

        if (!areaValue || !jabodetabekTree[areaValue]) {
            const def = document.createElement('option');
            def.value = '';
            def.textContent = 'Semua Kota / Kab.';
            subSelect.appendChild(def);

            Object.entries(jabodetabekTree).forEach(function ([areaName, cfg]) {
                const group = document.createElement('optgroup');
                group.label = areaName;
                Object.keys(cfg.subregions).forEach(function (subName) {
                    const opt = document.createElement('option');
                    opt.value = subName;
                    opt.textContent = subName;
                    if (selectedSub && selectedSub.toLowerCase() === subName.toLowerCase()) opt.selected = true;
                    group.appendChild(opt);
                });
                subSelect.appendChild(group);
            });
            return;
        }

        const cfg = jabodetabekTree[areaValue];
        const subKeys = Object.keys(cfg.subregions);

        if (!cfg.direct) {
            const allOpt = document.createElement('option');
            allOpt.value = '';
            allOpt.textContent = 'Semua ' + areaValue;
            subSelect.appendChild(allOpt);
        }

        subKeys.forEach(function (subName) {
            const opt = document.createElement('option');
            opt.value = subName;
            opt.textContent = subName;
            if (selectedSub && selectedSub.toLowerCase() === subName.toLowerCase()) {
                opt.selected = true;
            } else if (cfg.direct && cfg.direct === subName && !selectedSub) {
                opt.selected = true;
            }
            subSelect.appendChild(opt);
        });
    }

    function populateKecamatans(areaValue, subValue, selectedKec = '') {
        const kecSelect = document.getElementById('selectKecamatan');
        if (!kecSelect) return;
        kecSelect.innerHTML = '';

        const resolvedArea = areaValue || findAreaForSubregion(subValue);
        const def = document.createElement('option');
        def.value = '';
        def.textContent = subValue ? ('Semua Kec. ' + subValue) : 'Semua Kecamatan';
        kecSelect.appendChild(def);

        if (resolvedArea && subValue && jabodetabekTree[resolvedArea] && jabodetabekTree[resolvedArea].subregions[subValue]) {
            jabodetabekTree[resolvedArea].subregions[subValue].forEach(function (kecName) {
                const opt = document.createElement('option');
                opt.value = kecName;
                opt.textContent = kecName;
                if (selectedKec && selectedKec.toLowerCase() === kecName.toLowerCase()) opt.selected = true;
                kecSelect.appendChild(opt);
            });
        }
    }

    function onAreaDropdownChange(areaValue) {
        const directSub = (areaValue && jabodetabekTree[areaValue] && jabodetabekTree[areaValue].direct)
            ? jabodetabekTree[areaValue].direct
            : '';
        populateSubregions(areaValue, directSub);
        populateKecamatans(areaValue, directSub, '');
    }

    function onSubregionDropdownChange(areaValue, subValue) {
        const resolvedArea = areaValue || findAreaForSubregion(subValue);
        if (resolvedArea && !areaValue) {
            const areaSelect = document.getElementById('selectArea');
            if (areaSelect) areaSelect.value = resolvedArea;
        }
        populateKecamatans(resolvedArea, subValue, '');
    }

    document.addEventListener('DOMContentLoaded', function () {
        const initialArea = @json($activeArea);
        const initialSub = @json($activeSub);
        const initialKec = @json($activeKec);
        populateSubregions(initialArea, initialSub);
        populateKecamatans(initialArea, initialSub, initialKec);
    });
</script>
@endsection
