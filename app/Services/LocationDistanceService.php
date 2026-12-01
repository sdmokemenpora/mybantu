<?php

namespace App\Services;

use App\Models\Worker;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class LocationDistanceService
{
    /**
     * Faktor pengali jarak garis lurus (Haversine) ke estimasi jarak jalan raya perkotaan.
     */
    private const ROAD_FACTOR = 1.25;

    /**
     * Kecepatan rata-rata transportasi lokal/motor di area perkotaan (km/jam) untuk estimasi waktu tiba.
     */
    private const AVG_SPEED_KMH = 25.0;

    /**
     * Resolusi titik lokasi pemesan dari:
     * 1. Query param GPS (`lat`, `lng`) — sekaligus disimpan ke session
     * 2. Query param wilayah pemesan (`from_area` / `from_wilayah`) — disimpan ke session
     * 3. Session tersimpan dari kunjungan sebelumnya (jika user belum menekan reset)
     * 4. Profil Majikan yang sedang login (`auth:web`)
     *
     * @return array{lat: float, lng: float, label: string, source: string}|null
     */
    public function resolveRequesterLocation(Request $request): ?array
    {
        // Reset lokasi manual bila diminta
        if ($request->boolean('reset_location')) {
            $request->session()->forget('requester_location');
        }

        // 1. Koordinat GPS dari query param
        if ($request->filled('lat') && $request->filled('lng') && is_numeric($request->query('lat')) && is_numeric($request->query('lng'))) {
            $lat = (float) $request->query('lat');
            $lng = (float) $request->query('lng');

            if ($lat >= -11.5 && $lat <= 6.5 && $lng >= 94.5 && $lng <= 141.5) {
                $label = trim((string) $request->query('loc_label', 'Lokasi GPS Anda'));
                $location = [
                    'lat' => round($lat, 6),
                    'lng' => round($lng, 6),
                    'label' => $label !== '' ? $label : 'Lokasi GPS Anda',
                    'source' => 'gps',
                ];
                $request->session()->put('requester_location', $location);
                return $location;
            }
        }

        // 2. Pilihan lokasi pemesan manual dari dropdown (`origin`)
        if ($request->filled('origin')) {
            $originName = trim((string) $request->query('origin'));
            $coords = $this->resolveCoordinates($originName, $originName, $originName);
            if ($coords !== null) {
                $location = [
                    'lat' => $coords[0],
                    'lng' => $coords[1],
                    'label' => $originName,
                    'source' => 'manual',
                ];
                $request->session()->put('requester_location', $location);
                return $location;
            }
        }

        // 3. Lokasi tersimpan di session
        $sessionLoc = $request->session()->get('requester_location');
        if (is_array($sessionLoc) && isset($sessionLoc['lat'], $sessionLoc['lng'])) {
            return $sessionLoc;
        }

        // 4. Fallback ke domisili profil Majikan yang sedang login
        $user = Auth::guard('web')->user();
        if ($user) {
            $coords = $this->resolveCoordinates($user->kabupaten ?? null, $user->provinsi ?? null, null);
            if ($coords !== null) {
                $labelParts = array_filter([
                    trim((string) ($user->kabupaten ?? '')),
                    trim((string) ($user->provinsi ?? '')),
                ]);

                return [
                    'lat' => $coords[0],
                    'lng' => $coords[1],
                    'label' => !empty($labelParts) ? implode(', ', $labelParts) : 'Domisili Profil Anda',
                    'source' => 'profile',
                ];
            }
        }

        return null;
    }

    /**
     * Hitung metadata jarak & estimasi waktu tempuh antara pemesan dan satu Worker.
     *
     * @param  array{lat: float, lng: float, label: string, source: string}|null  $requesterLocation
     * @return array{
     *   distance_km: float,
     *   distance_label: string,
     *   eta_minutes: int,
     *   eta_label: string,
     *   tier: string,
     *   tier_label: string,
     *   worker_lat: float,
     *   worker_lng: float,
     *   is_same_area: bool,
     *   google_maps_url: string
     * }|null
     */
    public function calculateForWorker(object $worker, ?array $requesterLocation): ?array
    {
        if ($requesterLocation === null) {
            return null;
        }

        $workerCoords = $this->resolveCoordinates(
            $worker->kabupaten ?? null,
            $worker->provinsi ?? null,
            $worker->kecamatan ?? null
        );

        if ($workerCoords === null) {
            return null;
        }

        $rawKm = $this->haversineKm(
            $requesterLocation['lat'],
            $requesterLocation['lng'],
            $workerCoords[0],
            $workerCoords[1]
        );

        $isSameArea = $rawKm < 1.2;
        $roadKm = $isSameArea ? 1.5 : round($rawKm * self::ROAD_FACTOR, 1);
        $etaMinutes = max(10, (int) round(($roadKm / self::AVG_SPEED_KMH) * 60));

        if ($isSameArea) {
            $distanceLabel = '< 2 km';
            $etaLabel = '±10–15 mnt';
        } else {
            $distanceLabel = number_format($roadKm, $roadKm >= 100 ? 0 : 1, ',', '.') . ' km';
            $etaLabel = $this->formatEta($etaMinutes);
        }

        if ($roadKm <= 6) {
            $tier = 'very_near';
            $tierLabel = 'Sangat Dekat';
        } elseif ($roadKm <= 15) {
            $tier = 'near';
            $tierLabel = 'Dekat';
        } elseif ($roadKm <= 35) {
            $tier = 'medium';
            $tierLabel = 'Jarak Menengah';
        } else {
            $tier = 'far';
            $tierLabel = 'Luar Area Dekat';
        }

        $mapsUrl = sprintf(
            'https://www.google.com/maps/dir/?api=1&origin=%s,%s&destination=%s,%s&travelmode=driving',
            $workerCoords[0],
            $workerCoords[1],
            $requesterLocation['lat'],
            $requesterLocation['lng']
        );

        return [
            'distance_km' => $roadKm,
            'distance_label' => $distanceLabel,
            'eta_minutes' => $etaMinutes,
            'eta_label' => $etaLabel,
            'tier' => $tier,
            'tier_label' => $tierLabel,
            'worker_lat' => $workerCoords[0],
            'worker_lng' => $workerCoords[1],
            'is_same_area' => $isSameArea,
            'google_maps_url' => $mapsUrl,
        ];
    }

    /**
     * Tempelkan properti `distance_info` ke setiap worker dalam koleksi, dan opsional urutkan dari terdekat.
     */
    public function attachToWorkers(Collection $workers, ?array $requesterLocation, bool $sortNearest = false): Collection
    {
        $workers->each(function ($worker) use ($requesterLocation) {
            $worker->distance_info = $this->calculateForWorker($worker, $requesterLocation);
        });

        if ($sortNearest && $requesterLocation !== null) {
            return $workers->sortBy(function ($worker) {
                return $worker->distance_info['distance_km'] ?? 999999;
            })->values();
        }

        return $workers;
    }

    /**
     * Daftar lokasi cepat Jabodetabek + kota besar untuk pilihan lokasi pemesan.
     */
    public function selectableLocations(): array
    {
        return [
            'Jakarta Pusat',
            'Jakarta Selatan',
            'Jakarta Timur',
            'Jakarta Barat',
            'Jakarta Utara',
            'Kota Depok',
            'Kota Bogor',
            'Kabupaten Bogor',
            'Kota Tangerang',
            'Kota Tangerang Selatan',
            'Kabupaten Tangerang',
            'Kota Bekasi',
            'Kabupaten Bekasi',
            'Kota Bandung',
            'Kota Semarang',
            'Kota Surabaya',
        ];
    }

    /**
     * Cari koordinat [lat, lng] berdasarkan kecamatan -> kabupaten/kota -> provinsi.
     *
     * @return array{0: float, 1: float}|null
     */
    public function resolveCoordinates(?string $kabupaten, ?string $provinsi = null, ?string $kecamatan = null): ?array
    {
        $kecMap = self::kecamatanCoordinates();
        $regencyMap = self::regencyCoordinates();
        $provinceMap = self::provinceCoordinates();

        $normKec = $this->normalizeName($kecamatan);
        if ($normKec !== '' && isset($kecMap[$normKec])) {
            return $kecMap[$normKec];
        }

        $normKab = $this->normalizeName($kabupaten);
        if ($normKab !== '') {
            if (isset($regencyMap[$normKab])) {
                return $regencyMap[$normKab];
            }
            foreach ($regencyMap as $key => $coords) {
                if (str_contains($normKab, $key) || str_contains($key, $normKab)) {
                    return $coords;
                }
            }
        }

        $normProv = $this->normalizeName($provinsi);
        if ($normProv !== '') {
            if (isset($provinceMap[$normProv])) {
                return $provinceMap[$normProv];
            }
            foreach ($provinceMap as $key => $coords) {
                if (str_contains($normProv, $key) || str_contains($key, $normProv)) {
                    return $coords;
                }
            }
        }

        return null;
    }

    private function haversineKm(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadiusKm = 6371.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
            * sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadiusKm * $c;
    }

    private function formatEta(int $minutes): string
    {
        if ($minutes < 60) {
            return "±{$minutes} mnt";
        }

        $hours = intdiv($minutes, 60);
        $rem = $minutes % 60;

        if ($rem < 5) {
            return "±{$hours} jam";
        }

        return "±{$hours} jam {$rem} mnt";
    }

    private function normalizeName(?string $name): string
    {
        $clean = strtolower(trim((string) $name));
        $clean = preg_replace('/^(kota administrasi|kota|kabupaten|kab\.?|kecamatan|kec\.?)\s+/', '', $clean);
        $clean = preg_replace('/\s+/', ' ', (string) $clean);
        return trim((string) $clean);
    }

    /**
     * Koordinat pusat kecamatan di wilayah Jabodetabek.
     */
    private static function kecamatanCoordinates(): array
    {
        return [
            // Jakarta Pusat
            'menteng' => [-6.1950, 106.8327],
            'tanah abang' => [-6.2018, 106.8136],
            'gambir' => [-6.1767, 106.8229],
            'cempaka putih' => [-6.1816, 106.8689],
            'kemayoran' => [-6.1614, 106.8548],
            'senen' => [-6.1835, 106.8453],
            'johar baru' => [-6.1837, 106.8565],
            'sawah besar' => [-6.1563, 106.8323],

            // Jakarta Barat
            'kembangan' => [-6.1903, 106.7408],
            'kebon jeruk' => [-6.1965, 106.7702],
            'palmerah' => [-6.1924, 106.7972],
            'grogol petamburan' => [-6.1669, 106.7897],
            'cengkareng' => [-6.1487, 106.7347],
            'kalideres' => [-6.1422, 106.7024],
            'tambora' => [-6.1489, 106.8047],
            'taman sari' => [-6.1486, 106.8201],

            // Jakarta Timur
            'duren sawit' => [-6.2314, 106.9125],
            'jatinegara' => [-6.2248, 106.8756],
            'kramat jati' => [-6.2752, 106.8698],
            'makasar' => [-6.2692, 106.8902],
            'cipayung' => [-6.3227, 106.9016],
            'ciracas' => [-6.3274, 106.8732],
            'pasar rebo' => [-6.3257, 106.8567],
            'matraman' => [-6.2045, 106.8639],
            'pulo gadung' => [-6.1931, 106.8913],
            'cakung' => [-6.1825, 106.9438],

            // Jakarta Selatan
            'kebayoran baru' => [-6.2435, 106.8007],
            'kebayoran lama' => [-6.2471, 106.7779],
            'cilandak' => [-6.2886, 106.7966],
            'pesanggrahan' => [-6.2564, 106.7595],
            'pasar minggu' => [-6.2888, 106.8359],
            'jagakarsa' => [-6.3324, 106.8213],
            'mampang prapatan' => [-6.2484, 106.8242],
            'pancoran' => [-6.2528, 106.8473],
            'tebet' => [-6.2297, 106.8511],
            'setiabudi' => [-6.2155, 106.8305],

            // Jakarta Utara
            'kelapa gading' => [-6.1610, 106.9056],
            'penjaringan' => [-6.1227, 106.7848],
            'pademangan' => [-6.1333, 106.8355],
            'tanjung priok' => [-6.1321, 106.8777],
            'koja' => [-6.1214, 106.9041],
            'cilincing' => [-6.1213, 106.9442],

            // Bogor
            'bogor tengah' => [-6.5971, 106.8060],
            'bogor utara' => [-6.5644, 106.8165],
            'bogor selatan' => [-6.6305, 106.8087],
            'bogor timur' => [-6.6152, 106.8242],
            'bogor barat' => [-6.5784, 106.7662],
            'tanah sareal' => [-6.5553, 106.7945],
            'cibinong' => [-6.4816, 106.8540],
            'gunung putri' => [-6.4337, 106.9355],
            'cileungsi' => [-6.4041, 106.9740],
            'bojonggede' => [-6.4910, 106.7937],
            'babakan madang' => [-6.5646, 106.8768],
            'sukaraja' => [-6.5515, 106.8295],
            'citeureup' => [-6.4856, 106.8856],
            'ciomas' => [-6.6119, 106.7592],
            'dramaga' => [-6.5612, 106.7310],
            'kemang' => [-6.5177, 106.7568],
            'parung' => [-6.4227, 106.7330],
            'ciawi' => [-6.6596, 106.8501],

            // Depok
            'beji' => [-6.3738, 106.8199],
            'pancoran mas' => [-6.3976, 106.8035],
            'sukmajaya' => [-6.3941, 106.8427],
            'cimanggis' => [-6.3652, 106.8674],
            'cilodong' => [-6.4357, 106.8425],
            'tapos' => [-6.4178, 106.8819],
            'cinere' => [-6.3372, 106.7834],
            'limo' => [-6.3646, 106.7747],
            'sawangan' => [-6.4043, 106.7647],
            'bojongsari' => [-6.3999, 106.7429],

            // Tangerang & Tangsel
            'tangerang' => [-6.1783, 106.6319],
            'karawaci' => [-6.1972, 106.6143],
            'cipondoh' => [-6.1904, 106.6806],
            'pinang' => [-6.2155, 106.6780],
            'ciledug' => [-6.2355, 106.7099],
            'karangtengah' => [-6.2122, 106.7116],
            'larangan' => [-6.2455, 106.7279],
            'cibodas' => [-6.2073, 106.6077],
            'periuk' => [-6.1669, 106.5974],
            'batuceper' => [-6.1592, 106.6657],
            'serpong' => [-6.3106, 106.6736],
            'serpong utara' => [-6.2471, 106.6660],
            'pondok aren' => [-6.2654, 106.7155],
            'ciputat' => [-6.3119, 106.7473],
            'ciputat timur' => [-6.3046, 106.7634],
            'pamulang' => [-6.3422, 106.7376],
            'setu' => [-6.3464, 106.6752],
            'kelapa dua' => [-6.2465, 106.6194],
            'pagedangan' => [-6.2869, 106.6251],
            'cisauk' => [-6.3292, 106.6352],
            'curug' => [-6.2564, 106.5612],
            'cikupa' => [-6.2300, 106.5205],
            'pasar kemis' => [-6.1707, 106.5290],
            'legok' => [-6.2907, 106.5656],
            'panongan' => [-6.2662, 106.5240],
            'kosambi' => [-6.0858, 106.6950],
            'tigaraksa' => [-6.2647, 106.4730],

            // Bekasi
            'bekasi barat' => [-6.2323, 106.9636],
            'bekasi selatan' => [-6.2561, 106.9873],
            'bekasi timur' => [-6.2471, 107.0185],
            'bekasi utara' => [-6.2089, 107.0079],
            'jatiasih' => [-6.3029, 106.9570],
            'pondokgede' => [-6.2784, 106.9219],
            'pondokmelati' => [-6.3095, 106.9317],
            'jatisampurna' => [-6.3647, 106.9225],
            'rawalumbu' => [-6.2797, 107.0005],
            'mustikajaya' => [-6.2966, 107.0314],
            'medan satria' => [-6.1931, 106.9765],
            'bantargebang' => [-6.3315, 106.9936],
            'tambun selatan' => [-6.2591, 107.0587],
            'tambun utara' => [-6.2072, 107.0659],
            'cibitung' => [-6.2512, 107.0972],
            'cikarang barat' => [-6.2869, 107.1100],
            'cikarang selatan' => [-6.3389, 107.1394],
            'cikarang pusat' => [-6.3662, 107.1726],
            'cikarang utara' => [-6.2683, 107.1528],
            'cikarang timur' => [-6.2867, 107.2044],
            'babelan' => [-6.1436, 107.0398],
            'tarumajaya' => [-6.1101, 106.9985],
        ];
    }

    /**
     * Koordinat pusat kota/kabupaten di Jabodetabek & kota besar Indonesia.
     */
    private static function regencyCoordinates(): array
    {
        return [
            'jakarta pusat' => [-6.1805, 106.8284],
            'jakarta barat' => [-6.1674, 106.7637],
            'jakarta timur' => [-6.2250, 106.9004],
            'jakarta selatan' => [-6.2615, 106.8106],
            'jakarta utara' => [-6.1384, 106.8639],
            'kepulauan seribu' => [-5.7985, 106.5071],
            'jakarta' => [-6.2088, 106.8456],
            'bogor' => [-6.5971, 106.8060],
            'depok' => [-6.4025, 106.7942],
            'tangerang selatan' => [-6.2886, 106.7179],
            'tangerang' => [-6.1783, 106.6319],
            'bekasi' => [-6.2383, 106.9756],
            'bandung' => [-6.9175, 107.6191],
            'semarang' => [-6.9667, 110.4167],
            'surabaya' => [-7.2575, 112.7521],
            'yogyakarta' => [-7.7956, 110.3695],
            'sleman' => [-7.7160, 110.3554],
            'surakarta' => [-7.5755, 110.8243],
            'solo' => [-7.5755, 110.8243],
            'malang' => [-7.9666, 112.6326],
            'serang' => [-6.1104, 106.1639],
            'cilegon' => [-6.0025, 106.0111],
            'karawang' => [-6.3227, 107.3376],
            'cirebon' => [-6.7320, 108.5523],
            'medan' => [3.5952, 98.6722],
            'palembang' => [-2.9761, 104.7754],
            'denpasar' => [-8.6705, 115.2126],
            'makassar' => [-5.1477, 119.4327],
            'balikpapan' => [-1.2379, 116.8529],
        ];
    }

    /**
     * Fallback koordinat tingkat provinsi.
     */
    private static function provinceCoordinates(): array
    {
        return [
            'dki jakarta' => [-6.2088, 106.8456],
            'jawa barat' => [-6.9175, 107.6191],
            'banten' => [-6.1200, 106.1503],
            'jawa tengah' => [-6.9932, 110.4203],
            'di yogyakarta' => [-7.7956, 110.3695],
            'jawa timur' => [-7.2575, 112.7521],
            'bali' => [-8.4095, 115.1889],
            'sumatera utara' => [3.5952, 98.6722],
            'sumatera selatan' => [-2.9761, 104.7754],
            'sulawesi selatan' => [-5.1477, 119.4327],
            'kalimantan timur' => [-0.5022, 117.1536],
        ];
    }
}
