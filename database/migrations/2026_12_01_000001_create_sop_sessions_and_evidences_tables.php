<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('sop_sessions')) {
            Schema::create('sop_sessions', function (Blueprint $table) {
                $table->id();
                $table->string('id_transaksi', 64)->index();
                $table->date('work_date')->index();
                $table->unsignedBigInteger('user_id')->index();
                $table->unsignedBigInteger('worker_id')->index();
                $table->string('service_type', 60)->default('Harian');

                // Persetujuan Privasi & Permintaan Khusus
                $table->boolean('allow_area_photo')->default(true);
                $table->boolean('allow_valuables_photo')->default(false);
                $table->text('special_requests')->nullable();

                // Check-in & Check-out
                $table->timestamp('checked_in_at')->nullable();
                $table->decimal('checkin_lat', 10, 7)->nullable();
                $table->decimal('checkin_lng', 10, 7)->nullable();
                $table->decimal('checkin_distance_km', 6, 2)->nullable();
                $table->timestamp('checked_out_at')->nullable();
                $table->decimal('checkout_lat', 10, 7)->nullable();
                $table->decimal('checkout_lng', 10, 7)->nullable();

                // Status & Escrow Gate 24 Jam
                // pending -> checked_in -> in_progress -> awaiting_confirmation -> rework_requested -> approved | auto_approved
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
                $table->string('phase', 20)->index(); // before | after | valuables | rework
                $table->string('area_key', 40); // dapur | kamar_mandi | ruang_tamu | kamar | barang_berharga | walkthrough
                $table->string('area_label', 80);
                $table->string('media_type', 16)->default('photo'); // photo | video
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
    }

    public function down(): void
    {
        Schema::dropIfExists('sop_evidences');
        Schema::dropIfExists('sop_sessions');
    }
};
