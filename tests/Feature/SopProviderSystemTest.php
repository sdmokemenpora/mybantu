<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\PriceWorker;
use App\Models\SopAudit;
use App\Models\SopChecklistItem;
use App\Models\SopEvidence;
use App\Models\SopReworkRequest;
use App\Models\SopSession;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Worker;
use App\Models\WorkerSanction;
use App\Services\SopWorkflowService;
use App\Services\WorkerSopLevelService;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class SopProviderSystemTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');

        foreach ([
            'database/migrations/0001_01_01_000000_create_users_table.php',
            'database/migrations/2026_10_17_075708_create_workers_table.php',
            'database/migrations/2026_10_19_103751_create_transactions_table.php',
            'database/migrations/2026_10_30_000001_add_fields_to_users_workers_transactions_tables.php',
            'database/migrations/2026_10_31_000002_add_payout_fields_to_transactions_table.php',
            'database/migrations/2026_11_02_000001_create_admins_table.php',
            'database/migrations/2026_11_10_000001_add_midtrans_fields_to_transactions_table.php',
            'database/migrations/2026_11_10_000002_add_saldo_to_users_table.php',
            'database/migrations/2026_11_10_000003_add_alasan_cancel_to_transactions_table.php',
            'database/migrations/2026_11_29_000001_add_kecamatan_to_workers_table.php',
            'database/migrations/2026_12_01_000001_create_sop_sessions_and_evidences_tables.php',
            'database/migrations/2026_12_01_000002_create_sop_checklists_and_reworks_tables.php',
            'database/migrations/2026_12_01_000003_create_sop_governance_tables.php',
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

    private function createCustomer(string $email = 'majikan@test.local'): User
    {
        return User::create([
            'name' => 'Ibu Sari',
            'email' => $email,
            'password' => Hash::make('secret123'),
            'provinsi' => 'DKI Jakarta',
            'kabupaten' => 'Jakarta Selatan',
            'alamat_lengkap' => 'Jl. Kemang No. 8',
        ]);
    }

    private function createWorker(string $email = 'art@test.local', bool $passedOnboarding = true): Worker
    {
        $worker = Worker::create([
            'fullname' => 'Siti Rahma',
            'email' => $email,
            'password' => Hash::make('secret123'),
            'nik' => '3174010101900002',
            'phone_number' => '081234567890',
            'sex' => 'Female',
            'provinsi' => 'DKI Jakarta',
            'kabupaten' => 'Jakarta Selatan',
            'kecamatan' => 'Kebayoran Baru',
            'alamat_lengkap' => 'Jl. Melawai No. 1',
            'tipe_pekerjaan' => 'Harian',
            'status_data' => 'sudah terverifikasi',
            'status_worker' => 'AKTIF',
            'sop_onboarding_passed' => $passedOnboarding,
            'code_of_ethics_signed_at' => $passedOnboarding ? Carbon::now() : null,
        ]);

        PriceWorker::create([
            'worker_id' => $worker->id,
            'tipe_pekerjaan' => 'Harian',
            'harga' => 150000,
        ]);

        return $worker;
    }

    private function createAdmin(): Admin
    {
        return Admin::create([
            'name' => 'Admin Audit',
            'email' => 'admin@test.local',
            'password' => Hash::make('admin123'),
            'role' => 'Super Admin',
            'status' => 'AKTIF',
        ]);
    }

    public function test_phase1_and_phase2_full_sop_lifecycle_escrow_gate_rework_and_privacy(): void
    {
        $customer = $this->createCustomer();
        $otherCustomer = $this->createCustomer('stranger@test.local');
        $worker = $this->createWorker();
        $admin = $this->createAdmin();

        // 1. Majikan membuat order dengan permintaan khusus + izin foto area & barang berharga
        $orderRes = $this->actingAs($customer, 'web')->post("/order/{$worker->id}", [
            'tipe_pekerjaan' => 'Harian',
            'jumlah_qty' => 1,
            'tanggal_mulai' => Carbon::today()->format('Y-m-d'),
            'no_hp' => '081234567890',
            'provinsi' => 'DKI Jakarta',
            'kabupaten' => 'Jakarta Selatan',
            'alamat_pemesan' => 'Jl. Kemang No. 8',
            'special_requests' => "Jangan sentuh ruang kerja\nKucing jangan dikeluarkan",
            'allow_area_photo' => 1,
            'allow_valuables_photo' => 1,
        ]);
        $orderRes->assertStatus(302);

        $trx = Transaction::firstOrFail();
        $session = SopSession::where('id_transaksi', $trx->id_transaksi)->firstOrFail();
        $this->assertTrue($session->allow_area_photo);
        $this->assertTrue($session->allow_valuables_photo);
        $this->assertEquals(2, $session->checklistItems()->where('is_custom_request', true)->count());

        // Simulasikan sudah dibayar & diterima ART
        Transaction::where('id_transaksi', $trx->id_transaksi)->update([
            'status_pembayaran' => 'Sudah Bayar',
            'konfirmasi' => 'Yes',
            'status_bekerja' => 'Menunggu',
        ]);

        // 2. ART Check-in GPS
        $this->actingAs($worker, 'worker')
            ->postJson("/worker/transaksi/{$trx->id_transaksi}/sop/checkin", [
                'sop_session_id' => $session->id,
                'latitude' => -6.2615,
                'longitude' => 106.8106,
            ])
            ->assertStatus(200)
            ->assertJson(['ok' => true]);

        $session->refresh();
        $this->assertNotNull($session->checked_in_at);
        $this->assertTrue($session->customer_notified_started);

        // 3. Tolak upload dari galeri (harus camera_live)
        $fakeImg = UploadedFile::fake()->image('before.jpg', 640, 480);
        $this->actingAs($worker, 'worker')
            ->postJson("/worker/transaksi/{$trx->id_transaksi}/sop/evidence", [
                'sop_session_id' => $session->id,
                'phase' => 'before',
                'area_key' => 'dapur',
                'media_type' => 'photo',
                'capture_source' => 'gallery',
                'media' => $fakeImg,
            ])
            ->assertStatus(422);

        // 4. Unggah foto Before untuk 4 area wajib + barang berharga via camera_live
        foreach (array_keys(SopWorkflowService::REQUIRED_AREAS) as $areaKey) {
            $this->actingAs($worker, 'worker')
                ->postJson("/worker/transaksi/{$trx->id_transaksi}/sop/evidence", [
                    'sop_session_id' => $session->id,
                    'phase' => 'before',
                    'area_key' => $areaKey,
                    'media_type' => 'photo',
                    'capture_source' => 'camera_live',
                    'latitude' => -6.2615,
                    'longitude' => 106.8106,
                    'media' => UploadedFile::fake()->image("{$areaKey}_before.jpg", 640, 480),
                ])
                ->assertStatus(200);
        }

        $this->actingAs($worker, 'worker')
            ->postJson("/worker/transaksi/{$trx->id_transaksi}/sop/evidence", [
                'sop_session_id' => $session->id,
                'phase' => 'valuables',
                'area_key' => 'barang_berharga',
                'media_type' => 'photo',
                'capture_source' => 'camera_live',
                'media' => UploadedFile::fake()->image('valuables.jpg', 640, 480),
            ])
            ->assertStatus(200);

        $firstEvidence = SopEvidence::firstOrFail();
        Storage::disk('local')->assertExists($firstEvidence->file_path);

        // 5. Uji Privasi: Majikan pemilik, ART pemilik, & Admin boleh akses; orang lain 403 & guest redirect login!
        $this->actingAs($customer, 'web')->get("/sop/evidence/{$firstEvidence->id}")->assertStatus(200);
        \Illuminate\Support\Facades\Auth::guard('web')->logout();

        $this->actingAs($worker, 'worker')->get("/sop/evidence/{$firstEvidence->id}")->assertStatus(200);
        \Illuminate\Support\Facades\Auth::guard('worker')->logout();

        $this->actingAs($admin, 'admin')->get("/sop/evidence/{$firstEvidence->id}")->assertStatus(200);
        \Illuminate\Support\Facades\Auth::guard('admin')->logout();

        // Guest tanpa login diarahkan ke login
        $this->get("/sop/evidence/{$firstEvidence->id}")->assertRedirect(route('login'));

        // Majikan lain yang bukan pemilik transaksi harus ditolak 403 Forbidden
        $this->actingAs($otherCustomer, 'web')->get("/sop/evidence/{$firstEvidence->id}")->assertStatus(403);
        \Illuminate\Support\Facades\Auth::guard('web')->logout();

        // 6. Check-out ditolak sebelum checklist & foto After selesai
        $this->actingAs($worker, 'worker')
            ->postJson("/worker/transaksi/{$trx->id_transaksi}/sop/checkout", [
                'sop_session_id' => $session->id,
            ])
            ->assertStatus(422);

        // Centang semua checklist wajib
        foreach ($session->checklistItems as $item) {
            $this->actingAs($worker, 'worker')
                ->postJson("/worker/transaksi/{$trx->id_transaksi}/sop/checklist", [
                    'sop_session_id' => $session->id,
                    'item_id' => $item->id,
                    'is_checked' => true,
                ])
                ->assertStatus(200);
        }

        // Unggah foto After untuk 4 area wajib
        foreach (array_keys(SopWorkflowService::REQUIRED_AREAS) as $areaKey) {
            $this->actingAs($worker, 'worker')
                ->postJson("/worker/transaksi/{$trx->id_transaksi}/sop/evidence", [
                    'sop_session_id' => $session->id,
                    'phase' => 'after',
                    'area_key' => $areaKey,
                    'media_type' => 'photo',
                    'capture_source' => 'camera_live',
                    'media' => UploadedFile::fake()->image("{$areaKey}_after.jpg", 640, 480),
                ])
                ->assertStatus(200);
        }

        // 7. Check-out berhasil -> status Menunggu Konfirmasi (Escrow masih terkunci!)
        $this->actingAs($worker, 'worker')
            ->postJson("/worker/transaksi/{$trx->id_transaksi}/sop/checkout", [
                'sop_session_id' => $session->id,
                'latitude' => -6.2615,
                'longitude' => 106.8106,
            ])
            ->assertStatus(200)
            ->assertJson(['ok' => true]);

        $session->refresh();
        $this->assertSame('awaiting_confirmation', $session->status);
        $this->assertNotNull($session->confirmation_deadline_at);

        // Pencairan dana DITOLAK sebelum Majikan konfirmasi
        $this->actingAs($worker, 'worker')
            ->post("/worker/transaksi/{$trx->id_transaksi}/cairkan", [
                'bank_tujuan' => 'BCA',
                'no_rekening' => '1234567890',
                'nama_rekening' => 'Siti Rahma',
            ])
            ->assertSessionHas('error');

        $this->assertNotEquals('Terkirim', Transaction::where('id_transaksi', $trx->id_transaksi)->first()->status_dana_terkirim);

        // 8. Majikan buka laporan SOP & klik "Ada yang Kurang" (Re-work)
        $this->actingAs($customer, 'web')
            ->get("/transaksi/{$trx->id_transaksi}/laporan-sop")
            ->assertStatus(200)
            ->assertSee('Laporan Bukti Kerja SOP');

        $targetItem = $session->checklistItems()->first();
        $this->actingAs($customer, 'web')
            ->post("/transaksi/{$trx->id_transaksi}/sop/rework", [
                'sop_session_id' => $session->id,
                'sop_checklist_item_id' => $targetItem->id,
                'complaint_note' => 'Kolong meja dapur masih ada debu halus',
            ])
            ->assertStatus(302);

        $session->refresh();
        $this->assertSame('rework_requested', $session->status);
        $rework = SopReworkRequest::firstOrFail();
        $this->assertSame('open', $rework->status);

        // 9. ART mengunggah foto bukti perbaikan (rework)
        $this->actingAs($worker, 'worker')
            ->postJson("/worker/transaksi/{$trx->id_transaksi}/sop/evidence", [
                'sop_session_id' => $session->id,
                'phase' => 'rework',
                'area_key' => 'rework',
                'media_type' => 'photo',
                'capture_source' => 'camera_live',
                'rework_id' => $rework->id,
                'media' => UploadedFile::fake()->image('rework_fix.jpg', 640, 480),
            ])
            ->assertStatus(200);

        $rework->refresh();
        $session->refresh();
        $this->assertSame('resolved', $rework->status);
        $this->assertSame('awaiting_confirmation', $session->status);

        // 10. Majikan konfirmasi selesai -> membuka kunci pencairan dana!
        $this->actingAs($customer, 'web')
            ->post("/transaksi/{$trx->id_transaksi}/sop/approve", [
                'sop_session_id' => $session->id,
            ])
            ->assertStatus(302);

        $this->assertSame('Selesai', Transaction::where('id_transaksi', $trx->id_transaksi)->first()->status_selesai);

        // ART sekarang berhasil mencairkan dana 85%
        $this->actingAs($worker, 'worker')
            ->post("/worker/transaksi/{$trx->id_transaksi}/cairkan", [
                'bank_tujuan' => 'BCA',
                'no_rekening' => '1234567890',
                'nama_rekening' => 'Siti Rahma',
            ])
            ->assertSessionHas('success');

        $this->assertSame('Terkirim', Transaction::where('id_transaksi', $trx->id_transaksi)->first()->status_dana_terkirim);

        // Riwayat laporan Majikan bisa diakses
        $this->actingAs($customer, 'web')
            ->get('/transaksi/riwayat-laporan')
            ->assertStatus(200)
            ->assertSee($trx->id_transaksi);
    }

    public function test_phase3_onboarding_gate_auto_approve_level_audit_sanctions_and_purge(): void
    {
        $customer = $this->createCustomer('majikan2@test.local');
        $worker = $this->createWorker('art_baru@test.local', false);
        $admin = $this->createAdmin();

        $trx = Transaction::create([
            'id_transaksi' => 'TRX-202612010001',
            'tanggal_transaksi' => Carbon::today()->format('Y-m-d'),
            'user_id' => $customer->id,
            'worker_id' => $worker->id,
            'tipe_pekerjaan' => 'Harian',
            'jumlah_qty' => 1,
            'date_from' => Carbon::today()->format('Y-m-d'),
            'date_to' => Carbon::today()->format('Y-m-d'),
            'tanggal_kerja' => Carbon::today()->format('Y-m-d'),
            'konfirmasi' => 'No',
            'status_pembayaran' => 'Sudah Bayar',
            'status_dana_terkirim' => 'Belum',
        ]);

        // 1. ART yang belum lulus onboarding ditolak saat konfirmasi_iya & diarahkan ke /worker/onboarding
        $this->actingAs($worker, 'worker')
            ->post("/worker/transaksi/{$trx->id_transaksi}/status", ['action' => 'konfirmasi_iya'])
            ->assertRedirect(route('worker.onboarding'));

        // 2. ART lulus kuis SOP (5/5 = 100) + tanda tangan kode etik digital
        $this->actingAs($worker, 'worker')
            ->post('/worker/onboarding', [
                'answers' => ['q1' => 'b', 'q2' => 'b', 'q3' => 'a', 'q4' => 'b', 'q5' => 'b'],
                'agreed_appearance_ethics' => 1,
                'agreed_privacy_rules' => 1,
                'agreed_safety_rules' => 1,
                'signed_fullname' => 'Siti Rahma',
            ])
            ->assertRedirect(route('worker.transaksi'));

        $worker->refresh();
        $this->assertTrue($worker->sop_onboarding_passed);
        $this->assertNotNull($worker->code_of_ethics_signed_at);

        // Sekarang konfirmasi_iya berhasil
        $this->actingAs($worker, 'worker')
            ->post("/worker/transaksi/{$trx->id_transaksi}/status", ['action' => 'konfirmasi_iya'])
            ->assertSessionHas('success');

        // 3. Uji Auto-Approve 24 Jam & Level ART (3 sesi patuh -> naik ke Terpercaya)
        for ($i = 1; $i <= 3; $i++) {
            $s = SopSession::create([
                'id_transaksi' => "TRX-AUTO-{$i}",
                'work_date' => Carbon::today()->subDays($i)->format('Y-m-d'),
                'user_id' => $customer->id,
                'worker_id' => $worker->id,
                'service_type' => 'Harian',
                'allow_area_photo' => true,
                'checked_in_at' => Carbon::now()->subHours(30),
                'checked_out_at' => Carbon::now()->subHours(26),
                'status' => 'awaiting_confirmation',
                'confirmation_deadline_at' => Carbon::now()->subHours(2),
            ]);

            $file = UploadedFile::fake()->image("e{$i}.jpg");
            $stored = Storage::disk('local')->putFile("sop_evidence/TRX-AUTO-{$i}", $file);
            SopEvidence::create([
                'sop_session_id' => $s->id,
                'phase' => 'before',
                'area_key' => 'dapur',
                'area_label' => 'Dapur',
                'media_type' => 'photo',
                'file_path' => $stored,
                'capture_source' => 'camera_live',
                'captured_at' => Carbon::now()->subDays(31),
                'expires_at' => Carbon::now()->subDay(), // kedaluwarsa > 30 hari
            ]);
            SopEvidence::create([
                'sop_session_id' => $s->id,
                'phase' => 'after',
                'area_key' => 'dapur',
                'area_label' => 'Dapur',
                'media_type' => 'photo',
                'file_path' => $stored,
                'capture_source' => 'camera_live',
                'captured_at' => Carbon::now()->subHours(26),
                'expires_at' => Carbon::now()->addDays(29),
            ]);
        }

        Artisan::call('sop:auto-approve');
        $this->assertEquals(3, SopSession::where('status', 'auto_approved')->count());

        $worker->refresh();
        $this->assertSame('Terpercaya', $worker->sop_level);

        // 4. Uji Auto-Purge Privasi 30 Hari -> file terhapus & route return 410 Gone
        $expiredEvidence = SopEvidence::where('expires_at', '<=', Carbon::now())->firstOrFail();
        Artisan::call('sop:purge-expired-evidence');
        $expiredEvidence->refresh();
        $this->assertNotNull($expiredEvidence->purged_at);
        $this->actingAs($admin, 'admin')->get("/sop/evidence/{$expiredEvidence->id}")->assertStatus(410);

        // 5. Uji Audit Acak Admin & Sanksi Bertingkat (Suspend & Blokir)
        $this->actingAs($admin, 'admin')
            ->get('/admin/sop-audits?random=1')
            ->assertStatus(200)
            ->assertSee('Panel Audit Acak');

        $targetSession = SopSession::firstOrFail();
        $this->actingAs($admin, 'admin')
            ->post("/admin/sop-audits/{$targetSession->id}/audit", [
                'result' => 'pass',
                'photo_quality_score' => 5,
                'checklist_accuracy_score' => 5,
                'notes' => 'Foto jelas & rapi',
            ])
            ->assertStatus(302);
        $this->assertEquals(1, SopAudit::count());

        $this->actingAs($admin, 'admin')
            ->post("/admin/sop-audits/worker/{$worker->id}/sanction", [
                'level' => 'blokir',
                'reason' => 'Pelanggaran berat privasi foto rumah pemesan',
            ])
            ->assertStatus(302);

        $worker->refresh();
        $this->assertSame('NONAKTIF', $worker->status_worker);
        $this->assertEquals(1, WorkerSanction::where('worker_id', $worker->id)->where('level', 'blokir')->count());
    }
}
