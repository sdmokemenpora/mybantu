<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('workers', 'kecamatan')) {
            Schema::table('workers', function (Blueprint $table) {
                $table->string('kecamatan', 120)->nullable()->after('kabupaten');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('workers', 'kecamatan')) {
            Schema::table('workers', function (Blueprint $table) {
                $table->dropColumn('kecamatan');
            });
        }
    }
};
