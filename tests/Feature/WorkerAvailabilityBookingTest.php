<?php

namespace Tests\Feature;

use App\Models\PriceWorker;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Worker;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Support\Facades\Hash;
use Tests\Concerns\CreatesTestSchema;

require_once __DIR__ . '/../Concerns/CreatesTestSchema.php';

class WorkerAvailabilityBookingTest extends TestCase
{
    use CreatesTestSchema;

    protected function setUp(): void
    {
        parent::setUp();

        $this->setUpTestSchema(true);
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
            'harga' => 130000,
        ]);

        return $worker;
    }

    private function seedCustomer(): User
    {
        return User::create([
            'name' => 'Majikan Test',
            'email' => 'majikan_avail@test.local',
            'password' => Hash::make('secret123'),
            'provinsi' => 'DKI Jakarta',
            'kabupaten' => 'Jakarta Selatan',
            'alamat_lengkap' => 'Jl. Kemang No. 1',
        ]);
    }

    public function test_product_index_requires_date_and_location_before_showing_workers(): void
    {
        $this->seedWorker('ART Siap Kerja', 'siap@test.local', 'DKI Jakarta', 'Jakarta Selatan', 'Kebayoran Baru');

        $response = $this->get('/product');

        $response->assertStatus(200);
        $response->assertSee('Pilih Tanggal Kerja');
        $response->assertDontSee('ART Siap Kerja');
    }

    public function test_hides_unavailable_workers_and_sorts_available_workers_by_nearest_distance(): void
    {
        $customer = $this->seedCustomer();
        $targetDate = Carbon::today()->addDays(5)->format('Y-m-d');

        // ART A: Jakarta Selatan, SUDAH dibooking & dikonfirmasi (konfirmasi = Yes) -> HARUS DISEMBUNYIKAN
        $artA = $this->seedWorker('ART Sibuk Diterima', 'arta@test.local', 'DKI Jakarta', 'Jakarta Selatan', 'Kebayoran Baru');
        Transaction::create([
            'id_transaksi' => 'TRX-BUSY-A',
            'tanggal_transaksi' => Carbon::today()->format('Y-m-d'),
            'user_id' => $customer->id,
            'worker_id' => $artA->id,
            'tipe_pekerjaan' => 'Harian',
            'jumlah_qty' => 1,
            'date_from' => $targetDate,
            'date_to' => $targetDate,
            'tanggal_kerja' => $targetDate,
            'konfirmasi' => 'Yes',
            'status_bekerja' => 'Menunggu',
            'status_pembayaran' => 'Sudah Bayar',
            'status_dana_terkirim' => 'Belum',
        ]);

        // ART B: Jakarta Timur, SUDAH dibayar & menunggu konfirmasi (konfirmasi = No) -> HARUS DISEMBUNYIKAN
        $artB = $this->seedWorker('ART Sibuk Menunggu', 'artb@test.local', 'DKI Jakarta', 'Jakarta Timur', 'Duren Sawit');
        Transaction::create([
            'id_transaksi' => 'TRX-BUSY-B',
            'tanggal_transaksi' => Carbon::today()->format('Y-m-d'),
            'user_id' => $customer->id,
            'worker_id' => $artB->id,
            'tipe_pekerjaan' => 'Harian',
            'jumlah_qty' => 1,
            'date_from' => $targetDate,
            'date_to' => $targetDate,
            'tanggal_kerja' => $targetDate,
            'konfirmasi' => 'No',
            'status_pembayaran' => 'Sudah Bayar',
            'status_dana_terkirim' => 'Belum',
        ]);

        // ART C: Depok, tersedia -> TAMPIL (urutan ke-2 karena lebih jauh dari Jakarta Selatan)
        $this->seedWorker('ART Depok Tersedia', 'artc@test.local', 'Jawa Barat', 'Kota Depok', 'Beji');

        // ART D: Jakarta Selatan, hanya punya order DIBATALKAN di tanggal tsb -> TAMPIL & urutan ke-1 (terdekat!)
        $artD = $this->seedWorker('ART Jaksel Tersedia', 'artd@test.local', 'DKI Jakarta', 'Jakarta Selatan', 'Cilandak');
        Transaction::create([
            'id_transaksi' => 'TRX-CANCEL-D',
            'tanggal_transaksi' => Carbon::today()->format('Y-m-d'),
            'user_id' => $customer->id,
            'worker_id' => $artD->id,
            'tipe_pekerjaan' => 'Harian',
            'jumlah_qty' => 1,
            'date_from' => $targetDate,
            'date_to' => $targetDate,
            'tanggal_kerja' => $targetDate,
            'konfirmasi' => 'No',
            'status_bekerja' => 'Dibatalkan',
            'status_pembayaran' => 'Batal',
            'status_dana_terkirim' => 'Refund ke Saldo',
            'alasan_cancel' => 'Dibatalkan',
        ]);

        $response = $this->get("/product?tanggal_mulai={$targetDate}&tipe_pekerjaan=Harian&jumlah_qty=1&origin=Jakarta+Selatan");

        $response->assertStatus(200);
        $response->assertDontSee('ART Sibuk Diterima');
        $response->assertDontSee('ART Sibuk Menunggu');
        $response->assertSee('ART Jaksel Tersedia');
        $response->assertSee('ART Depok Tersedia');

        $html = $response->getContent();
        $this->assertLessThan(
            strpos($html, 'ART Depok Tersedia'),
            strpos($html, 'ART Jaksel Tersedia'),
            'ART Jaksel (lebih dekat) harus muncul sebelum ART Depok'
        );
    }

    public function test_multiday_overlap_hides_worker_and_backend_blocks_double_booking(): void
    {
        $customer = $this->seedCustomer();
        $day1 = Carbon::today()->addDays(10)->format('Y-m-d');
        $day3 = Carbon::today()->addDays(12)->format('Y-m-d');
        $day4 = Carbon::today()->addDays(13)->format('Y-m-d');

        $worker = $this->seedWorker('ART Multi Hari', 'multi@test.local', 'DKI Jakarta', 'Jakarta Selatan', 'Tebet');

        // Sudah ada jadwal di day3
        Transaction::create([
            'id_transaksi' => 'TRX-DAY3',
            'tanggal_transaksi' => Carbon::today()->format('Y-m-d'),
            'user_id' => $customer->id,
            'worker_id' => $worker->id,
            'tipe_pekerjaan' => 'Harian',
            'jumlah_qty' => 1,
            'date_from' => $day3,
            'date_to' => $day3,
            'tanggal_kerja' => $day3,
            'konfirmasi' => 'Yes',
            'status_bekerja' => 'Menunggu',
            'status_pembayaran' => 'Sudah Bayar',
            'status_dana_terkirim' => 'Belum',
        ]);

        // Cari 3 hari mulai day1 (day1..day3 -> overlap day3) -> TIDAK MUNCUL
        $this->get("/product?tanggal_mulai={$day1}&tipe_pekerjaan=Harian&jumlah_qty=3&origin=Jakarta+Selatan")
            ->assertStatus(200)
            ->assertDontSee('ART Multi Hari');

        // Cari 1 hari pada day4 (tidak overlap) -> MUNCUL
        $this->get("/product?tanggal_mulai={$day4}&tipe_pekerjaan=Harian&jumlah_qty=1&origin=Jakarta+Selatan")
            ->assertStatus(200)
            ->assertSee('ART Multi Hari');

        // Detail page auto-prefill tanggal yang dipilih
        $this->get("/product/worker/{$worker->id}?tanggal_mulai={$day4}&tipe_pekerjaan=Harian&jumlah_qty=2")
            ->assertStatus(200)
            ->assertSee($day4);

        // Backend storeOrder MENOLAK double booking pada rentang day1..day3
        $beforeCount = Transaction::count();
        $this->actingAs($customer, 'web')
            ->post("/order/{$worker->id}", [
                'tipe_pekerjaan' => 'Harian',
                'jumlah_qty' => 3,
                'tanggal_mulai' => $day1,
                'no_hp' => '081234567890',
                'provinsi' => 'DKI Jakarta',
                'kabupaten' => 'Jakarta Selatan',
                'alamat_pemesan' => 'Jl. Kemang No. 1',
            ])
            ->assertSessionHas('error');

        $this->assertEquals($beforeCount, Transaction::count(), 'Double-booking tidak boleh membuat baris transaksi baru');
    }
}
