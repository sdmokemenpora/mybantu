@php
    $activePrices = $worker->prices->filter(fn($p) => $p->harga > 0);
    $minPrice = $activePrices->min('harga') ?? 0;
    $minPriceRow = $activePrices->firstWhere('harga', $minPrice);
    $avgRating = $worker->ratings && $worker->ratings->count() > 0 ? round($worker->ratings->avg('rating'), 1) : 0;
    $reviewCount = $worker->ratings ? $worker->ratings->count() : 0;
    $isVerified = ($worker->status_data ?? '') === 'sudah terverifikasi';
    $distanceInfo = $worker->distance_info ?? null;
    $isClosest = $isClosest ?? false;
    $distanceTierStyle = match ($distanceInfo['tier'] ?? '') {
        'very_near', 'near' => 'bg-sage-50 border-sage-200 text-sage-800',
        'medium' => 'bg-ocean-50 border-ocean-200 text-ocean-800',
        default => 'bg-amber-50/80 border-amber-200 text-amber-900',
    };
    $bookingQuery = array_filter($bookingQuery ?? [], fn ($v) => $v !== null && $v !== '');
    $detailUrl = route('product.detail', $worker->id) . (!empty($bookingQuery) ? ('?' . http_build_query($bookingQuery)) : '');
    $bookingRangeLabel = $bookingRangeLabel ?? null;
@endphp

<article class="group bg-white rounded-3xl border-2 border-ocean-100 hover:border-ocean-400 overflow-hidden flex flex-col justify-between transition-all duration-200 hover:-translate-y-1 hover:shadow-card">
    <div>
        <!-- Foto Profil Mitra -->
        <a href="{{ $detailUrl }}" class="block aspect-[4/3] bg-ocean-50 relative overflow-hidden">
            @if(!empty($worker->foto_path))
                <img src="{{ asset('storage/' . $worker->foto_path) }}"
                     alt="{{ $worker->fullname }}"
                     class="w-full h-full object-cover group-hover:scale-[1.04] transition-transform duration-500 ease-out">
            @else
                <div class="w-full h-full flex flex-col items-center justify-center text-ocean-600 bg-ocean-50">
                    <svg class="w-12 h-12 mb-1.5 text-ocean-300" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span class="text-sm font-medium text-ink-subtle">Foto Profil Mitra</span>
                </div>
            @endif

            <!-- Status Verifikasi & Level SOP -->
            <div class="absolute top-3 left-3 flex flex-wrap items-center gap-1.5">
                @if($isVerified)
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold bg-white/95 backdrop-blur-xs text-sage-800 border border-sage-200 px-3 py-1 rounded-full shadow-xs">
                        <svg class="w-3.5 h-3.5 text-sage-600" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>Terverifikasi</span>
                    </span>
                @else
                    <span class="inline-flex items-center text-xs font-semibold bg-white/95 backdrop-blur-xs text-amber-800 border border-amber-200 px-3 py-1 rounded-full shadow-xs">
                        Proses Verifikasi
                    </span>
                @endif

                @if(in_array($worker->sop_level ?? '', ['Terpercaya', 'Pro'], true))
                    @php
                        $cardSopBadge = \App\Services\WorkerSopLevelService::badgeMeta($worker->sop_level);
                    @endphp
                    <span class="inline-flex items-center text-[11px] font-bold border px-2.5 py-1 rounded-full shadow-xs {{ $cardSopBadge['classes'] }}">
                        {{ $cardSopBadge['label'] }}
                    </span>
                @endif
            </div>

            @if($isClosest && $distanceInfo)
                <div class="absolute top-3 right-3">
                    <span class="inline-flex items-center text-xs font-semibold bg-sage-600 text-white px-3 py-1 rounded-full shadow-xs">
                        Tercepat
                    </span>
                </div>
            @endif
        </a>

        <!-- Detail Informasi -->
        <div class="p-5 space-y-4">
            <div class="space-y-1.5">
                <div class="flex items-start justify-between gap-2">
                    <h3 class="font-display text-xl font-bold text-ocean-900 leading-snug group-hover:text-ocean-600 transition-colors truncate">
                        <a href="{{ $detailUrl }}">{{ $worker->fullname }}</a>
                    </h3>
                    <div class="inline-flex items-center gap-1 text-sm font-semibold text-ocean-900 bg-ocean-50 border border-ocean-200 px-2.5 py-0.5 rounded-full flex-shrink-0 tabular-nums">
                        <svg class="w-3.5 h-3.5 text-amber-500 fill-amber-500" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <span>{{ $avgRating > 0 ? number_format($avgRating, 1) : '5.0' }}</span>
                    </div>
                </div>

                <div class="flex items-center justify-between gap-2 text-sm text-ink-muted">
                    <p class="inline-flex items-center gap-1.5 truncate">
                        <svg class="w-4 h-4 text-ocean-500 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span class="truncate">{{ !empty($worker->kecamatan) ? 'Kec. ' . $worker->kecamatan . ', ' : '' }}{{ $worker->kabupaten }}</span>
                    </p>
                    @if($reviewCount > 0)
                        <span class="text-xs text-ink-subtle flex-shrink-0">({{ $reviewCount }})</span>
                    @endif
                </div>

                @if($bookingRangeLabel)
                    <p class="text-xs font-semibold text-sage-700 pt-0.5">
                        Tersedia · {{ $bookingRangeLabel }}
                    </p>
                @endif

                @if($distanceInfo)
                    <div class="mt-2 px-3 py-2 rounded-2xl border {{ $distanceTierStyle }} flex items-center justify-between gap-2 text-xs">
                        <div class="inline-flex items-center gap-1.5 font-semibold tabular-nums min-w-0">
                            <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                            </svg>
                            <span class="truncate">{{ $distanceInfo['distance_label'] }} · {{ $distanceInfo['eta_label'] }}</span>
                        </div>
                        <span class="text-[11px] font-semibold opacity-90 flex-shrink-0">{{ $distanceInfo['tier_label'] }}</span>
                    </div>
                @endif
            </div>

            <!-- Opsi Tipe Layanan -->
            @if($activePrices->isNotEmpty())
                <div class="flex flex-wrap gap-1.5 pt-3 border-t border-ocean-100">
                    @foreach($activePrices as $priceItem)
                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-ocean-800 bg-ocean-50 border border-ocean-100 px-3 py-1 rounded-xl tabular-nums">
                            <span class="w-2 h-2 rounded-full {{ stripos($priceItem->tipe_pekerjaan, 'mingguan') !== false ? 'bg-ocean-500' : 'bg-sage-600' }}"></span>
                            <span>{{ $priceItem->tipe_pekerjaan }}: Rp {{ number_format($priceItem->harga, 0, ',', '.') }}</span>
                        </span>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Footer Harga & Aksi -->
    <div class="px-5 pb-5 pt-3.5 border-t border-ocean-100 bg-ocean-50/40 flex items-center justify-between gap-3">
        @if($minPrice > 0)
            <div class="tabular-nums">
                <span class="block text-xs text-ink-subtle">Mulai dari</span>
                <span class="text-base font-bold text-ocean-900">
                    Rp {{ number_format($minPrice, 0, ',', '.') }}<span class="text-xs font-normal text-ink-subtle">/{{ $minPriceRow && stripos($minPriceRow->tipe_pekerjaan, 'mingguan') !== false ? 'mgg' : 'hari' }}</span>
                </span>
            </div>
        @endif

        <a href="{{ $detailUrl }}"
           class="inline-flex items-center justify-center gap-1.5 text-sm font-semibold text-white bg-ocean-600 hover:bg-ocean-700 px-4 py-2.5 rounded-full transition-colors shadow-xs">
            <span>Lihat Profil</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
            </svg>
        </a>
    </div>
</article>
