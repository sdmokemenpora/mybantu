<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Worker;
use App\Models\PriceWorker;
use App\Models\Rating;
use App\Models\Province;
use App\Models\Regency;
use App\Services\LocationDistanceService;
use App\Services\WorkerAvailabilityService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class WorkerController extends Controller
{
    private static ?bool $hasKecamatanColumnCache = null;

    public static function hasKecamatanColumn(): bool
    {
        if (self::$hasKecamatanColumnCache !== null) {
            return self::$hasKecamatanColumnCache;
        }
        try {
            self::$hasKecamatanColumnCache = Schema::hasColumn('workers', 'kecamatan');
        } catch (\Throwable $e) {
            self::$hasKecamatanColumnCache = false;
        }
        return self::$hasKecamatanColumnCache;
    }

    /**
     * Pembagian wilayah administratif resmi Jabodetabek 3 tingkat:
     * Area Utama (5) -> Kota/Kabupaten -> Kecamatan Pemukiman Utama yang nyata.
     */
    public static function jabodetabekAreas(): array
    {
        return [
            'Jakarta' => [
                'label' => 'Jakarta',
                'slug' => 'jakarta',
                'provinces' => ['DKI Jakarta'],
                'direct_kecamatan' => null,
                'subregions' => [
                    'Jakarta Pusat' => [
                        'label' => 'Jakarta Pusat',
                        'matches' => ['Jakarta Pusat', 'Kota Jakarta Pusat', 'Kota Administrasi Jakarta Pusat'],
                        'kecamatans' => [
                            'Menteng', 'Tanah Abang', 'Gambir', 'Cempaka Putih',
                            'Kemayoran', 'Senen', 'Johar Baru', 'Sawah Besar',
                        ],
                    ],
                    'Jakarta Barat' => [
                        'label' => 'Jakarta Barat',
                        'matches' => ['Jakarta Barat', 'Kota Jakarta Barat', 'Kota Administrasi Jakarta Barat'],
                        'kecamatans' => [
                            'Kembangan', 'Kebon Jeruk', 'Palmerah', 'Grogol Petamburan',
                            'Cengkareng', 'Kalideres', 'Tambora', 'Taman Sari',
                        ],
                    ],
                    'Jakarta Timur' => [
                        'label' => 'Jakarta Timur',
                        'matches' => ['Jakarta Timur', 'Kota Jakarta Timur', 'Kota Administrasi Jakarta Timur'],
                        'kecamatans' => [
                            'Duren Sawit', 'Jatinegara', 'Kramat Jati', 'Makasar',
                            'Cipayung', 'Ciracas', 'Pasar Rebo', 'Matraman', 'Pulo Gadung', 'Cakung',
                        ],
                    ],
                    'Jakarta Selatan' => [
                        'label' => 'Jakarta Selatan',
                        'matches' => ['Jakarta Selatan', 'Kota Jakarta Selatan', 'Kota Administrasi Jakarta Selatan'],
                        'kecamatans' => [
                            'Kebayoran Baru', 'Kebayoran Lama', 'Cilandak', 'Pesanggrahan',
                            'Pasar Minggu', 'Jagakarsa', 'Mampang Prapatan', 'Pancoran', 'Tebet', 'Setiabudi',
                        ],
                    ],
                    'Jakarta Utara' => [
                        'label' => 'Jakarta Utara',
                        'matches' => ['Jakarta Utara', 'Kota Jakarta Utara', 'Kota Administrasi Jakarta Utara'],
                        'kecamatans' => [
                            'Kelapa Gading', 'Penjaringan', 'Pademangan',
                            'Tanjung Priok', 'Koja', 'Cilincing',
                        ],
                    ],
                    'Kepulauan Seribu' => [
                        'label' => 'Kepulauan Seribu',
                        'matches' => ['Kepulauan Seribu', 'Kabupaten Kepulauan Seribu', 'Kab. Kepulauan Seribu'],
                        'kecamatans' => [
                            'Kepulauan Seribu Utara', 'Kepulauan Seribu Selatan',
                        ],
                    ],
                ],
            ],
            'Bogor' => [
                'label' => 'Bogor',
                'slug' => 'bogor',
                'provinces' => ['Jawa Barat'],
                'direct_kecamatan' => null,
                'subregions' => [
                    'Kota Bogor' => [
                        'label' => 'Kota Bogor',
                        'matches' => ['Kota Bogor'],
                        'kecamatans' => [
                            'Bogor Tengah', 'Bogor Utara', 'Bogor Selatan',
                            'Bogor Timur', 'Bogor Barat', 'Tanah Sareal',
                        ],
                    ],
                    'Kabupaten Bogor' => [
                        'label' => 'Kabupaten Bogor',
                        'matches' => ['Kabupaten Bogor', 'Kab. Bogor', 'Bogor'],
                        'kecamatans' => [
                            'Cibinong', 'Gunung Putri', 'Cileungsi', 'Bojonggede',
                            'Babakan Madang', 'Sukaraja', 'Citeureup', 'Ciomas',
                            'Dramaga', 'Kemang', 'Parung', 'Ciawi',
                        ],
                    ],
                ],
            ],
            'Depok' => [
                'label' => 'Depok',
                'slug' => 'depok',
                'provinces' => ['Jawa Barat'],
                'direct_kecamatan' => 'Kota Depok',
                'subregions' => [
                    'Kota Depok' => [
                        'label' => 'Kota Depok',
                        'matches' => ['Kota Depok', 'Depok'],
                        'kecamatans' => [
                            'Beji', 'Pancoran Mas', 'Sukmajaya', 'Cimanggis',
                            'Cilodong', 'Tapos', 'Cinere', 'Limo',
                            'Sawangan', 'Bojongsari', 'Cipayung',
                        ],
                    ],
                ],
            ],
            'Tangerang' => [
                'label' => 'Tangerang',
                'slug' => 'tangerang',
                'provinces' => ['Banten'],
                'direct_kecamatan' => null,
                'subregions' => [
                    'Kota Tangerang' => [
                        'label' => 'Kota Tangerang',
                        'matches' => ['Kota Tangerang'],
                        'kecamatans' => [
                            'Tangerang', 'Karawaci', 'Cipondoh', 'Pinang', 'Ciledug',
                            'Karangtengah', 'Larangan', 'Cibodas', 'Periuk', 'Batuceper',
                        ],
                    ],
                    'Kota Tangerang Selatan' => [
                        'label' => 'Kota Tangerang Selatan',
                        'matches' => ['Kota Tangerang Selatan', 'Tangerang Selatan'],
                        'kecamatans' => [
                            'Serpong', 'Serpong Utara', 'Pondok Aren',
                            'Ciputat', 'Ciputat Timur', 'Pamulang', 'Setu',
                        ],
                    ],
                    'Kabupaten Tangerang' => [
                        'label' => 'Kabupaten Tangerang',
                        'matches' => ['Kabupaten Tangerang', 'Kab. Tangerang', 'Tangerang'],
                        'kecamatans' => [
                            'Kelapa Dua', 'Pagedangan', 'Cisauk', 'Curug', 'Cikupa',
                            'Pasar Kemis', 'Legok', 'Panongan', 'Kosambi', 'Tigaraksa',
                        ],
                    ],
                ],
            ],
            'Bekasi' => [
                'label' => 'Bekasi',
                'slug' => 'bekasi',
                'provinces' => ['Jawa Barat'],
                'direct_kecamatan' => null,
                'subregions' => [
                    'Kota Bekasi' => [
                        'label' => 'Kota Bekasi',
                        'matches' => ['Kota Bekasi'],
                        'kecamatans' => [
                            'Bekasi Barat', 'Bekasi Selatan', 'Bekasi Timur', 'Bekasi Utara',
                            'Jatiasih', 'Pondokgede', 'Pondokmelati', 'Jatisampurna',
                            'Rawalumbu', 'Mustikajaya', 'Medan Satria', 'Bantargebang',
                        ],
                    ],
                    'Kabupaten Bekasi' => [
                        'label' => 'Kabupaten Bekasi',
                        'matches' => ['Kabupaten Bekasi', 'Kab. Bekasi', 'Bekasi'],
                        'kecamatans' => [
                            'Tambun Selatan', 'Tambun Utara', 'Cibitung',
                            'Cikarang Barat', 'Cikarang Selatan', 'Cikarang Pusat',
                            'Cikarang Utara', 'Cikarang Timur', 'Babelan', 'Tarumajaya',
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * Peta cepat nama kabupaten/kota (termasuk alias DB seperti 'Bogor', 'Bekasi', 'Tangerang', 'Depok')
     * ke daftar kecamatan untuk form pendaftaran & profil Mitra ART.
     */
    public static function jabodetabekKecamatansByRegency(): array
    {
        $map = [];
        foreach (self::jabodetabekAreas() as $area) {
            foreach ($area['subregions'] as $sub) {
                foreach ($sub['matches'] as $alias) {
                    $map[$alias] = $sub['kecamatans'];
                }
            }
        }
        return $map;
    }

    /**
     * Struktur wilayah Jabodetabek untuk dropdown pendaftaran & profil (Provinsi -> Kota/Kabupaten -> Kecamatan).
     * Menjamin dropdown selalu terisi lengkap walaupun tabel provinces/regencies belum di-seed.
     */
    public static function jabodetabekFormHierarchy(): array
    {
        $areas = self::jabodetabekAreas();

        return [
            'DKI Jakarta' => [
                'Jakarta Pusat'     => $areas['Jakarta']['subregions']['Jakarta Pusat']['kecamatans'],
                'Jakarta Barat'     => $areas['Jakarta']['subregions']['Jakarta Barat']['kecamatans'],
                'Jakarta Timur'     => $areas['Jakarta']['subregions']['Jakarta Timur']['kecamatans'],
                'Jakarta Selatan'   => $areas['Jakarta']['subregions']['Jakarta Selatan']['kecamatans'],
                'Jakarta Utara'     => $areas['Jakarta']['subregions']['Jakarta Utara']['kecamatans'],
                'Kepulauan Seribu'  => $areas['Jakarta']['subregions']['Kepulauan Seribu']['kecamatans'],
            ],
            'Jawa Barat' => [
                'Kota Bogor'        => $areas['Bogor']['subregions']['Kota Bogor']['kecamatans'],
                'Kabupaten Bogor'   => $areas['Bogor']['subregions']['Kabupaten Bogor']['kecamatans'],
                'Kota Depok'        => $areas['Depok']['subregions']['Kota Depok']['kecamatans'],
                'Kota Bekasi'       => $areas['Bekasi']['subregions']['Kota Bekasi']['kecamatans'],
                'Kabupaten Bekasi'  => $areas['Bekasi']['subregions']['Kabupaten Bekasi']['kecamatans'],
            ],
            'Banten' => [
                'Kota Tangerang'         => $areas['Tangerang']['subregions']['Kota Tangerang']['kecamatans'],
                'Kota Tangerang Selatan' => $areas['Tangerang']['subregions']['Kota Tangerang Selatan']['kecamatans'],
                'Kabupaten Tangerang'    => $areas['Tangerang']['subregions']['Kabupaten Tangerang']['kecamatans'],
            ],
        ];
    }

    /**
     * Cek apakah satu data worker cocok dengan sub-wilayah tertentu (exact case-insensitive match).
     */
    public static function workerMatchesSubregion(object $worker, array $subregionConfig): bool
    {
        $kab = strtolower(trim((string) ($worker->kabupaten ?? '')));
        foreach ($subregionConfig['matches'] as $alias) {
            if ($kab === strtolower($alias)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Cek apakah satu data worker termasuk dalam salah satu 5 area utama Jabodetabek.
     */
    public static function workerMatchesArea(object $worker, string $areaKey, array $areaConfig): bool
    {
        foreach ($areaConfig['subregions'] as $sub) {
            if (self::workerMatchesSubregion($worker, $sub)) {
                return true;
            }
        }
        if ($areaKey === 'Jakarta') {
            $prov = strtolower(trim((string) ($worker->provinsi ?? '')));
            if (str_contains($prov, 'jakarta')) {
                return true;
            }
        }
        return false;
    }

    /**
     * Cek apakah satu data worker cocok dengan kecamatan tertentu dalam sub-wilayahnya.
     * Mencocokkan kolom `kecamatan` maupun `alamat_lengkap` agar data mitra lama tetap terbaca.
     */
    public static function workerMatchesKecamatan(object $worker, array $subregionConfig, string $kecamatanName): bool
    {
        if (!self::workerMatchesSubregion($worker, $subregionConfig)) {
            return false;
        }

        $needle = strtolower(trim($kecamatanName));
        if ($needle === '') {
            return true;
        }

        $workerKec = strtolower(trim((string) ($worker->kecamatan ?? '')));
        if ($workerKec !== '' && ($workerKec === $needle || str_contains($workerKec, $needle))) {
            return true;
        }

        $alamat = strtolower(trim((string) ($worker->alamat_lengkap ?? '')));
        return $alamat !== '' && str_contains($alamat, $needle);
    }

    /**
     * Resolve area, sub-wilayah (kota/kabupaten), dan kecamatan dari query parameter.
     */
    private function resolveLocationFilters(string $areaParam, string $wilayahParam, string $kecamatanParam): array
    {
        $areas = self::jabodetabekAreas();
        $selectedArea = '';
        $selectedSubregion = '';
        $selectedKecamatan = '';

        // 1. Cek parameter `area`
        if ($areaParam !== '') {
            foreach ($areas as $areaKey => $area) {
                if (strcasecmp($areaParam, $areaKey) === 0 || Str::slug($areaParam) === $area['slug']) {
                    $selectedArea = $areaKey;
                    break;
                }
            }
        }

        // 2. Cek parameter `wilayah` (bisa berisi area utama atau kota/kabupaten)
        if ($wilayahParam !== '') {
            foreach ($areas as $areaKey => $area) {
                if (strcasecmp($wilayahParam, $areaKey) === 0 || Str::slug($wilayahParam) === $area['slug']) {
                    $selectedArea = $areaKey;
                    $selectedSubregion = '';
                    break;
                }
                foreach ($area['subregions'] as $subKey => $sub) {
                    if (strcasecmp($wilayahParam, $subKey) === 0 || Str::slug($wilayahParam) === Str::slug($subKey)) {
                        $selectedArea = $areaKey;
                        $selectedSubregion = $subKey;
                        break 2;
                    }
                    foreach ($sub['matches'] as $alias) {
                        if (strcasecmp($wilayahParam, $alias) === 0) {
                            $selectedArea = $areaKey;
                            $selectedSubregion = $subKey;
                            break 3;
                        }
                    }
                }
            }
        }

        // Khusus area yang hanya punya 1 kota/kabupaten (Depok -> Kota Depok), otomatis aktifkan sub-wilayahnya agar kecamatan langsung muncul
        if ($selectedArea !== '' && $selectedSubregion === '' && !empty($areas[$selectedArea]['direct_kecamatan'])) {
            $selectedSubregion = $areas[$selectedArea]['direct_kecamatan'];
        }

        // 3. Cek parameter `kecamatan`
        if ($kecamatanParam !== '') {
            // Prioritaskan pencarian di area/sub-wilayah yang sudah terpilih
            if ($selectedArea !== '' && $selectedSubregion !== '' && isset($areas[$selectedArea]['subregions'][$selectedSubregion])) {
                foreach ($areas[$selectedArea]['subregions'][$selectedSubregion]['kecamatans'] as $kec) {
                    if (strcasecmp($kecamatanParam, $kec) === 0 || Str::slug($kecamatanParam) === Str::slug($kec)) {
                        $selectedKecamatan = $kec;
                        break;
                    }
                }
            } else {
                // Fallback: cari kecamatan di seluruh area Jabodetabek
                foreach ($areas as $areaKey => $area) {
                    if ($selectedArea !== '' && $selectedArea !== $areaKey) {
                        continue;
                    }
                    foreach ($area['subregions'] as $subKey => $sub) {
                        foreach ($sub['kecamatans'] as $kec) {
                            if (strcasecmp($kecamatanParam, $kec) === 0 || Str::slug($kecamatanParam) === Str::slug($kec)) {
                                $selectedArea = $areaKey;
                                $selectedSubregion = $subKey;
                                $selectedKecamatan = $kec;
                                break 3;
                            }
                        }
                    }
                }
            }
        }

        return [$selectedArea, $selectedSubregion, $selectedKecamatan];
    }

    /**
     * Terapkan filter area, kota/kabupaten, dan kecamatan pada query Builder Worker.
     */
    private function applyJabodetabekQuery($query, string $selectedArea, string $selectedSubregion, string $selectedKecamatan, string $rawWilayah = ''): void
    {
        $areas = self::jabodetabekAreas();

        if ($selectedArea !== '' && $selectedSubregion !== '' && isset($areas[$selectedArea]['subregions'][$selectedSubregion])) {
            $matches = $areas[$selectedArea]['subregions'][$selectedSubregion]['matches'];
            $lowerMatches = array_map('strtolower', $matches);
            $query->whereRaw('LOWER(TRIM(kabupaten)) IN (' . implode(',', array_fill(0, count($lowerMatches), '?')) . ')', $lowerMatches);

            if ($selectedKecamatan !== '') {
                $kecLike = '%' . strtolower($selectedKecamatan) . '%';
                $hasKecCol = self::hasKecamatanColumn();
                $query->where(function ($sub) use ($kecLike, $hasKecCol) {
                    if ($hasKecCol) {
                        $sub->whereRaw('LOWER(COALESCE(kecamatan, "")) LIKE ?', [$kecLike])
                            ->orWhereRaw('LOWER(COALESCE(alamat_lengkap, "")) LIKE ?', [$kecLike]);
                    } else {
                        $sub->whereRaw('LOWER(COALESCE(alamat_lengkap, "")) LIKE ?', [$kecLike]);
                    }
                });
            }
            return;
        }

        if ($selectedArea !== '' && isset($areas[$selectedArea])) {
            $allMatches = [];
            foreach ($areas[$selectedArea]['subregions'] as $sub) {
                foreach ($sub['matches'] as $alias) {
                    $allMatches[] = strtolower($alias);
                }
            }
            $allMatches = array_values(array_unique($allMatches));

            $query->where(function ($sub) use ($selectedArea, $allMatches) {
                $sub->whereRaw('LOWER(TRIM(kabupaten)) IN (' . implode(',', array_fill(0, count($allMatches), '?')) . ')', $allMatches);
                if ($selectedArea === 'Jakarta') {
                    $sub->orWhere('provinsi', 'like', '%Jakarta%');
                }
            });
            return;
        }

        if ($rawWilayah !== '') {
            $query->where(function ($sub) use ($rawWilayah) {
                $sub->where('kabupaten', 'like', "%{$rawWilayah}%")
                    ->orWhere('provinsi', 'like', "%{$rawWilayah}%")
                    ->orWhere('alamat_lengkap', 'like', "%{$rawWilayah}%");
            });
        }
    }

    /**
     * Tampilkan Halaman Daftar Pekerja / ART (`/product`)
     * Alur Date-First & Location-First: Pilih Tanggal -> Pilih Lokasi -> Tampilkan ART Available urut Jarak Terdekat
     */
    public function index(Request $request, LocationDistanceService $distanceService, WorkerAvailabilityService $availabilityService)
    {
        $jabodetabekAreas = self::jabodetabekAreas();

        $areaParam = trim((string) $request->query('area', ''));
        $wilayahParam = trim((string) $request->query('wilayah', ''));
        $kecamatanParam = trim((string) $request->query('kecamatan', ''));
        [$selectedArea, $selectedSubregion, $selectedKecamatan] = $this->resolveLocationFilters($areaParam, $wilayahParam, $kecamatanParam);

        // Langkah 1: Tanggal & Durasi Kerja
        $bookingSearch = $availabilityService->resolveBookingSearch($request);

        // Langkah 2: Lokasi Pemesan (GPS / Pilihan Area / Session / Profil / Fallback Filter Wilayah)
        $requesterLocation = $distanceService->resolveRequesterLocation($request);
        if ($requesterLocation === null && ($selectedKecamatan !== '' || $selectedSubregion !== '' || $selectedArea !== '')) {
            $labelTarget = $selectedKecamatan !== ''
                ? $selectedKecamatan
                : ($selectedSubregion !== '' ? $selectedSubregion : $selectedArea);
            $coords = $distanceService->resolveCoordinates($selectedSubregion ?: $selectedArea, null, $selectedKecamatan ?: null);
            if ($coords !== null) {
                $requesterLocation = [
                    'lat' => $coords[0],
                    'lng' => $coords[1],
                    'label' => $labelTarget,
                    'source' => 'manual',
                ];
            }
        }

        $selectableLocations = $distanceService->selectableLocations();

        // Tampilkan pekerja hanya setelah Langkah 1 (Tanggal) & Langkah 2 (Lokasi) dipilih
        $isReadyToShowWorkers = $bookingSearch['is_date_selected']
            && ($requesterLocation !== null || $selectedArea !== '' || $selectedSubregion !== '' || $request->filled('q'));

        $sort = $request->query('sort', 'nearest');
        if (!in_array($sort, ['nearest', 'latest'], true)) {
            $sort = 'nearest';
        }

        $hiddenUnavailableCount = 0;

        if ($isReadyToShowWorkers) {
            $query = Worker::with([
                    'prices' => function ($q) {
                        $q->where('harga', '>', 0);
                    },
                    'ratings.user'
                ])
                ->where('status_worker', 'AKTIF')
                ->whereHas('prices', function ($q) use ($bookingSearch) {
                    $q->where('harga', '>', 0);
                    if (!empty($bookingSearch['tipe_pekerjaan'])) {
                        $needle = stripos($bookingSearch['tipe_pekerjaan'], 'mingguan') !== false ? 'mingguan' : 'harian';
                        $q->whereRaw('LOWER(tipe_pekerjaan) LIKE ?', ["%{$needle}%"]);
                    }
                });

            if (Schema::hasColumn('workers', 'suspended_until')) {
                $query->where(function ($q) {
                    $q->whereNull('suspended_until')
                        ->orWhere('suspended_until', '<=', Carbon::now());
                });
            }

            if ($selectedArea !== '' || $selectedSubregion !== '' || $selectedKecamatan !== '' || $wilayahParam !== '') {
                $this->applyJabodetabekQuery($query, $selectedArea, $selectedSubregion, $selectedKecamatan, $wilayahParam);
            } elseif ($request->filled('provinsi')) {
                $query->where('provinsi', $request->provinsi);
            }

            if ($request->filled('q')) {
                $keyword = trim($request->q);
                $hasKecCol = self::hasKecamatanColumn();
                $query->where(function ($sub) use ($keyword, $hasKecCol) {
                    $sub->where('fullname', 'like', "%{$keyword}%")
                        ->orWhere('kabupaten', 'like', "%{$keyword}%")
                        ->orWhere('provinsi', 'like', "%{$keyword}%")
                        ->orWhere('alamat_lengkap', 'like', "%{$keyword}%");
                    if ($hasKecCol) {
                        $sub->orWhere('kecamatan', 'like', "%{$keyword}%");
                    }
                });
            }

            // Filter keluar seluruh Mitra ART yang TIDAK AVAILABLE pada rentang tanggal dipilih
            $unavailableIds = $availabilityService->getUnavailableWorkerIds(
                $bookingSearch['tanggal_mulai'],
                $bookingSearch['tanggal_selesai']
            );

            if (!empty($unavailableIds)) {
                $hiddenUnavailableCount = (clone $query)->whereIn('id', $unavailableIds)->count();
                $query->whereNotIn('id', $unavailableIds);
            }

            $workers = $query->latest()->get();
            $workers = $distanceService->attachToWorkers($workers, $requesterLocation, $sort === 'nearest');
        } else {
            $workers = collect();
        }

        // Hitung jumlah mitra aktif per area, per kota/kabupaten, dan per kecamatan aktif
        $selectCols = self::hasKecamatanColumn()
            ? ['id', 'provinsi', 'kabupaten', 'kecamatan', 'alamat_lengkap']
            : ['id', 'provinsi', 'kabupaten', 'alamat_lengkap'];

        $allActiveQuery = Worker::where('status_worker', 'AKTIF')
            ->whereHas('prices', function ($q) {
                $q->where('harga', '>', 0);
            });

        if ($bookingSearch['is_date_selected']) {
            $unavailAll = $availabilityService->getUnavailableWorkerIds(
                $bookingSearch['tanggal_mulai'],
                $bookingSearch['tanggal_selesai']
            );
            if (!empty($unavailAll)) {
                $allActiveQuery->whereNotIn('id', $unavailAll);
            }
        }

        $allActiveWorkers = $allActiveQuery->select($selectCols)->get();

        $areaCounts = [];
        $subregionCounts = [];
        $kecamatanCounts = [];

        foreach ($jabodetabekAreas as $areaKey => $area) {
            $areaCounts[$areaKey] = $allActiveWorkers->filter(
                fn ($item) => self::workerMatchesArea($item, $areaKey, $area)
            )->count();

            $subregionCounts[$areaKey] = [];
            foreach ($area['subregions'] as $subKey => $sub) {
                $subregionCounts[$areaKey][$subKey] = $allActiveWorkers->filter(
                    fn ($item) => self::workerMatchesSubregion($item, $sub)
                )->count();
            }
        }

        if ($selectedArea !== '' && $selectedSubregion !== '' && isset($jabodetabekAreas[$selectedArea]['subregions'][$selectedSubregion])) {
            $activeSubCfg = $jabodetabekAreas[$selectedArea]['subregions'][$selectedSubregion];
            foreach ($activeSubCfg['kecamatans'] as $kecName) {
                $kecamatanCounts[$kecName] = $allActiveWorkers->filter(
                    fn ($item) => self::workerMatchesKecamatan($item, $activeSubCfg, $kecName)
                )->count();
            }
        }

        $selectedWilayah = $selectedSubregion !== '' ? $selectedSubregion : ($selectedArea !== '' ? $selectedArea : $wilayahParam);
        $provinsis = $allActiveWorkers->pluck('provinsi')->filter()->unique()->sort()->values();

        return view('product.index', compact(
            'workers',
            'provinsis',
            'jabodetabekAreas',
            'selectedArea',
            'selectedSubregion',
            'selectedKecamatan',
            'selectedWilayah',
            'areaCounts',
            'subregionCounts',
            'kecamatanCounts',
            'requesterLocation',
            'sort',
            'selectableLocations',
            'bookingSearch',
            'isReadyToShowWorkers',
            'hiddenUnavailableCount'
        ));
    }

    /**
     * Tampilkan Pekerja Berdasarkan Area/Sub-Wilayah Jabodetabek atau Provinsi (`/product/provinsi/{slug}`)
     */
    public function showByProvinsi(Request $request, LocationDistanceService $distanceService, WorkerAvailabilityService $availabilityService, $slug)
    {
        $jabodetabekAreas = self::jabodetabekAreas();
        $bookingSearch = $availabilityService->resolveBookingSearch($request);

        $allWorkersQuery = Worker::with([
                'prices' => function ($q) {
                    $q->where('harga', '>', 0);
                },
                'ratings.user'
            ])
            ->where('status_worker', 'AKTIF')
            ->whereHas('prices', function ($q) {
                $q->where('harga', '>', 0);
            });

        if (Schema::hasColumn('workers', 'suspended_until')) {
            $allWorkersQuery->where(function ($q) {
                $q->whereNull('suspended_until')
                    ->orWhere('suspended_until', '<=', Carbon::now());
            });
        }

        if ($bookingSearch['is_date_selected']) {
            $unavailIds = $availabilityService->getUnavailableWorkerIds(
                $bookingSearch['tanggal_mulai'],
                $bookingSearch['tanggal_selesai']
            );
            if (!empty($unavailIds)) {
                $allWorkersQuery->whereNotIn('id', $unavailIds);
            }
        }

        $allWorkers = $allWorkersQuery->latest()->get();

        $slugLower = strtolower($slug);
        $matchedAreaKey = null;
        $matchedSubKey = null;

        foreach ($jabodetabekAreas as $areaKey => $area) {
            if ($area['slug'] === $slugLower) {
                $matchedAreaKey = $areaKey;
                break;
            }
            foreach ($area['subregions'] as $subKey => $sub) {
                if (Str::slug($subKey) === $slugLower) {
                    $matchedAreaKey = $areaKey;
                    $matchedSubKey = $subKey;
                    break 2;
                }
            }
        }

        if ($matchedAreaKey && $matchedSubKey) {
            $subConfig = $jabodetabekAreas[$matchedAreaKey]['subregions'][$matchedSubKey];
            $workers = $allWorkers->filter(fn ($item) => self::workerMatchesSubregion($item, $subConfig));
            $provinsiName = $subConfig['label'];
        } elseif ($matchedAreaKey) {
            $areaConfig = $jabodetabekAreas[$matchedAreaKey];
            $workers = $allWorkers->filter(fn ($item) => self::workerMatchesArea($item, $matchedAreaKey, $areaConfig));
            $provinsiName = $areaConfig['label'];
        } else {
            $workers = $allWorkers->filter(function ($item) use ($slugLower) {
                return Str::slug((string) $item->kabupaten) === $slugLower
                    || Str::slug((string) $item->provinsi) === $slugLower;
            });

            $provinsiName = $workers->isNotEmpty()
                ? (Str::slug((string) $workers->first()->kabupaten) === $slugLower
                    ? $workers->first()->kabupaten
                    : $workers->first()->provinsi)
                : ucwords(str_replace('-', ' ', $slug));
        }

        $requesterLocation = $distanceService->resolveRequesterLocation($request);
        $sort = $request->query('sort', $requesterLocation ? 'nearest' : 'latest');
        if (!in_array($sort, ['nearest', 'latest'], true)) {
            $sort = $requesterLocation ? 'nearest' : 'latest';
        }
        $workers = $distanceService->attachToWorkers($workers, $requesterLocation, $sort === 'nearest');
        $selectableLocations = $distanceService->selectableLocations();

        return view('product.provinsi', compact(
            'workers',
            'provinsiName',
            'slug',
            'jabodetabekAreas',
            'matchedAreaKey',
            'matchedSubKey',
            'requesterLocation',
            'sort',
            'selectableLocations',
            'bookingSearch'
        ));
    }

    /**
     * Tampilkan Detail Spesifik Pekerja
     */
    public function show(Request $request, LocationDistanceService $distanceService, WorkerAvailabilityService $availabilityService, $id)
    {
        $worker = Worker::findOrFail($id);

        $prices = PriceWorker::where('worker_id', $id)->get();
        $firstPriceRow = $prices->first();
        $defaultPrice = $firstPriceRow ? $firstPriceRow->harga : 0;

        $reviews = Rating::with('user')->where('worker_id', $id)->latest()->get();
        $avgRating = $reviews->avg('rating') ? round($reviews->avg('rating'), 1) : 0;

        $buyer = Auth::guard('web')->user() ?? Auth::user();
        $adminContact = \App\Models\Admin::where('status', 'AKTIF')->first() ?? \App\Models\Admin::first();

        $requesterLocation = $distanceService->resolveRequesterLocation($request);
        $distanceInfo = $distanceService->calculateForWorker($worker, $requesterLocation);
        $selectableLocations = $distanceService->selectableLocations();

        // Pre-fill tanggal & durasi dari pencarian + cek ketersediaan real-time
        $bookingSearch = $availabilityService->resolveBookingSearch($request);
        $availabilityStatus = null;
        if ($bookingSearch['is_date_selected']) {
            $availabilityStatus = $availabilityService->isWorkerAvailable(
                (int) $worker->id,
                $bookingSearch['tanggal_mulai'],
                $bookingSearch['tanggal_selesai'],
                $bookingSearch['tipe_pekerjaan']
            );
        }
        $bookedDates = $availabilityService->getBookedDatesForWorker((int) $worker->id);

        return view('product.detail', compact(
            'worker',
            'prices',
            'firstPriceRow',
            'defaultPrice',
            'reviews',
            'avgRating',
            'buyer',
            'adminContact',
            'requesterLocation',
            'distanceInfo',
            'selectableLocations',
            'bookingSearch',
            'availabilityStatus',
            'bookedDates'
        ));
    }

    /**
     * Tampilkan Form Pendaftaran Seller / Pekerja
     */
    public function showRegisterSeller()
    {
        $provinces = Province::with('regencies')->orderBy('name')->get();
        $jabodetabekForm = self::jabodetabekFormHierarchy();
        $kecamatansByRegency = self::jabodetabekKecamatansByRegency();
        return view('auth.register_seller', compact('provinces', 'jabodetabekForm', 'kecamatansByRegency'));
    }

    /**
     * Helper Function untuk generate nama file dengan format: Fullname_Jenis_Sequence.ext
     */
    private function generateCustomFilename($file, $fullname, $jenis, $folder)
    {
        $cleanName = Str::slug($fullname, '_');
        $extension = $file->getClientOriginalExtension();

        $existingFiles = Storage::disk('public')->files($folder);
        $pattern = strtolower("{$cleanName}_{$jenis}_");

        $count = 0;
        foreach ($existingFiles as $existingFile) {
            $filenameOnly = strtolower(basename($existingFile));
            if (Str::startsWith($filenameOnly, $pattern)) {
                $count++;
            }
        }

        $nextSequence = str_pad($count + 1, 3, '0', STR_PAD_LEFT);
        $newFilename = "{$cleanName}_{$jenis}_{$nextSequence}.{$extension}";

        return $file->storeAs($folder, $newFilename, 'public');
    }

    /**
     * Proses Simpan Pendaftaran Seller + Custom Naming Foto, SKCK, Validasi Syarat & Ketentuan & Auto Insert price_worker
     */
    public function storeSeller(Request $request)
    {
        $validated = $request->validate([
            'fullname'         => 'required|string|max:255',
            'email'            => 'required|string|email|max:255|unique:workers',
            'password'         => 'required|string|min:6',
            'nik'                        => 'required|string|max:16',
            'phone_number'               => 'required|string|max:30',
            'emergency_contact_name'     => 'required|string|max:150',
            'emergency_contact_relation' => ['required', 'string', Rule::in(Worker::EMERGENCY_CONTACT_RELATIONS)],
            'emergency_contact_phone'    => [
                'required',
                'string',
                'max:30',
                Worker::emergencyPhoneRule($request->input('phone_number')),
            ],
            'sex'                        => 'required|string|in:Female,Male',
            'provinsi'         => 'required|string|max:120',
            'kabupaten'        => 'required|string|max:120',
            'kecamatan'        => 'required|string|max:120',
            'alamat_lengkap'   => 'required|string',
            'tipe_pekerjaan'   => 'required|array',
            'tipe_pekerjaan.*' => 'string|in:Harian,Mingguan',
            'foto'             => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'skck'             => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'terms'            => 'accepted',
        ], [
            'provinsi.required'                   => 'Provinsi penugasan wajib dipilih.',
            'kabupaten.required'                  => 'Kota / Kabupaten penugasan wajib dipilih.',
            'kecamatan.required'                  => 'Kecamatan domisili wajib dipilih.',
            'emergency_contact_name.required'     => 'Nama kontak darurat wajib diisi untuk keamanan verifikasi mitra.',
            'emergency_contact_relation.required' => 'Hubungan kontak darurat wajib dipilih.',
            'emergency_contact_phone.required'    => 'Nomor HP / WhatsApp darurat wajib diisi.',
            'terms.accepted'                      => 'Anda wajib membaca dan menyetujui seluruh Syarat & Ketentuan Kemitraan Mitra ART untuk dapat mendaftar.',
            'terms.required'                      => 'Anda wajib menyetujui Syarat & Ketentuan Kemitraan untuk melanjutkan pendaftaran.',
        ]);

        $birthDate = null;
        if ($request->birth_year && $request->birth_month && $request->birth_day) {
            $birthDate = "{$request->birth_year}-{$request->birth_month}-{$request->birth_day}";
        }

        $fullname = $validated['fullname'];

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $this->generateCustomFilename($request->file('foto'), $fullname, 'Foto', 'uploads/foto');
        }

        $skckPath = null;
        if ($request->hasFile('skck')) {
            $skckPath = $this->generateCustomFilename($request->file('skck'), $fullname, 'SKCK', 'uploads/skck');
        }

        $stringTipePekerjaan = implode(', ', $validated['tipe_pekerjaan']);

        $payload = [
            'fullname'       => $fullname,
            'email'          => $validated['email'],
            'password'       => Hash::make($validated['password']),
            'nik'                        => $validated['nik'],
            'phone_number'               => $validated['phone_number'],
            'emergency_contact_name'     => trim($validated['emergency_contact_name']),
            'emergency_contact_relation' => $validated['emergency_contact_relation'],
            'emergency_contact_phone'    => trim($validated['emergency_contact_phone']),
            'sex'                        => $validated['sex'],
            'birth_date'     => $birthDate,
            'provinsi'       => $validated['provinsi'],
            'kabupaten'      => $validated['kabupaten'],
            'alamat_lengkap' => $validated['alamat_lengkap'],
            'foto_path'      => $fotoPath,
            'ktp_path'       => null,
            'skck_path'      => $skckPath,
            'tipe_pekerjaan' => $stringTipePekerjaan,
            'status_data'    => 'belum terverifikasi',
            'status_worker'  => 'AKTIF',
        ];

        if (self::hasKecamatanColumn()) {
            $payload['kecamatan'] = $validated['kecamatan'] ?? null;
        }

        DB::transaction(function () use ($payload, $validated) {
            $worker = Worker::create($payload);

            foreach ($validated['tipe_pekerjaan'] as $tipe) {
                $tipeTrimmed = trim($tipe);
                $defaultRate = (stripos($tipeTrimmed, 'mingguan') !== false) ? 750000 : 120000;

                PriceWorker::create([
                    'worker_id'      => $worker->id,
                    'tipe_pekerjaan' => $tipeTrimmed,
                    'harga'          => $defaultRate,
                ]);
            }
        });

        return redirect()->route('product')->with('success', 'Pendaftaran Mitra ART berhasil! Tim kami akan melakukan verifikasi berkas dalam 1x24 jam.');
    }
}
