<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('sop_templates')) {
            Schema::create('sop_templates', function (Blueprint $table) {
                $table->id();
                $table->string('service_type', 60)->index(); // Harian | Mingguan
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
                $table->string('status', 20)->default('open')->index(); // open | resolved
                $table->foreignId('resolution_evidence_id')->nullable()->constrained('sop_evidences')->nullOnDelete();
                $table->timestamp('resolved_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('sop_rework_requests');
        Schema::dropIfExists('sop_checklist_items');
        Schema::dropIfExists('sop_templates');
    }
};
