<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\PriceWorker;
use App\Models\Worker;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\CreatesTestSchema;

require_once __DIR__ . '/../Concerns/CreatesTestSchema.php';

class WorkerEmergencyContactTest extends TestCase
{
    use CreatesTestSchema;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->setUpTestSchema(false);
    }

    private function validRegistrationPayload(array $overrides = []): array
    {
        return array_merge([
            'fullname'                   => 'Sari Wulandari',
            'email'                      => 'sari.mitra@test.local',
            'password'                   => 'rahasia123',
            'nik'                        => '3174010101920002',
            'phone_number'               => '081234567890',
            'emergency_contact_name'     => 'Budi Santoso',
            'emergency_contact_relation' => 'Pasangan (Suami/Istri)',
            'emergency_contact_phone'    => '081398765432',
            'sex'                        => 'Female',
            'birth_day'                  => '15',
            'birth_month'                => '05',
            'birth_year'                 => '1994',
            'provinsi'                   => 'DKI Jakarta',
            'kabupaten'                  => 'Jakarta Selatan',
            'kecamatan'                  => 'Kebayoran Baru',
            'alamat_lengkap'             => 'Jl. Gandaria I No. 12',
            'tipe_pekerjaan'             => ['Harian'],
            'foto'                       => UploadedFile::fake()->image('sari.jpg', 400, 400),
            'terms'                      => '1',
        ], $overrides);
    }

    public function test_worker_registration_requires_valid_emergency_contact_different_from_primary_phone(): void
    {
        $this->get('/register_seller')
            ->assertStatus(200)
            ->assertSee('emergency_contact_name')
            ->assertSee('emergency_contact_relation')
            ->assertSee('emergency_contact_phone');

        // 1. Gagal jika kontak darurat kosong
        $missing = $this->post('/register_seller', $this->validRegistrationPayload([
            'emergency_contact_name'     => '',
            'emergency_contact_relation' => '',
            'emergency_contact_phone'    => '',
        ]));
        $missing->assertSessionHasErrors([
            'emergency_contact_name',
            'emergency_contact_relation',
            'emergency_contact_phone',
        ]);
        $this->assertEquals(0, Worker::count());

        // 2. Gagal jika nomor darurat sama dengan nomor utama (walau beda format 08 vs +628)
        $samePhone = $this->post('/register_seller', $this->validRegistrationPayload([
            'phone_number'            => '081234567890',
            'emergency_contact_phone' => '+62 812-3456-7890',
        ]));
        $samePhone->assertSessionHasErrors(['emergency_contact_phone']);
        $this->assertEquals(0, Worker::count());

        // 3. Berhasil jika valid dan berbeda dari nomor utama
        $success = $this->post('/register_seller', $this->validRegistrationPayload());
        $success->assertRedirect(route('product'));

        $worker = Worker::where('email', 'sari.mitra@test.local')->firstOrFail();
        $this->assertSame('Budi Santoso', $worker->emergency_contact_name);
        $this->assertSame('Pasangan (Suami/Istri)', $worker->emergency_contact_relation);
        $this->assertSame('081398765432', $worker->emergency_contact_phone);
        $this->assertNull($worker->emergency_contact_verified_at);
        $this->assertSame('belum terverifikasi', $worker->status_data);
    }

    public function test_admin_must_verify_emergency_contact_before_approving_worker_and_public_badge_respects_privacy(): void
    {
        $admin = Admin::create([
            'name'     => 'Admin Keamanan',
            'email'    => 'admin.sec@test.local',
            'password' => Hash::make('admin123'),
            'role'     => 'Super Admin',
            'status'   => 'AKTIF',
        ]);

        $worker = Worker::create([
            'fullname'                   => 'Dewi Lestari',
            'email'                      => 'dewi.mitra@test.local',
            'password'                   => Hash::make('secret123'),
            'nik'                        => '3174010101930003',
            'phone_number'               => '081200001111',
            'emergency_contact_name'     => 'Rahmat Hidayat',
            'emergency_contact_relation' => 'Saudara Kandung',
            'emergency_contact_phone'    => '085677778888',
            'sex'                        => 'Female',
            'provinsi'                   => 'DKI Jakarta',
            'kabupaten'                  => 'Jakarta Timur',
            'kecamatan'                  => 'Matraman',
            'alamat_lengkap'             => 'Jl. Matraman Raya No. 5',
            'tipe_pekerjaan'             => 'Harian',
            'status_data'                => 'belum terverifikasi',
            'status_worker'              => 'AKTIF',
        ]);

        PriceWorker::create([
            'worker_id'      => $worker->id,
            'tipe_pekerjaan' => 'Harian',
            'harga'          => 150000,
        ]);

        // 1. Admin tidak bisa menyetujui status akun sebelum kontak darurat diverifikasi
        $blockedApprove = $this->actingAs($admin, 'admin')
            ->post(route('admin.workers.updateVerification', $worker->id), [
                'status_data' => 'sudah terverifikasi',
            ]);
        $blockedApprove->assertSessionHas('error');
        $worker->refresh();
        $this->assertSame('belum terverifikasi', $worker->status_data);

        // 2. Halaman publik tidak menampilkan badge terverifikasi maupun nomor/nama keluarga
        $this->get(route('product.detail', $worker->id))
            ->assertStatus(200)
            ->assertDontSee('Kontak Darurat Terverifikasi')
            ->assertDontSee('085677778888')
            ->assertDontSee('Rahmat Hidayat');

        // 3. Admin memverifikasi kontak darurat terlebih dahulu
        $this->actingAs($admin, 'admin')
            ->post(route('admin.workers.verifyEmergency', $worker->id), ['action' => 'verify'])
            ->assertSessionHas('success');

        $worker->refresh();
        $this->assertNotNull($worker->emergency_contact_verified_at);
        $this->assertEquals($admin->id, $worker->emergency_contact_verified_by);

        // 4. Sekarang Admin bisa menyetujui verifikasi utama mitra
        $this->actingAs($admin, 'admin')
            ->post(route('admin.workers.updateVerification', $worker->id), [
                'status_data' => 'sudah terverifikasi',
            ])
            ->assertSessionHas('success');

        $worker->refresh();
        $this->assertSame('sudah terverifikasi', $worker->status_data);

        // 5. Halaman publik menampilkan badge terverifikasi tanpa membocorkan nomor/nama darurat
        $this->get(route('product.detail', $worker->id))
            ->assertStatus(200)
            ->assertSee('Kontak Darurat Terverifikasi')
            ->assertDontSee('085677778888')
            ->assertDontSee('Rahmat Hidayat');
    }

    public function test_worker_updating_emergency_contact_on_profile_resets_verification(): void
    {
        $admin = Admin::create([
            'name'     => 'Admin Verif',
            'email'    => 'admin.verif@test.local',
            'password' => Hash::make('admin123'),
            'role'     => 'Super Admin',
            'status'   => 'AKTIF',
        ]);

        $worker = Worker::create([
            'fullname'                      => 'Rina Marlina',
            'email'                         => 'rina.mitra@test.local',
            'password'                      => Hash::make('secret123'),
            'nik'                           => '3174010101950004',
            'phone_number'                  => '081211112222',
            'emergency_contact_name'        => 'Ibu Kartini',
            'emergency_contact_relation'    => 'Orang Tua',
            'emergency_contact_phone'       => '081344445555',
            'emergency_contact_verified_at' => now(),
            'emergency_contact_verified_by' => $admin->id,
            'sex'                           => 'Female',
            'provinsi'                      => 'DKI Jakarta',
            'kabupaten'                     => 'Jakarta Barat',
            'kecamatan'                     => 'Palmerah',
            'alamat_lengkap'                => 'Jl. Kemanggisan No. 8',
            'tipe_pekerjaan'                => 'Harian',
            'status_data'                   => 'sudah terverifikasi',
            'status_worker'                 => 'AKTIF',
        ]);

        PriceWorker::create([
            'worker_id'      => $worker->id,
            'tipe_pekerjaan' => 'Harian',
            'harga'          => 150000,
        ]);

        // 1. Update profil tanpa ubah kontak darurat -> status verifikasi tetap aman
        $this->actingAs($worker, 'worker')
            ->post(route('worker.profile.update'), [
                'email'                      => $worker->email,
                'phone_number'               => $worker->phone_number,
                'emergency_contact_name'     => 'Ibu Kartini',
                'emergency_contact_relation' => 'Orang Tua',
                'emergency_contact_phone'    => '081344445555',
                'provinsi'                   => 'DKI Jakarta',
                'kabupaten'                  => 'Jakarta Barat',
                'kecamatan'                  => 'Palmerah',
                'alamat_lengkap'             => 'Jl. Kemanggisan No. 8',
                'description'                => 'Berpengalaman 5 tahun merawat rumah tangga.',
                'tipe_pekerjaan'             => ['Harian'],
                'harga_harian'               => 160000,
            ])
            ->assertRedirect(route('worker.profile'));

        $worker->refresh();
        $this->assertNotNull($worker->emergency_contact_verified_at);

        // 2. Ubah nomor kontak darurat -> status verifikasi otomatis di-reset untuk dicek ulang Admin
        $this->actingAs($worker, 'worker')
            ->post(route('worker.profile.update'), [
                'email'                      => $worker->email,
                'phone_number'               => $worker->phone_number,
                'emergency_contact_name'     => 'Ibu Kartini',
                'emergency_contact_relation' => 'Orang Tua',
                'emergency_contact_phone'    => '081399990000',
                'provinsi'                   => 'DKI Jakarta',
                'kabupaten'                  => 'Jakarta Barat',
                'kecamatan'                  => 'Palmerah',
                'alamat_lengkap'             => 'Jl. Kemanggisan No. 8',
                'description'                => 'Berpengalaman 5 tahun merawat rumah tangga.',
                'tipe_pekerjaan'             => ['Harian'],
                'harga_harian'               => 160000,
            ])
            ->assertRedirect(route('worker.profile'))
            ->assertSessionHas('success');

        $worker->refresh();
        $this->assertSame('081399990000', $worker->emergency_contact_phone);
        $this->assertNull($worker->emergency_contact_verified_at);
        $this->assertNull($worker->emergency_contact_verified_by);
    }
}
