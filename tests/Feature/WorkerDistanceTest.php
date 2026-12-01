<?php

namespace Tests\Feature;

use App\Models\PriceWorker;
use App\Models\User;
use App\Models\Worker;
use App\Services\LocationDistanceService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class WorkerDistanceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        foreach ([
            'database/migrations/0001_01_01_000000_create_users_table.php',
            'database/migrations/2026_10_17_075708_create_workers_table.php',
            'database/migrations/2026_11_02_000001_create_admins_table.php',
            'database/migrations/2026_11_29_000001_add_kecamatan_to_workers_table.php',
        ] as $migrationPath) {
            Artisan::call('migrate', ['--path' => $migrationPath]);
        }

        if (!Schema::hasTable('price_worker')) {
            Schema::create('price_worker', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('worker_id');
                $table->string('tipe_pekerjaan')->default('Harian');
                $table->integer('harga')->default(0);
            });
        }

        if (!Schema::hasTable('ratings')) {
            Schema::create('ratings', function (Blueprint $table) {
                $table->id();
                $table->string('id_transaksi')->nullable();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->unsignedBigInteger('worker_id');
                $table->unsignedTinyInteger('rating')->default(5);
                $table->text('review')->nullable();
                $table->timestamps();
            });
        }
    }

    private function seedWorker(string $name, string $email, string $provinsi, string $kabupaten, ?string $kecamatan = null): Worker
    {
        $worker = Worker::create([
            'fullname' => $name,
            'email' => $email,
            'password' => Hash::make('secret123'),
            'nik' => '3174010101900001',
            'phone_number' => '081234567890',
            'sex' => 'Female',
            'provinsi' => $provinsi,
            'kabupaten' => $kabupaten,
            'kecamatan' => $kecamatan,
            'alamat_lengkap' => "Jl. Contoh {$kabupaten}",
            'tipe_pekerjaan' => 'Harian',
            'status_data' => 'sudah terverifikasi',
            'status_worker' => 'AKTIF',
        ]);

        PriceWorker::create([
            'worker_id' => $worker->id,
            'tipe_pekerjaan' => 'Harian',
            'harga' => 120000,
        ]);

        return $worker;
    }

    public function test_distance_service_calculates_accurate_relative_distances_and_eta(): void
    {
        $service = new LocationDistanceService();

        $requester = [
            'lat' => -6.2435, // Kebayoran Baru, Jakarta Selatan
            'lng' => 106.8007,
            'label' => 'Kebayoran Baru',
            'source' => 'gps',
        ];

        $nearWorker = (object) ['provinsi' => 'DKI Jakarta', 'kabupaten' => 'Jakarta Selatan', 'kecamatan' => 'Kebayoran Baru'];
        $midWorker = (object) ['provinsi' => 'Jawa Barat', 'kabupaten' => 'Kota Depok', 'kecamatan' => 'Beji'];
        $farWorker = (object) ['provinsi' => 'Jawa Tengah', 'kabupaten' => 'Semarang', 'kecamatan' => null];

        $near = $service->calculateForWorker($nearWorker, $requester);
        $mid = $service->calculateForWorker($midWorker, $requester);
        $far = $service->calculateForWorker($farWorker, $requester);

        $this->assertNotNull($near);
        $this->assertNotNull($mid);
        $this->assertNotNull($far);

        $this->assertTrue($near['is_same_area']);
        $this->assertSame('very_near', $near['tier']);
        $this->assertLessThan($mid['distance_km'], $near['distance_km']);
        $this->assertLessThan($far['distance_km'], $mid['distance_km']);
        $this->assertLessThan($far['eta_minutes'], $mid['eta_minutes']);
        $this->assertStringContainsString('https://www.google.com/maps/dir/', $mid['google_maps_url']);
    }

    public function test_product_index_sorts_workers_by_nearest_using_gps_coordinates(): void
    {
        $this->seedWorker('ART Semarang Jauh', 'semarang@test.local', 'Jawa Tengah', 'Semarang');
        $this->seedWorker('ART Depok Tengah', 'depok@test.local', 'Jawa Barat', 'Kota Depok', 'Beji');
        $this->seedWorker('ART Jaksel Dekat', 'jaksel@test.local', 'DKI Jakarta', 'Jakarta Selatan', 'Kebayoran Baru');

        // GPS di Kebayoran Baru (-6.2435, 106.8007) + tanggal kerja dipilih
        $targetDate = now()->addDays(2)->format('Y-m-d');
        $response = $this->get("/product?tanggal_mulai={$targetDate}&tipe_pekerjaan=Harian&jumlah_qty=1&lat=-6.2435&lng=106.8007&sort=nearest");

        $response->assertStatus(200);
        $response->assertSee('ART Jaksel Dekat');
        $response->assertSee('Tercepat');
        $response->assertSee('mnt');

        $html = $response->getContent();
        $posJaksel = strpos($html, 'ART Jaksel Dekat');
        $posDepok = strpos($html, 'ART Depok Tengah');
        $posSemarang = strpos($html, 'ART Semarang Jauh');

        $this->assertNotFalse($posJaksel);
        $this->assertNotFalse($posDepok);
        $this->assertNotFalse($posSemarang);
        $this->assertLessThan($posDepok, $posJaksel, 'ART Jaksel harus tampil sebelum ART Depok');
        $this->assertLessThan($posSemarang, $posDepok, 'ART Depok harus tampil sebelum ART Semarang');
    }

    public function test_product_index_and_provinsi_support_manual_origin_selection(): void
    {
        $this->seedWorker('ART Jakarta Timur', 'jaktim@test.local', 'DKI Jakarta', 'Jakarta Timur', 'Duren Sawit');
        $this->seedWorker('ART Depok Beji', 'beji@test.local', 'Jawa Barat', 'Kota Depok', 'Beji');

        $targetDate = now()->addDays(2)->format('Y-m-d');
        $response = $this->get("/product?tanggal_mulai={$targetDate}&tipe_pekerjaan=Harian&jumlah_qty=1&origin=Kota+Depok&sort=nearest");

        $response->assertStatus(200);
        $response->assertSee('Kota Depok');
        $html = $response->getContent();
        $this->assertLessThan(strpos($html, 'ART Jakarta Timur'), strpos($html, 'ART Depok Beji'));

        $provResponse = $this->get('/product/provinsi/jakarta?origin=Jakarta+Timur&sort=nearest');
        $provResponse->assertStatus(200);
        $provResponse->assertSee('ART Jakarta Timur');
        $provResponse->assertSee('km');
    }

    public function test_logged_in_customer_sees_automatic_distance_and_maps_route_on_worker_detail(): void
    {
        $worker = $this->seedWorker('ART Duren Sawit', 'durensawit@test.local', 'DKI Jakarta', 'Jakarta Timur', 'Duren Sawit');

        $user = User::create([
            'name' => 'Budi Majikan',
            'email' => 'majikan@test.local',
            'password' => Hash::make('secret123'),
            'provinsi' => 'DKI Jakarta',
            'kabupaten' => 'Jakarta Selatan',
            'alamat_lengkap' => 'Jl. Kemang Raya No. 10',
        ]);

        $response = $this->actingAs($user, 'web')->get("/product/worker/{$worker->id}");

        $response->assertStatus(200);
        $response->assertSee('Estimasi Jarak &amp; Waktu Tempuh', false);
        $response->assertSee('Jakarta Selatan, DKI Jakarta');
        $response->assertSee('Lihat Rute di Google Maps');
        $response->assertSee('https://www.google.com/maps/dir/');
    }
}
