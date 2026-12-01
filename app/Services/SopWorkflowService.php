<?php

namespace App\Services;

use App\Models\SopChecklistItem;
use App\Models\SopEvidence;
use App\Models\SopReworkRequest;
use App\Models\SopSession;
use App\Models\SopTemplate;
use App\Models\Transaction;
use App\Models\Worker;
use Carbon\Carbon;
use Database\Seeders\SopTemplateSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class SopWorkflowService
{
    public const REQUIRED_AREAS = [
        'dapur' => 'Dapur',
        'kamar_mandi' => 'Kamar Mandi',
        'ruang_tamu' => 'Ruang Tamu',
        'kamar' => 'Kamar Tidur',
    ];

    public const EXTRA_AREAS = [
        'barang_berharga' => 'Kondisi Barang Berharga',
        'walkthrough' => 'Video Walk-through (10–15 dtk)',
        'rework' => 'Bukti Perbaikan (Re-work)',
        'permintaan_khusus' => 'Permintaan Khusus Majikan',
    ];

    public const EVIDENCE_RETENTION_DAYS = 30;
    public const AUTO_APPROVE_HOURS = 24;

    public function __construct(
        private readonly LocationDistanceService $distanceService,
        private readonly WorkerSopLevelService $levelService,
    ) {}

    public static function tablesReady(): bool
    {
        try {
            return Schema::hasTable('sop_sessions') && Schema::hasTable('sop_evidences');
        } catch (\Throwable $e) {
            return false;
        }
    }

    public static function allAreaLabels(): array
    {
        return array_merge(self::REQUIRED_AREAS, self::EXTRA_AREAS);
    }

    /**
     * Inisialisasi 1 sesi SOP per hari kerja (`id_transaksi` + `work_date`) beserta checklist standar & permintaan khusus.
     *
     * @param  array<int, string>  $workDates
     */
    public function initializeForOrder(
        string $idTransaksi,
        int $userId,
        int $workerId,
        string $serviceType,
        array $workDates,
        array $options = []
    ): void {
        if (!self::tablesReady()) {
            return;
        }

        $allowAreaPhoto = (bool) ($options['allow_area_photo'] ?? true);
        $allowValuablesPhoto = (bool) ($options['allow_valuables_photo'] ?? false);
        $specialRequests = trim((string) ($options['special_requests'] ?? ''));

        $normalizedType = stripos($serviceType, 'mingguan') !== false ? 'Mingguan' : 'Harian';
        $templates = $this->resolveTemplatesForService($normalizedType);
        $customLines = $this->parseSpecialRequests($specialRequests);

        foreach ($workDates as $dateStr) {
            $session = SopSession::firstOrCreate(
                [
                    'id_transaksi' => $idTransaksi,
                    'work_date' => $dateStr,
                ],
                [
                    'user_id' => $userId,
                    'worker_id' => $workerId,
                    'service_type' => $normalizedType,
                    'allow_area_photo' => $allowAreaPhoto,
                    'allow_valuables_photo' => $allowValuablesPhoto,
                    'special_requests' => $specialRequests !== '' ? $specialRequests : null,
                    'status' => 'pending',
                ]
            );

            if (Schema::hasTable('sop_checklist_items') && $session->checklistItems()->count() === 0) {
                $order = 10;
                foreach ($templates as $tpl) {
                    SopChecklistItem::create([
                        'sop_session_id' => $session->id,
                        'area_key' => $tpl['area_key'],
                        'title' => $tpl['title'],
                        'is_custom_request' => false,
                        'is_required' => (bool) ($tpl['is_required'] ?? true),
                        'is_checked' => false,
                        'sort_order' => $order,
                    ]);
                    $order += 10;
                }

                foreach ($customLines as $line) {
                    SopChecklistItem::create([
                        'sop_session_id' => $session->id,
                        'area_key' => 'permintaan_khusus',
                        'title' => $line,
                        'is_custom_request' => true,
                        'is_required' => true,
                        'is_checked' => false,
                        'sort_order' => $order,
                    ]);
                    $order += 10;
                }
            }
        }
    }

    /**
     * Ambil sesi SOP aktif hari ini (atau sesi pertama yang belum disetujui) untuk suatu id_transaksi.
     */
    public function resolveActiveSession(string $idTransaksi, ?string $workDate = null): ?SopSession
    {
        if (!self::tablesReady()) {
            return null;
        }

        $query = SopSession::with(['evidences', 'checklistItems', 'reworkRequests.checklistItem', 'reworkRequests.resolutionEvidence', 'user', 'worker'])
            ->where('id_transaksi', $idTransaksi);

        if ($workDate) {
            $found = (clone $query)->whereDate('work_date', $workDate)->first();
            if ($found) {
                return $found;
            }
        }

        $today = Carbon::today()->format('Y-m-d');
        $todaySession = (clone $query)->whereDate('work_date', $today)->first();
        if ($todaySession) {
            return $todaySession;
        }

        $pending = (clone $query)
            ->whereNotIn('status', ['approved', 'auto_approved'])
            ->orderBy('work_date')
            ->first();

        return $pending ?? $query->orderBy('work_date', 'desc')->first();
    }

    /**
     * Catat Check-in lokasi & timestamp ART (soft warning jika GPS > 1 km dari lokasi kerja).
     */
    public function recordCheckIn(SopSession $session, ?float $lat, ?float $lng): array
    {
        $distanceKm = null;
        $softWarning = null;

        if ($lat !== null && $lng !== null) {
            $trx = Transaction::where('id_transaksi', $session->id_transaksi)->first();
            $targetCoords = $this->distanceService->resolveCoordinates(
                $trx?->kabupaten ?? $session->user?->kabupaten,
                $trx?->provinsi ?? $session->user?->provinsi
            );

            if ($targetCoords !== null) {
                $fakeWorker = (object) [
                    'kabupaten' => $trx?->kabupaten ?? $session->user?->kabupaten,
                    'provinsi' => $trx?->provinsi ?? $session->user?->provinsi,
                    'kecamatan' => null,
                ];
                $calc = $this->distanceService->calculateForWorker($fakeWorker, [
                    'lat' => $lat,
                    'lng' => $lng,
                    'label' => 'GPS Check-in',
                    'source' => 'gps',
                ]);
                $distanceKm = $calc['distance_km'] ?? null;

                if ($distanceKm !== null && $distanceKm > 5.0) {
                    $softWarning = "Catatan GPS: jarak titik check-in sekitar {$distanceKm} km dari pusat wilayah pemesan (tercatat di laporan).";
                }
            }
        }

        $session->update([
            'checked_in_at' => $session->checked_in_at ?? Carbon::now(),
            'checkin_lat' => $lat,
            'checkin_lng' => $lng,
            'checkin_distance_km' => $distanceKm,
            'status' => $session->status === 'pending' ? 'checked_in' : $session->status,
            'customer_notified_started' => true,
        ]);

        Transaction::where('id_transaksi', $session->id_transaksi)
            ->where('worker_id', $session->worker_id)
            ->update(['status_bekerja' => 'Proses']);

        return [
            'session' => $session->fresh(['evidences', 'checklistItems']),
            'soft_warning' => $softWarning,
        ];
    }

    /**
     * Simpan bukti foto/video kamera live ke disk privat (`local`), bukan disk publik.
     */
    public function storeEvidence(SopSession $session, UploadedFile $file, array $meta): SopEvidence
    {
        $phase = $meta['phase'];
        $areaKey = $meta['area_key'];
        $areaLabel = self::allAreaLabels()[$areaKey] ?? ucwords(str_replace('_', ' ', $areaKey));
        $mediaType = $meta['media_type'] ?? 'photo';

        $directory = "sop_evidence/{$session->id_transaksi}";
        $storedPath = Storage::disk('local')->putFile($directory, $file);
        $hash = $file->getRealPath() ? hash_file('sha256', $file->getRealPath()) : null;

        $capturedAt = !empty($meta['captured_at'])
            ? Carbon::parse($meta['captured_at'])
            : Carbon::now();

        $evidence = SopEvidence::create([
            'sop_session_id' => $session->id,
            'phase' => $phase,
            'area_key' => $areaKey,
            'area_label' => $areaLabel,
            'media_type' => $mediaType,
            'file_path' => $storedPath,
            'duration_seconds' => isset($meta['duration_seconds']) ? (int) $meta['duration_seconds'] : null,
            'capture_source' => $meta['capture_source'] ?? 'camera_live',
            'captured_at' => $capturedAt,
            'latitude' => $meta['latitude'] ?? null,
            'longitude' => $meta['longitude'] ?? null,
            'sha256_hash' => $hash,
            'note' => $meta['note'] ?? null,
            'expires_at' => Carbon::now()->addDays(self::EVIDENCE_RETENTION_DAYS),
        ]);

        if ($phase === 'before' && $session->status === 'checked_in' && $this->hasRequiredBeforeEvidence($session->fresh('evidences'))) {
            $session->update(['status' => 'in_progress']);
        }

        return $evidence;
    }

    public function hasRequiredBeforeEvidence(SopSession $session): bool
    {
        if (!$session->allow_area_photo) {
            return true;
        }

        return $this->hasPhaseCoverage($session, 'before');
    }

    public function hasRequiredAfterEvidence(SopSession $session): bool
    {
        if (!$session->allow_area_photo) {
            return true;
        }

        return $this->hasPhaseCoverage($session, 'after');
    }

    private function hasPhaseCoverage(SopSession $session, string $phase): bool
    {
        $evidences = $session->relationLoaded('evidences')
            ? $session->evidences->where('phase', $phase)
            : $session->evidences()->where('phase', $phase)->get();

        // Video walk-through 10-15 detik sah sebagai alternatif foto per area
        if ($evidences->where('media_type', 'video')->where('area_key', 'walkthrough')->isNotEmpty()) {
            return true;
        }

        $coveredAreas = $evidences->pluck('area_key')->unique()->all();
        foreach (array_keys(self::REQUIRED_AREAS) as $reqArea) {
            if (!in_array($reqArea, $coveredAreas, true)) {
                return false;
            }
        }

        return true;
    }

    public function missingAreas(SopSession $session, string $phase): array
    {
        if (!$session->allow_area_photo) {
            return [];
        }

        $evidences = $session->relationLoaded('evidences')
            ? $session->evidences->where('phase', $phase)
            : $session->evidences()->where('phase', $phase)->get();

        if ($evidences->where('media_type', 'video')->where('area_key', 'walkthrough')->isNotEmpty()) {
            return [];
        }

        $covered = $evidences->pluck('area_key')->unique()->all();
        $missing = [];
        foreach (self::REQUIRED_AREAS as $key => $label) {
            if (!in_array($key, $covered, true)) {
                $missing[$key] = $label;
            }
        }

        return $missing;
    }

    public function allRequiredChecklistsDone(SopSession $session): bool
    {
        if (!Schema::hasTable('sop_checklist_items')) {
            return true;
        }

        return !$session->checklistItems()
            ->where('is_required', true)
            ->where('is_checked', false)
            ->exists();
    }

    /**
     * Check-out ART: validasi bukti Before, Checklist wajib, dan bukti After -> status Menunggu Konfirmasi (24 jam).
     *
     * @return array{ok: bool, message: string}
     */
    public function submitCheckOut(SopSession $session, ?float $lat = null, ?float $lng = null): array
    {
        $session->load(['evidences', 'checklistItems', 'reworkRequests']);

        if (!$session->checked_in_at) {
            return ['ok' => false, 'message' => 'Anda harus melakukan Check-in lokasi terlebih dahulu sebelum Check-out.'];
        }

        if (!$this->hasRequiredBeforeEvidence($session)) {
            $missing = implode(', ', array_values($this->missingAreas($session, 'before')));
            return ['ok' => false, 'message' => "Foto kondisi awal (Before) belum lengkap. Area kurang: {$missing} (atau rekam Video Walk-through 10–15 detik)."];
        }

        if (!$this->allRequiredChecklistsDone($session)) {
            return ['ok' => false, 'message' => 'Semua item Checklist SOP wajib & permintaan khusus Majikan harus dicentang terlebih dahulu.'];
        }

        if (!$this->hasRequiredAfterEvidence($session)) {
            $missing = implode(', ', array_values($this->missingAreas($session, 'after')));
            return ['ok' => false, 'message' => "Foto kondisi akhir (After) belum lengkap. Area kurang: {$missing} (atau rekam Video Walk-through akhir)."];
        }

        if ($session->hasOpenRework()) {
            return ['ok' => false, 'message' => 'Masih ada permintaan perbaikan (re-work) dari Majikan yang belum diselesaikan.'];
        }

        $session->update([
            'checked_out_at' => Carbon::now(),
            'checkout_lat' => $lat,
            'checkout_lng' => $lng,
            'status' => 'awaiting_confirmation',
            'confirmation_deadline_at' => Carbon::now()->addHours(self::AUTO_APPROVE_HOURS),
            'customer_notified_finished' => true,
        ]);

        // Status transaksi berubah ke Menunggu Konfirmasi (BELUM Selesai, dana masih aman di Rekber)
        $allSubmitted = !SopSession::where('id_transaksi', $session->id_transaksi)
            ->whereNotIn('status', ['awaiting_confirmation', 'approved', 'auto_approved'])
            ->exists();

        if ($allSubmitted) {
            Transaction::where('id_transaksi', $session->id_transaksi)
                ->where('worker_id', $session->worker_id)
                ->update([
                    'status_bekerja' => 'Menunggu Konfirmasi',
                    'status_selesai' => 'Menunggu Konfirmasi',
                ]);
        }

        return ['ok' => true, 'message' => 'Check-out & laporan bukti kerja terkirim! Menunggu konfirmasi Majikan (otomatis disetujui dalam 24 jam jika tidak ada komplain).'];
    }

    /**
     * Persetujuan laporan SOP oleh Majikan (atau auto-approve 24 jam) yang membuka kunci pencairan dana Rekber.
     */
    public function approveSession(SopSession $session, string $confirmedBy = 'customer'): void
    {
        $status = $confirmedBy === 'auto_24h' ? 'auto_approved' : 'approved';

        DB::transaction(function () use ($session, $status, $confirmedBy) {
            $session->update([
                'status' => $status,
                'confirmed_at' => Carbon::now(),
                'confirmed_by' => $confirmedBy,
            ]);

            if (Schema::hasTable('sop_rework_requests') && $confirmedBy === 'customer') {
                $session->reworkRequests()->where('status', 'open')->update([
                    'status' => 'resolved',
                    'resolved_at' => Carbon::now(),
                ]);
            }

            $allApproved = !SopSession::where('id_transaksi', $session->id_transaksi)
                ->whereNotIn('status', ['approved', 'auto_approved'])
                ->exists();

            if ($allApproved) {
                Transaction::where('id_transaksi', $session->id_transaksi)
                    ->update([
                        'status_bekerja' => 'Selesai',
                        'status_selesai' => 'Selesai',
                    ]);
            }
        });

        $worker = Worker::find($session->worker_id);
        if ($worker) {
            $this->levelService->recalculate($worker);
        }
    }

    /**
     * Persetujuan seluruh sesi SOP milik satu id_transaksi oleh Majikan (dipanggil dari selesaikanPesanan).
     */
    public function approveAllForTransaction(string $idTransaksi, string $confirmedBy = 'customer'): void
    {
        if (!self::tablesReady()) {
            return;
        }

        $sessions = SopSession::where('id_transaksi', $idTransaksi)->get();
        foreach ($sessions as $session) {
            if (!$session->isApproved()) {
                $this->approveSession($session, $confirmedBy);
            }
        }
    }

    /**
     * Majikan menekan tombol "Ada yang kurang" untuk komplain per item checklist (re-work gratis).
     */
    public function requestRework(SopSession $session, int $userId, ?int $checklistItemId, string $note): SopReworkRequest
    {
        return DB::transaction(function () use ($session, $userId, $checklistItemId, $note) {
            $rework = SopReworkRequest::create([
                'sop_session_id' => $session->id,
                'sop_checklist_item_id' => $checklistItemId,
                'requested_by_user_id' => $userId,
                'complaint_note' => trim($note),
                'status' => 'open',
            ]);

            if ($checklistItemId) {
                SopChecklistItem::where('id', $checklistItemId)
                    ->where('sop_session_id', $session->id)
                    ->update(['is_checked' => false, 'checked_at' => null]);
            }

            $session->update([
                'status' => 'rework_requested',
                'confirmation_deadline_at' => null, // jeda timer auto-approve 24 jam
            ]);

            Transaction::where('id_transaksi', $session->id_transaksi)
                ->update([
                    'status_bekerja' => 'Revisi SOP',
                    'status_selesai' => 'Menunggu Konfirmasi',
                ]);

            return $rework;
        });
    }

    /**
     * ART menyelesaikan komplain re-work dengan bukti foto perbaikan baru.
     */
    public function resolveRework(SopReworkRequest $rework, SopEvidence $evidence): void
    {
        DB::transaction(function () use ($rework, $evidence) {
            $rework->update([
                'status' => 'resolved',
                'resolution_evidence_id' => $evidence->id,
                'resolved_at' => Carbon::now(),
            ]);

            if ($rework->sop_checklist_item_id) {
                SopChecklistItem::where('id', $rework->sop_checklist_item_id)
                    ->update(['is_checked' => true, 'checked_at' => Carbon::now()]);
            }

            $session = $rework->session;
            if ($session && !$session->reworkRequests()->where('status', 'open')->exists()) {
                $session->update([
                    'status' => 'awaiting_confirmation',
                    'confirmation_deadline_at' => Carbon::now()->addHours(self::AUTO_APPROVE_HOURS),
                ]);

                Transaction::where('id_transaksi', $session->id_transaksi)
                    ->update([
                        'status_bekerja' => 'Menunggu Konfirmasi',
                        'status_selesai' => 'Menunggu Konfirmasi',
                    ]);
            }
        });
    }

    /**
     * Escrow Gate: validasi apakah dana Rekber boleh dicairkan oleh ART.
     * Tetap kompatibel dengan pesanan lama (tanpa record sop_sessions).
     *
     * @return array{allowed: bool, reason: ?string}
     */
    public function canReleaseEscrow(string $idTransaksi): array
    {
        if (!self::tablesReady()) {
            return ['allowed' => true, 'reason' => null];
        }

        $sessions = SopSession::where('id_transaksi', $idTransaksi)->get();
        if ($sessions->isEmpty()) {
            return ['allowed' => true, 'reason' => null];
        }

        foreach ($sessions as $session) {
            if ($session->hasOpenRework()) {
                return [
                    'allowed' => false,
                    'reason' => 'Dana belum dapat dicairkan karena masih ada permintaan perbaikan (re-work) dari Majikan.',
                ];
            }

            if (!$session->isApproved()) {
                return [
                    'allowed' => false,
                    'reason' => 'Dana belum dapat dicairkan. Selesaikan bukti SOP (Check-in, foto Before/After, checklist) dan tunggu konfirmasi Majikan (maks. 24 jam).',
                ];
            }
        }

        return ['allowed' => true, 'reason' => null];
    }

    /**
     * Auto-approve seluruh sesi SOP yang melewati deadline 24 jam tanpa komplain terbuka.
     */
    public function autoApproveExpiredSessions(): int
    {
        if (!self::tablesReady()) {
            return 0;
        }

        $expired = SopSession::where('status', 'awaiting_confirmation')
            ->whereNotNull('confirmation_deadline_at')
            ->where('confirmation_deadline_at', '<=', Carbon::now())
            ->get();

        $count = 0;
        foreach ($expired as $session) {
            if (!$session->hasOpenRework()) {
                $this->approveSession($session, 'auto_24h');
                $count++;
            }
        }

        return $count;
    }

    /**
     * Hapus fisik file bukti foto/video yang telah melewati masa retensi privasi (30 hari).
     */
    public function purgeExpiredEvidences(): int
    {
        if (!self::tablesReady()) {
            return 0;
        }

        $expired = SopEvidence::whereNull('purged_at')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', Carbon::now())
            ->get();

        $count = 0;
        foreach ($expired as $evidence) {
            if ($evidence->file_path && Storage::disk('local')->exists($evidence->file_path)) {
                Storage::disk('local')->delete($evidence->file_path);
            }
            $evidence->update(['purged_at' => Carbon::now()]);
            $count++;
        }

        return $count;
    }

    private function resolveTemplatesForService(string $serviceType): array
    {
        if (Schema::hasTable('sop_templates')) {
            $dbTemplates = SopTemplate::where('service_type', $serviceType)
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get();

            if ($dbTemplates->isNotEmpty()) {
                return $dbTemplates->map(fn ($t) => [
                    'area_key' => $t->area_key,
                    'title' => $t->title,
                    'is_required' => $t->is_required,
                ])->all();
            }
        }

        return array_values(array_filter(
            SopTemplateSeeder::defaultTemplates(),
            fn ($row) => $row['service_type'] === $serviceType
        ));
    }

    private function parseSpecialRequests(string $text): array
    {
        if ($text === '') {
            return [];
        }

        $parts = preg_split('/[\r\n;]+/', $text) ?: [];
        $clean = [];
        foreach ($parts as $part) {
            $trimmed = trim(ltrim($part, "-•* \t"));
            if ($trimmed !== '') {
                $clean[] = mb_substr($trimmed, 0, 195);
            }
        }

        return array_slice(array_values(array_unique($clean)), 0, 10);
    }
}
