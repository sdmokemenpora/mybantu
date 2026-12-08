<?php

namespace App\Services;

use App\Models\PriceWorker;
use App\Models\Transaction;
use App\Models\Worker;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class WorkerAvailabilityService
{
    /**
     * Resolve parameter pencarian tanggal & durasi kerja dari query string atau session `booking_search`.
     *
     * @return array{
     *   is_date_selected: bool,
     *   tanggal_mulai: ?string,
     *   tanggal_selesai: ?string,
     *   tipe_pekerjaan: string,
     *   jumlah_qty: int,
     *   total_hari: int,
     *   dates: array<int, string>,
     *   range_label: ?string
     * }
     */
    public function resolveBookingSearch(Request $request): array
    {
        if ($request->boolean('reset_search')) {
            $request->session()->forget('booking_search');
        }

        $rawDate = trim((string) $request->query('tanggal_mulai', ''));
        $rawTipe = trim((string) $request->query('tipe_pekerjaan', ''));
        $rawQty = $request->query('jumlah_qty');

        $hasQueryDate = $rawDate !== '';
        $sessionSearch = $request->session()->get('booking_search');

        if ($hasQueryDate) {
            try {
                $start = Carbon::parse($rawDate)->startOfDay();
                $today = Carbon::today();
                if ($start->lt($today)) {
                    $start = $today;
                }
            } catch (\Throwable $e) {
                $start = null;
            }

            if ($start !== null) {
                $tipe = stripos($rawTipe, 'mingguan') !== false ? 'Mingguan' : 'Harian';
                $qty = max(1, min(30, (int) ($rawQty ?: 1)));
                $resolved = $this->buildRangePayload($start, $tipe, $qty);
                $request->session()->put('booking_search', [
                    'tanggal_mulai' => $resolved['tanggal_mulai'],
                    'tipe_pekerjaan' => $resolved['tipe_pekerjaan'],
                    'jumlah_qty' => $resolved['jumlah_qty'],
                ]);
                return $resolved;
            }
        }

        // Gunakan session bila sudah pernah memilih tanggal pada kunjungan ini (dan tidak lewat dari hari ini)
        if (is_array($sessionSearch) && !empty($sessionSearch['tanggal_mulai'])) {
            try {
                $start = Carbon::parse($sessionSearch['tanggal_mulai'])->startOfDay();
                if ($start->gte(Carbon::today())) {
                    $tipe = stripos((string) ($sessionSearch['tipe_pekerjaan'] ?? ''), 'mingguan') !== false ? 'Mingguan' : 'Harian';
                    $qty = max(1, min(30, (int) ($sessionSearch['jumlah_qty'] ?? 1)));
                    return $this->buildRangePayload($start, $tipe, $qty);
                }
            } catch (\Throwable $e) {
                // Abaikan session rusak
            }
        }

        return [
            'is_date_selected' => false,
            'tanggal_mulai' => null,
            'tanggal_selesai' => null,
            'tipe_pekerjaan' => stripos($rawTipe, 'mingguan') !== false ? 'Mingguan' : 'Harian',
            'jumlah_qty' => max(1, min(30, (int) ($rawQty ?: 1))),
            'total_hari' => 1,
            'dates' => [],
            'range_label' => null,
        ];
    }

    /**
     * Hitung payload rentang tanggal kerja lengkap dari tanggal mulai, tipe pekerjaan, dan durasi qty.
     */
    public function buildRangePayload(Carbon $start, string $tipePekerjaan, int $qty): array
    {
        $tipe = stripos($tipePekerjaan, 'mingguan') !== false ? 'Mingguan' : 'Harian';
        $qty = max(1, min(30, $qty));
        $multiplier = $tipe === 'Mingguan' ? 7 : 1;
        $totalHari = $qty * $multiplier;
        $end = (clone $start)->addDays($totalHari - 1);

        $dates = [];
        for ($i = 0; $i < $totalHari; $i++) {
            $dates[] = (clone $start)->addDays($i)->format('Y-m-d');
        }

        $rangeLabel = $totalHari === 1
            ? $start->format('d M Y')
            : $start->format('d M') . ' – ' . $end->format('d M Y') . " ({$totalHari} Hari)";

        return [
            'is_date_selected' => true,
            'tanggal_mulai' => $start->format('Y-m-d'),
            'tanggal_selesai' => $end->format('Y-m-d'),
            'tipe_pekerjaan' => $tipe,
            'jumlah_qty' => $qty,
            'total_hari' => $totalHari,
            'dates' => $dates,
            'range_label' => $rangeLabel,
        ];
    }

    /**
     * Ambil semua worker_id yang TIDAK AVAILABLE (bentrok jadwal aktif) pada rentang [$startDate .. $endDate].
     *
     * @return array<int, int>
     */
    public function getUnavailableWorkerIds(
        string $startDate,
        string $endDate,
        ?string $excludeTransactionId = null,
        bool $lockPaidPending = true
    ): array {
        if (!Schema::hasTable('transactions')) {
            return [];
        }

        $query = $this->activeBlockingTransactionsQuery($startDate, $endDate, $excludeTransactionId, $lockPaidPending);

        return $query->distinct()
            ->pluck('worker_id')
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->values()
            ->all();
    }

    /**
     * Cek apakah seorang Mitra ART tersedia untuk dipesan pada rentang tanggal [$startDate .. $endDate].
     *
     * @return array{available: bool, reason: ?string, conflict_period: ?string}
     */
    public function isWorkerAvailable(
        int $workerId,
        string $startDate,
        string $endDate,
        ?string $serviceType = null,
        ?string $excludeTransactionId = null,
        bool $lockPaidPending = true
    ): array {
        $worker = Worker::find($workerId);
        if (!$worker || strtoupper((string) $worker->status_worker) !== 'AKTIF') {
            return [
                'available' => false,
                'reason' => 'Mitra ART ini sedang tidak aktif dan belum dapat menerima pesanan.',
                'conflict_period' => null,
            ];
        }

        if ($worker->isSuspended()) {
            return [
                'available' => false,
                'reason' => 'Mitra ART ini sedang dalam masa penangguhan sementara dan belum dapat dipesan.',
                'conflict_period' => null,
            ];
        }

        if ($serviceType !== null && trim($serviceType) !== '' && Schema::hasTable('price_worker')) {
            $needle = stripos($serviceType, 'mingguan') !== false ? 'mingguan' : 'harian';
            $hasRate = PriceWorker::where('worker_id', $workerId)
                ->where('harga', '>', 0)
                ->whereRaw('LOWER(tipe_pekerjaan) LIKE ?', ["%{$needle}%"])
                ->exists();

            if (!$hasRate) {
                return [
                    'available' => false,
                    'reason' => "Mitra ART ini belum mengaktifkan layanan tipe {$serviceType}.",
                    'conflict_period' => null,
                ];
            }
        }

        if (Schema::hasTable('transactions')) {
            $conflict = $this->activeBlockingTransactionsQuery($startDate, $endDate, $excludeTransactionId, $lockPaidPending)
                ->where('worker_id', $workerId)
                ->first();

            if ($conflict) {
                $rows = Transaction::where('id_transaksi', $conflict->id_transaksi)->get();
                $cStart = $rows->min('tanggal_kerja') ?: ($conflict->date_from ?: $startDate);
                $cEnd = $rows->max('tanggal_kerja') ?: ($conflict->date_to ?: $cStart);
                $period = Carbon::parse($cStart)->format('d M Y') . ($cEnd !== $cStart ? ' – ' . Carbon::parse($cEnd)->format('d M Y') : '');

                return [
                    'available' => false,
                    'reason' => "Mitra ART ini sudah memiliki jadwal penugasan pada periode {$period}. Silakan pilih tanggal lain atau cari Mitra ART lain yang tersedia.",
                    'conflict_period' => $period,
                ];
            }
        }

        return [
            'available' => true,
            'reason' => null,
            'conflict_period' => null,
        ];
    }

    /**
     * Daftar tanggal terpesan (Y-m-d) milik satu worker dalam rentang ke depan.
     *
     * @return array<int, string>
     */
    public function getBookedDatesForWorker(int $workerId, int $daysAhead = 45): array
    {
        if (!Schema::hasTable('transactions')) {
            return [];
        }

        $today = Carbon::today()->format('Y-m-d');
        $until = Carbon::today()->addDays($daysAhead)->format('Y-m-d');

        return $this->activeBlockingTransactionsQuery($today, $until, null, true)
            ->where('worker_id', $workerId)
            ->pluck('tanggal_kerja')
            ->filter()
            ->map(fn ($d) => Carbon::parse($d)->format('Y-m-d'))
            ->unique()
            ->sort()
            ->values()
            ->all();
    }

    private function activeBlockingTransactionsQuery(
        string $startDate,
        string $endDate,
        ?string $excludeTransactionId,
        bool $lockPaidPending
    ) {
        $hasDateFrom = Schema::hasColumn('transactions', 'date_from');
        $hasDateTo = Schema::hasColumn('transactions', 'date_to');
        $hasAlasanCancel = Schema::hasColumn('transactions', 'alasan_cancel');

        $query = Transaction::query()
            ->when($excludeTransactionId, fn ($q) => $q->where('id_transaksi', '!=', $excludeTransactionId))
            // Hanya transaksi yang sudah diterima (konfirmasi = 'Yes') ATAU sudah dibayar & menunggu konfirmasi ART
            ->where(function ($q) use ($lockPaidPending) {
                $q->where('konfirmasi', 'Yes');
                if ($lockPaidPending) {
                    $q->orWhere(function ($sub) {
                        $sub->whereIn('status_pembayaran', ['Sudah Bayar', 'sudah bayar', 'settlement', 'capture'])
                            ->where(function ($k) {
                                $k->where('konfirmasi', 'No')->orWhereNull('konfirmasi');
                            });
                    });
                }
            })
            // Kecualikan transaksi yang sudah selesai, ditolak, dibatalkan, atau refund
            ->where(function ($q) {
                $q->whereNull('status_selesai')
                    ->orWhere('status_selesai', '!=', 'Selesai');
            })
            ->where(function ($q) {
                $q->whereNull('status_bekerja')
                    ->orWhereNotIn('status_bekerja', ['Ditolak', 'Dibatalkan', 'Selesai']);
            })
            ->where(function ($q) {
                $q->whereNull('status_pembayaran')
                    ->orWhereNotIn('status_pembayaran', ['Batal', 'Dibatalkan']);
            })
            ->where(function ($q) {
                $q->whereNull('status_dana_terkirim')
                    ->orWhere('status_dana_terkirim', '!=', 'Refund ke Saldo');
            });

        if ($hasAlasanCancel) {
            $query->whereNull('alasan_cancel');
        }

        // Overlap tanggal kerja atau rentang date_from..date_to
        $query->where(function ($q) use ($startDate, $endDate, $hasDateFrom, $hasDateTo) {
            $q->whereBetween('tanggal_kerja', [$startDate, $endDate]);
            if ($hasDateFrom && $hasDateTo) {
                $q->orWhere(function ($sub) use ($startDate, $endDate) {
                    $sub->whereNotNull('date_from')
                        ->whereNotNull('date_to')
                        ->where('date_from', '<=', $endDate)
                        ->where('date_to', '>=', $startDate);
                });
            }
        });

        return $query;
    }
}
