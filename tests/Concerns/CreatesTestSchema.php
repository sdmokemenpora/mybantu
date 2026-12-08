<?php

namespace Tests\Concerns;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

trait CreatesTestSchema
{
    /**
     * Membuat tabel inti & SOP untuk pengujian terisolasi pada SQLite :memory:
     * tanpa bergantung pada file migrasi di database/migrations/.
     */
    protected function setUpTestSchema(bool $withTransactionsAndSop = true): void
    {
        if (!Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->decimal('saldo', 14, 2)->default(0);
                $table->timestamp('email_verified_at')->nullable();
                $table->string('password');
                $table->string('nik', 16)->nullable();
                $table->string('phone_number')->nullable();
                $table->string('sex')->nullable();
                $table->date('birth_date')->nullable();
                $table->string('provinsi')->nullable();
                $table->string('kabupaten')->nullable();
                $table->text('alamat_lengkap')->nullable();
                $table->string('foto_path')->nullable();
                $table->rememberToken();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('workers')) {
            Schema::create('workers', function (Blueprint $table) {
                $table->id();
                $table->string('fullname');
                $table->string('email')->unique();
                $table->string('password');
                $table->string('nik', 16);
                $table->string('phone_number');
                $table->string('emergency_contact_name', 150)->nullable();
                $table->string('emergency_contact_relation', 60)->nullable();
                $table->string('emergency_contact_phone', 30)->nullable();
                $table->timestamp('emergency_contact_verified_at')->nullable();
                $table->unsignedBigInteger('emergency_contact_verified_by')->nullable();
                $table->string('sex')->nullable();
                $table->date('birth_date')->nullable();
                $table->string('provinsi');
                $table->string('kabupaten');
                $table->string('kecamatan', 120)->nullable();
                $table->text('alamat_lengkap');
                $table->string('foto_path')->nullable();
                $table->string('ktp_path')->nullable();
                $table->string('skck_path')->nullable();
                $table->string('tipe_pekerjaan')->nullable();
                $table->text('description')->nullable();
                $table->string('status_data')->default('belum terverifikasi');
                $table->string('status_worker')->default('AKTIF');
                $table->string('sop_level', 20)->default('Baru');
                $table->decimal('sop_compliance_score', 5, 2)->default(0);
                $table->boolean('sop_onboarding_passed')->default(false);
                $table->timestamp('code_of_ethics_signed_at')->nullable();
                $table->timestamp('suspended_until')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('admins')) {
            Schema::create('admins', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->string('password');
                $table->string('phone_number')->nullable();
                $table->string('role')->default('Super Admin');
                $table->string('status')->default('AKTIF');
                $table->rememberToken();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('security_logs')) {
            Schema::create('security_logs', function (Blueprint $table) {
                $table->id();
                $table->string('event_type', 40)->index();
                $table->string('endpoint', 100);
                $table->string('guard', 30)->default('web');
                $table->string('email')->nullable()->index();
                $table->string('ip_address', 45)->index();
                $table->text('user_agent')->nullable();
                $table->string('reason')->nullable();
                $table->unsignedInteger('attempts_in_window')->default(1);
                $table->timestamp('created_at')->useCurrent()->index();

                $table->index(['ip_address', 'created_at']);
                $table->index(['email', 'created_at']);
            });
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

        if (!Schema::hasTable('provinces')) {
            Schema::create('provinces', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('regencies')) {
            Schema::create('regencies', function (Blueprint $table) {
                $table->id();
                $table->foreignId('province_id')->constrained('provinces')->cascadeOnDelete();
                $table->string('name');
                $table->timestamps();
            });
        }

        if (!$withTransactionsAndSop) {
            return;
        }

        if (!Schema::hasTable('transactions')) {
            Schema::create('transactions', function (Blueprint $table) {
                $table->id();
                $table->string('id_transaksi');
                $table->date('tanggal_transaksi');
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('worker_id')->constrained('workers')->onDelete('cascade');
                $table->string('tipe_pekerjaan');
                $table->integer('jumlah_qty');
                $table->date('date_from')->nullable();
                $table->date('date_to')->nullable();
                $table->string('no_hp')->nullable();
                $table->text('alamat_pemesan')->nullable();
                $table->string('kabupaten')->nullable();
                $table->string('provinsi')->nullable();
                $table->date('tanggal_kerja');
                $table->string('konfirmasi', 20)->default('No');
                $table->string('status_bekerja')->nullable();
                $table->string('status_selesai')->nullable();
                $table->string('status_pembayaran')->default('Belum Bayar');
                $table->string('snap_token', 255)->nullable();
                $table->string('payment_type', 50)->nullable();
                $table->string('status_dana_terkirim')->default('Belum');
                $table->string('alasan_cancel', 255)->nullable();
                $table->string('bank_tujuan', 50)->nullable();
                $table->string('no_rekening', 50)->nullable();
                $table->string('nama_rekening', 100)->nullable();
                $table->decimal('fee_platform', 15, 2)->default(0);
                $table->decimal('nominal_cair', 15, 2)->default(0);
                $table->timestamp('waktu_cair')->nullable();
                $table->integer('rating')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('sop_sessions')) {
            Schema::create('sop_sessions', function (Blueprint $table) {
                $table->id();
                $table->string('id_transaksi', 64)->index();
                $table->date('work_date')->index();
                $table->unsignedBigInteger('user_id')->index();
                $table->unsignedBigInteger('worker_id')->index();
                $table->string('service_type', 60)->default('Harian');
                $table->boolean('allow_area_photo')->default(true);
                $table->boolean('allow_valuables_photo')->default(false);
                $table->text('special_requests')->nullable();
                $table->timestamp('checked_in_at')->nullable();
                $table->decimal('checkin_lat', 10, 7)->nullable();
                $table->decimal('checkin_lng', 10, 7)->nullable();
                $table->decimal('checkin_distance_km', 6, 2)->nullable();
                $table->timestamp('checked_out_at')->nullable();
                $table->decimal('checkout_lat', 10, 7)->nullable();
                $table->decimal('checkout_lng', 10, 7)->nullable();
                $table->string('status', 32)->default('pending')->index();
                $table->timestamp('confirmation_deadline_at')->nullable();
                $table->timestamp('confirmed_at')->nullable();
                $table->string('confirmed_by', 20)->nullable();
                $table->boolean('customer_notified_started')->default(false);
                $table->boolean('customer_notified_finished')->default(false);
                $table->timestamps();

                $table->unique(['id_transaksi', 'work_date']);
            });
        }

        if (!Schema::hasTable('sop_evidences')) {
            Schema::create('sop_evidences', function (Blueprint $table) {
                $table->id();
                $table->foreignId('sop_session_id')->constrained('sop_sessions')->cascadeOnDelete();
                $table->string('phase', 20)->index();
                $table->string('area_key', 40);
                $table->string('area_label', 80);
                $table->string('media_type', 16)->default('photo');
                $table->string('file_path');
                $table->unsignedTinyInteger('duration_seconds')->nullable();
                $table->string('capture_source', 24)->default('camera_live');
                $table->timestamp('captured_at');
                $table->decimal('latitude', 10, 7)->nullable();
                $table->decimal('longitude', 10, 7)->nullable();
                $table->string('sha256_hash', 64)->nullable();
                $table->string('note', 255)->nullable();
                $table->timestamp('expires_at')->nullable()->index();
                $table->timestamp('purged_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('sop_templates')) {
            Schema::create('sop_templates', function (Blueprint $table) {
                $table->id();
                $table->string('service_type', 60)->index();
                $table->string('area_key', 40);
                $table->string('title', 160);
                $table->boolean('is_required')->default(true);
                $table->unsignedSmallInteger('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('sop_checklist_items')) {
            Schema::create('sop_checklist_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('sop_session_id')->constrained('sop_sessions')->cascadeOnDelete();
                $table->string('area_key', 40);
                $table->string('title', 200);
                $table->boolean('is_custom_request')->default(false);
                $table->boolean('is_required')->default(true);
                $table->boolean('is_checked')->default(false);
                $table->timestamp('checked_at')->nullable();
                $table->unsignedSmallInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('sop_rework_requests')) {
            Schema::create('sop_rework_requests', function (Blueprint $table) {
                $table->id();
                $table->foreignId('sop_session_id')->constrained('sop_sessions')->cascadeOnDelete();
                $table->foreignId('sop_checklist_item_id')->nullable()->constrained('sop_checklist_items')->nullOnDelete();
                $table->unsignedBigInteger('requested_by_user_id');
                $table->text('complaint_note');
                $table->string('status', 20)->default('open')->index();
                $table->foreignId('resolution_evidence_id')->nullable()->constrained('sop_evidences')->nullOnDelete();
                $table->timestamp('resolved_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('worker_sop_onboardings')) {
            Schema::create('worker_sop_onboardings', function (Blueprint $table) {
                $table->id();
                $table->foreignId('worker_id')->constrained('workers')->cascadeOnDelete();
                $table->unsignedTinyInteger('quiz_score')->default(0);
                $table->boolean('passed')->default(false);
                $table->json('quiz_answers')->nullable();
                $table->boolean('agreed_appearance_ethics')->default(false);
                $table->boolean('agreed_privacy_rules')->default(false);
                $table->boolean('agreed_safety_rules')->default(false);
                $table->string('signed_fullname', 150)->nullable();
                $table->string('signature_ip', 45)->nullable();
                $table->timestamp('signed_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('worker_sanctions')) {
            Schema::create('worker_sanctions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('worker_id')->constrained('workers')->cascadeOnDelete();
                $table->unsignedBigInteger('admin_id')->nullable();
                $table->string('level', 20)->index();
                $table->text('reason');
                $table->timestamp('expires_at')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('sop_audits')) {
            Schema::create('sop_audits', function (Blueprint $table) {
                $table->id();
                $table->foreignId('sop_session_id')->constrained('sop_sessions')->cascadeOnDelete();
                $table->unsignedBigInteger('admin_id');
                $table->string('result', 20)->index();
                $table->unsignedTinyInteger('photo_quality_score')->default(5);
                $table->unsignedTinyInteger('checklist_accuracy_score')->default(5);
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }
    }
}
