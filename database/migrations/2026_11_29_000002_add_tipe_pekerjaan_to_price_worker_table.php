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
        if (!Schema::hasTable('price_worker')) {
            Schema::create('price_worker', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('worker_id')->index();
                $table->string('tipe_pekerjaan', 100)->default('Harian');
                $table->decimal('harga', 12, 2)->default(0);
                $table->timestamps();
            });
            return;
        }

        if (!Schema::hasColumn('price_worker', 'tipe_pekerjaan')) {
            Schema::table('price_worker', function (Blueprint $table) {
                $table->string('tipe_pekerjaan', 100)->default('Harian')->after('worker_id');
            });

            if (Schema::hasColumn('price_worker', 'kategori')) {
                DB::table('price_worker')
                    ->whereNotNull('kategori')
                    ->where('kategori', '!=', '')
                    ->update(['tipe_pekerjaan' => DB::raw('kategori')]);
            }
        }

        // Pastikan worker yang sempat tersimpan tanpa baris price_worker langsung memiliki tarif default
        if (Schema::hasTable('workers')) {
            $workersWithoutPrice = DB::table('workers')
                ->whereNotExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('price_worker')
                        ->whereColumn('price_worker.worker_id', 'workers.id');
                })
                ->get(['id', 'tipe_pekerjaan']);

            foreach ($workersWithoutPrice as $w) {
                $types = array_filter(array_map('trim', explode(',', (string) ($w->tipe_pekerjaan ?: 'Harian'))));
                if (empty($types)) {
                    $types = ['Harian'];
                }
                foreach ($types as $tipe) {
                    $defaultRate = (stripos($tipe, 'mingguan') !== false) ? 750000 : 120000;
                    DB::table('price_worker')->insert([
                        'worker_id'      => $w->id,
                        'tipe_pekerjaan' => $tipe,
                        'harga'          => $defaultRate,
                    ]);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('price_worker') && Schema::hasColumn('price_worker', 'tipe_pekerjaan')) {
            Schema::table('price_worker', function (Blueprint $table) {
                $table->dropColumn('tipe_pekerjaan');
            });
        }
    }
};
