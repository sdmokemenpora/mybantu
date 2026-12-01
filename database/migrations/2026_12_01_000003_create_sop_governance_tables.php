<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('workers')) {
            Schema::table('workers', function (Blueprint $table) {
                if (!Schema::hasColumn('workers', 'sop_level')) {
                    $table->string('sop_level', 20)->default('Baru')->after('status_worker');
                }
                if (!Schema::hasColumn('workers', 'sop_compliance_score')) {
                    $table->decimal('sop_compliance_score', 5, 2)->default(0)->after('sop_level');
                }
                if (!Schema::hasColumn('workers', 'sop_onboarding_passed')) {
                    $table->boolean('sop_onboarding_passed')->default(false)->after('sop_compliance_score');
                }
                if (!Schema::hasColumn('workers', 'code_of_ethics_signed_at')) {
                    $table->timestamp('code_of_ethics_signed_at')->nullable()->after('sop_onboarding_passed');
                }
                if (!Schema::hasColumn('workers', 'suspended_until')) {
                    $table->timestamp('suspended_until')->nullable()->after('code_of_ethics_signed_at');
                }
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
                $table->string('level', 20)->index(); // peringatan | suspend | blokir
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
                $table->string('result', 20)->index(); // pass | needs_coaching | violation
                $table->unsignedTinyInteger('photo_quality_score')->default(5);
                $table->unsignedTinyInteger('checklist_accuracy_score')->default(5);
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('sop_audits');
        Schema::dropIfExists('worker_sanctions');
        Schema::dropIfExists('worker_sop_onboardings');

        if (Schema::hasTable('workers')) {
            Schema::table('workers', function (Blueprint $table) {
                foreach (['suspended_until', 'code_of_ethics_signed_at', 'sop_onboarding_passed', 'sop_compliance_score', 'sop_level'] as $col) {
                    if (Schema::hasColumn('workers', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
