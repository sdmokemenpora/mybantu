@php
    $loc = $requesterLocation ?? null;
    $activeSort = $sort ?? ($loc ? 'nearest' : 'latest');
    $originOptions = $selectableLocations ?? [];
    $baseUrl = $baseUrl ?? url()->current();
    $preservedQuery = collect(request()->query())
        ->except(['lat', 'lng', 'loc_label', 'origin', 'reset_location', 'sort'])
        ->filter(fn ($v) => $v !== null && $v !== '')
        ->all();

    $sourceLabel = match ($loc['source'] ?? '') {
        'gps' => 'Koordinat GPS',
        'manual' => 'Lokasi Pilihan',
        'profile' => 'Profil Majikan',
        default => '',
    };
@endphp

<div class="bg-sage-50/70 border-2 border-sage-200/80 rounded-2xl p-4 sm:p-5 space-y-3.5">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <!-- Info Lokasi Pemesan Aktif -->
        <div class="flex items-start gap-3 flex-1 min-w-0">
            <div class="w-10 h-10 rounded-2xl bg-sage-600 text-white flex items-center justify-center flex-shrink-0 shadow-xs">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 2a7 7 0 00-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 00-7-7zm0 9.5a2.5 2.5 0 110-5 2.5 2.5 0 010 5z" />
                </svg>
            </div>
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-xs font-semibold uppercase tracking-wider text-sage-800">
                        Jarak dari Lokasi Pemesan
                    </span>
                    @if($loc && $sourceLabel !== '')
                        <span class="text-[11px] font-semibold bg-white text-sage-800 border border-sage-200 px-2.5 py-0.5 rounded-full">
                            {{ $sourceLabel }}
                        </span>
                    @endif
                </div>
                @if($loc)
                    <p class="text-sm sm:text-[15px] font-semibold text-ocean-900 mt-0.5">
                        Titik Anda: <span class="text-sage-800">{{ $loc['label'] }}</span>
                        @if(in_array($loc['source'], ['gps', 'manual'], true))
                            <a href="{{ $baseUrl . '?' . http_build_query(array_merge($preservedQuery, ['reset_location' => 1])) }}"
                               class="ml-2 text-xs font-semibold text-ocean-600 hover:text-ocean-800 underline underline-offset-2">
                                Reset
                            </a>
                        @endif
                    </p>
                @else
                    <p class="text-sm text-ink-muted mt-0.5">
                        Aktifkan GPS atau pilih area rumah Anda agar jarak (km) &amp; perkiraan waktu tiba tiap ART langsung terlihat.
                    </p>
                @endif
            </div>
        </div>

        <!-- Kontrol GPS + Pilihan Lokasi Cepat (Rata Kanan Penuh) -->
        <div class="flex flex-col gap-2.5 flex-shrink-0 w-full lg:w-56 lg:ml-auto">
            <button type="button"
                    id="btnDetectRequesterGps"
                    onclick="detectRequesterGps()"
                    class="w-full inline-flex items-center justify-center gap-2 bg-ocean-600 hover:bg-ocean-700 text-white text-xs sm:text-sm font-semibold px-4 py-2.5 rounded-xl shadow-xs transition-colors cursor-pointer">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4-1.79-4-4-4zm8.94 3A8.994 8.994 0 0013 3.06V1h-2v2.06A8.994 8.994 0 003.06 11H1v2h2.06A8.994 8.994 0 0011 20.94V23h2v-2.06A8.994 8.994 0 0020.94 13H23v-2h-2.06z" />
                </svg>
                <span id="btnDetectRequesterGpsText">{{ ($loc['source'] ?? '') === 'gps' ? 'Perbarui GPS' : 'Deteksi Lokasi Saya' }}</span>
            </button>

            <div class="relative w-full">
                <label for="selectRequesterOrigin" class="sr-only">Pilih lokasi pemesan</label>
                <select id="selectRequesterOrigin"
                        onchange="onRequesterOriginChange(this.value)"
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

    <!-- Baris Urutkan & Status GPS -->
    <div class="pt-3 border-t border-sage-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
        <div class="flex flex-wrap items-center gap-2 text-xs sm:text-sm">
            <span class="font-semibold text-ocean-900">Urutkan:</span>
            @if($loc)
                <a href="{{ $baseUrl . '?' . http_build_query(array_merge($preservedQuery, ['sort' => 'nearest'])) }}"
                   class="inline-flex items-center px-4 py-1.5 rounded-full font-semibold transition-colors {{ $activeSort === 'nearest' ? 'bg-sage-600 text-white shadow-xs' : 'bg-white text-ocean-800 border border-sage-200 hover:border-sage-400' }}">
                    <span>Terdekat</span>
                </a>
            @else
                <button type="button"
                        onclick="detectRequesterGps()"
                        class="inline-flex items-center px-4 py-1.5 rounded-full font-semibold bg-white text-ocean-800 border border-sage-200 hover:border-ocean-400 transition-colors cursor-pointer">
                    <span>Terdekat</span>
                </button>
            @endif

            <a href="{{ $baseUrl . '?' . http_build_query(array_merge($preservedQuery, ['sort' => 'latest'])) }}"
               class="inline-flex items-center px-4 py-1.5 rounded-full font-semibold transition-colors {{ $activeSort === 'latest' ? 'bg-ocean-700 text-white shadow-xs' : 'bg-white text-ocean-800 border border-sage-200 hover:border-ocean-400' }}">
                <span>Terbaru</span>
            </a>
        </div>

        <p id="requesterGpsStatus" class="text-xs text-ink-muted" aria-live="polite">
            @if($loc)
                Estimasi jarak jalan raya &amp; waktu tempuh motor (±25 km/jam).
            @endif
        </p>
    </div>
</div>

@once
<script>
    function buildRequesterLocationUrl(extraParams) {
        const url = new URL(window.location.href);
        url.searchParams.delete('reset_location');
        Object.entries(extraParams).forEach(function ([key, value]) {
            if (value === null || value === undefined || value === '') {
                url.searchParams.delete(key);
            } else {
                url.searchParams.set(key, value);
            }
        });
        return url.toString();
    }

    function onRequesterOriginChange(originValue) {
        if (!originValue) return;
        window.location.href = buildRequesterLocationUrl({
            origin: originValue,
            lat: null,
            lng: null,
            loc_label: null,
            sort: 'nearest'
        });
    }

    function detectRequesterGps() {
        const statusEl = document.getElementById('requesterGpsStatus');
        const btnText = document.getElementById('btnDetectRequesterGpsText');

        if (!navigator.geolocation) {
            if (statusEl) {
                statusEl.textContent = 'Browser tidak mendukung GPS. Silakan pilih area Anda di dropdown.';
                statusEl.className = 'text-xs font-medium text-amber-800';
            }
            return;
        }

        if (btnText) btnText.textContent = 'Mendeteksi...';
        if (statusEl) {
            statusEl.textContent = 'Meminta izin lokasi dari perangkat Anda...';
            statusEl.className = 'text-xs font-medium text-ocean-700';
        }

        navigator.geolocation.getCurrentPosition(
            function (position) {
                const lat = position.coords.latitude.toFixed(6);
                const lng = position.coords.longitude.toFixed(6);
                window.location.href = buildRequesterLocationUrl({
                    lat: lat,
                    lng: lng,
                    loc_label: 'Lokasi GPS Anda',
                    origin: null,
                    sort: 'nearest'
                });
            },
            function () {
                if (btnText) btnText.textContent = 'Deteksi Lokasi Saya';
                if (statusEl) {
                    statusEl.textContent = 'Izin GPS ditolak atau tidak tersedia. Pilih area Anda dari dropdown di atas.';
                    statusEl.className = 'text-xs font-medium text-amber-800';
                }
            },
            { enableHighAccuracy: true, timeout: 10000, maximumAge: 60000 }
        );
    }
</script>
@endonce
