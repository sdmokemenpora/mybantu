<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('ratings')) {
            return;
        }

        if (!Schema::hasColumn('ratings', 'id_transaksi')) {
            Schema::table('ratings', function (Blueprint $table) {
                $table->string('id_transaksi', 100)->nullable()->after('id')->index();
            });
        }

        // Backfill id_transaksi from legacy transaction_id if any rows exist
        if (Schema::hasColumn('ratings', 'transaction_id') && Schema::hasTable('transactions')) {
            DB::statement("
                UPDATE ratings r
                INNER JOIN transactions t ON t.id = r.transaction_id
                SET r.id_transaksi = t.id_transaksi
                WHERE (r.id_transaksi IS NULL OR r.id_transaksi = '')
                  AND r.transaction_id IS NOT NULL
            ");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('ratings') && Schema::hasColumn('ratings', 'id_transaksi')) {
            Schema::table('ratings', function (Blueprint $table) {
                $table->dropIndex(['id_transaksi']);
                $table->dropColumn('id_transaksi');
            });
        }
    }
};
