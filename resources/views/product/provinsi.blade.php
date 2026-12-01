@extends('layouts.app')

@section('title', 'Mitra ART Wilayah ' . $provinsiName . ' — MyBantu')

@section('content')
@php
    $areas = $jabodetabekAreas ?? \App\Http\Controllers\WorkerController::jabodetabekAreas();
    $activeAreaKey = $matchedAreaKey ?? null;
    $activeSubKey = $matchedSubKey ?? null;
@endphp

<div>

    <!-- RICH OCEAN-BLUE BANNER -->
    <section class="ocean-banner text-white py-12 sm:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-sm text-ocean-100/90">
                <a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a>
                <span class="opacity-60">/</span>
                <a href="{{ route('product') }}" class="hover:text-white transition-colors">Cari ART</a>
                <span class="opacity-60">/</span>
                <span class="text-white font-semibold">{{ $provinsiName }}</span>
            </nav>

            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-5">
                <div class="space-y-2">
                    <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-white leading-tight">
                        Mitra ART di {{ $provinsiName }}
                    </h1>
                    <p class="text-base text-ocean-100">
                        Menampilkan {{ $workers->count() }} mitra terverifikasi yang siap bertugas di wilayah {{ $provinsiName }}.
                    </p>
                </div>

                <a href="{{ route('product') }}"
                   class="inline-flex items-center gap-2 text-sm font-semibold text-ocean-800 bg-white hover:bg-ocean-50 px-5 py-3 rounded-full shadow-soft transition-colors self-start sm:self-auto">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span>Semua Jabodetabek</span>
                </a>
            </div>

            <!-- Switcher 5 Area Utama Jabodetabek -->
            <div class="flex flex-wrap items-center gap-2 pt-2">
                @foreach($areas as $areaKey => $area)
                    <a href="{{ route('product', ['area' => $areaKey]) }}"
                       class="px-4 py-2 rounded-full text-sm font-semibold border transition-colors {{ ($activeAreaKey === $areaKey || strcasecmp($provinsiName, $areaKey) === 0) ? 'bg-white text-ocean-800 border-white' : 'bg-white/15 text-white border-white/25 hover:bg-white/25' }}">
                        {{ $area['label'] }}
                    </a>
                @endforeach
            </div>

            <!-- Sub-Wilayah Jika Area Jabodetabek Cocok -->
            @if($activeAreaKey && isset($areas[$activeAreaKey]))
                <div class="flex flex-wrap items-center gap-2 pt-1">
                    <span class="text-xs font-semibold uppercase tracking-wider text-ocean-100 mr-1">Daerah {{ $activeAreaKey }}:</span>
                    @foreach($areas[$activeAreaKey]['subregions'] as $subKey => $sub)
                        <a href="{{ route('product', ['area' => $activeAreaKey, 'wilayah' => $subKey]) }}"
                           class="px-3.5 py-1.5 rounded-full text-xs sm:text-sm font-medium border transition-colors {{ $activeSubKey === $subKey ? 'bg-white text-ocean-800 border-white font-semibold' : 'bg-white/10 text-ocean-50 border-white/20 hover:bg-white/20' }}">
                            {{ $sub['label'] }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
        <!-- BAR LOKASI PEMESAN & URUTKAN TERDEKAT -->
        @include('partials.requester-location-bar', [
            'requesterLocation' => $requesterLocation ?? null,
            'sort' => $sort ?? 'latest',
            'selectableLocations' => $selectableLocations ?? [],
            'baseUrl' => route('product.provinsi', $slug),
        ])

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($workers as $w)
                @include('partials.worker-card', [
                    'worker' => $w,
                    'isClosest' => (($sort ?? '') === 'nearest' && $loop->first && !empty($w->distance_info) && ($w->distance_info['distance_km'] ?? 999) <= 25),
                ])
            @empty
                <div class="col-span-full bg-white rounded-3xl p-12 text-center border-2 border-ocean-100 shadow-soft space-y-4">
                    <div class="w-14 h-14 rounded-2xl bg-ocean-50 text-ocean-600 border border-ocean-200 flex items-center justify-center mx-auto">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div class="max-w-md mx-auto space-y-1.5">
                        <h3 class="font-display text-xl font-bold text-ocean-900">Belum Ada Mitra di {{ $provinsiName }}</h3>
                        <p class="text-sm text-ink-muted leading-relaxed">
                            Saat ini belum ada mitra ART yang terdaftar di wilayah ini. Anda dapat melihat area Jabodetabek lain atau mendaftar sebagai mitra di {{ $provinsiName }}.
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center justify-center gap-3 pt-1">
                        <a href="{{ route('product') }}"
                           class="inline-flex items-center justify-center bg-ocean-50 hover:bg-ocean-100 text-ocean-900 border border-ocean-200 font-semibold text-sm px-5 py-3 rounded-full transition-colors">
                            Lihat Semua Jabodetabek
                        </a>
                        <a href="{{ route('register.seller') }}"
                           class="inline-flex items-center justify-center bg-ocean-600 hover:bg-ocean-700 text-white font-semibold text-sm px-5 py-3 rounded-full transition-colors">
                            Daftar Mitra di {{ $provinsiName }}
                        </a>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

</div>
@endsection
