<?php

namespace App\Http\Controllers;

use App\Models\SopChecklistItem;
use App\Models\SopReworkRequest;
use App\Models\SopSession;
use App\Models\Transaction;
use App\Services\SopWorkflowService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WorkerSopController extends Controller
{
    public function __construct(
        private readonly SopWorkflowService $sopService
    ) {}

    /**
     * Halaman Wizard SOP 1-Layar-per-Langkah untuk Mitra ART.
     */
    public function wizard(Request $request, string $idTransaksi)
    {
        $worker = Auth::guard('worker')->user();

        $transactions = Transaction::with('user')
            ->where('id_transaksi', $idTransaksi)
            ->where('worker_id', $worker->id)
            ->orderBy('tanggal_kerja')
            ->get();

        if ($transactions->isEmpty()) {
            abort(404, 'Pesanan tidak ditemukan.');
        }

        $firstTrx = $transactions->first();

        // Pastikan sesi SOP ada (fallback untuk order existing yang ingin memakai SOP)
        if (SopWorkflowService::tablesReady() && SopSession::where('id_transaksi', $idTransaksi)->count() === 0) {
            $dates = $transactions->pluck('tanggal_kerja')
                ->filter()
                ->map(fn ($d) => Carbon::parse($d)->format('Y-m-d'))
                ->unique()
                ->values()
                ->all();

            if (empty($dates)) {
                $dates = [Carbon::today()->format('Y-m-d')];
            }

            $this->sopService->initializeForOrder(
                $idTransaksi,
                (int) $firstTrx->user_id,
                (int) $worker->id,
                (string) ($firstTrx->tipe_pekerjaan ?? 'Harian'),
                $dates
            );
        }

        $allSessions = SopSession::where('id_transaksi', $idTransaksi)
            ->where('worker_id', $worker->id)
            ->orderBy('work_date')
            ->get();

        $selectedDate = $request->query('date');
        $session = $this->sopService->resolveActiveSession($idTransaksi, $selectedDate);
        if (!$session || (int) $session->worker_id !== (int) $worker->id) {
            abort(403);
        }

        $requiredAreas = SopWorkflowService::REQUIRED_AREAS;
        $hasBefore = $this->sopService->hasRequiredBeforeEvidence($session);
        $hasAfter = $this->sopService->hasRequiredAfterEvidence($session);
        $allChecklistDone = $this->sopService->allRequiredChecklistsDone($session);
        $openReworks = $session->reworkRequests->where('status', 'open')->values();

        // Tentukan step aktif otomatis (1: Check-in, 2: Foto Before, 3: Checklist, 4: Foto After & Check-out)
        $activeStep = (int) $request->query('step', 0);
        if ($activeStep < 1 || $activeStep > 4) {
            if (!$session->checked_in_at) {
                $activeStep = 1;
            } elseif (!$hasBefore) {
                $activeStep = 2;
            } elseif (!$allChecklistDone) {
                $activeStep = 3;
            } else {
                $activeStep = 4;
            }
        }

        return view('worker.sop-wizard', compact(
            'worker',
            'firstTrx',
            'session',
            'allSessions',
            'requiredAreas',
            'hasBefore',
            'hasAfter',
            'allChecklistDone',
            'openReworks',
            'activeStep'
        ));
    }

    /**
     * Langkah 1: Check-in Lokasi & Timestamp.
     */
    public function checkIn(Request $request, string $idTransaksi)
    {
        $worker = Auth::guard('worker')->user();
        $session = $this->findWorkerSessionOrFail($idTransaksi, $worker->id, $request->input('sop_session_id'));

        $validated = $request->validate([
            'latitude' => 'nullable|numeric|between:-11.5,6.5',
            'longitude' => 'nullable|numeric|between:94.5,141.5',
        ]);

        $result = $this->sopService->recordCheckIn(
            $session,
            isset($validated['latitude']) ? (float) $validated['latitude'] : null,
            isset($validated['longitude']) ? (float) $validated['longitude'] : null
        );

        $msg = 'Check-in berhasil tercatat! Majikan telah diberitahu bahwa Anda mulai bertugas.';
        if (!empty($result['soft_warning'])) {
            $msg .= ' ' . $result['soft_warning'];
        }

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => $msg,
                'soft_warning' => $result['soft_warning'],
                'checked_in_at' => optional($result['session']->checked_in_at)->toIso8601String(),
            ]);
        }

        return redirect()->route('worker.sop.wizard', [
            'idTransaksi' => $idTransaksi,
            'date' => $session->work_date->format('Y-m-d'),
            'step' => 2,
        ])->with('success', $msg);
    }

    /**
     * Langkah 2 & 4: Upload Foto/Video Kamera Live (+ Timestamp & GPS).
     */
    public function uploadEvidence(Request $request, string $idTransaksi)
    {
        $worker = Auth::guard('worker')->user();
        $session = $this->findWorkerSessionOrFail($idTransaksi, $worker->id, $request->input('sop_session_id'));

        $allowedAreas = implode(',', array_keys(SopWorkflowService::allAreaLabels()));
        $mediaType = $request->input('media_type', 'photo');

        $rules = [
            'phase' => 'required|in:before,after,valuables,rework',
            'area_key' => "required|in:{$allowedAreas}",
            'media_type' => 'required|in:photo,video',
            'capture_source' => 'required|in:camera_live',
            'captured_at' => 'nullable|date',
            'latitude' => 'nullable|numeric|between:-11.5,6.5',
            'longitude' => 'nullable|numeric|between:94.5,141.5',
            'duration_seconds' => 'nullable|integer|min:1|max:15',
            'note' => 'nullable|string|max:255',
            'rework_id' => 'nullable|integer',
        ];

        $rules['media'] = $mediaType === 'video'
            ? 'required|file|mimes:mp4,webm,mov,ogg|max:15360'
            : 'required|image|mimes:jpg,jpeg,png,webp|max:5120';

        $validated = $request->validate($rules, [
            'capture_source.in' => 'Bukti kerja wajib diambil langsung dari kamera aplikasi, tidak diperbolehkan unggah dari galeri.',
            'duration_seconds.max' => 'Durasi video walk-through maksimal 15 detik.',
        ]);

        if ($validated['phase'] === 'valuables' && !$session->allow_valuables_photo) {
            return $this->respondError($request, 'Pemesan tidak mengaktifkan izin foto kondisi barang berharga.');
        }

        $evidence = $this->sopService->storeEvidence($session, $request->file('media'), $validated);

        // Jika upload ini adalah bukti penyelesaian re-work
        if ($validated['phase'] === 'rework' && !empty($validated['rework_id'])) {
            $rework = SopReworkRequest::where('id', $validated['rework_id'])
                ->where('sop_session_id', $session->id)
                ->where('status', 'open')
                ->first();
            if ($rework) {
                $this->sopService->resolveRework($rework, $evidence);
            }
        }

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Bukti kamera berhasil tersimpan.',
                'evidence' => [
                    'id' => $evidence->id,
                    'phase' => $evidence->phase,
                    'area_key' => $evidence->area_key,
                    'area_label' => $evidence->area_label,
                    'media_type' => $evidence->media_type,
                    'url' => route('sop.evidence.show', $evidence->id),
                    'captured_at' => $evidence->captured_at->format('d/m/Y H:i'),
                ],
            ]);
        }

        $nextStep = $validated['phase'] === 'before' ? 2 : 4;
        return redirect()->route('worker.sop.wizard', [
            'idTransaksi' => $idTransaksi,
            'date' => $session->work_date->format('Y-m-d'),
            'step' => $nextStep,
        ])->with('success', "Bukti {$evidence->area_label} berhasil disimpan dengan cap waktu & lokasi.");
    }

    /**
     * Langkah 3: Centang / Batalkan Item Checklist Digital.
     */
    public function toggleChecklist(Request $request, string $idTransaksi)
    {
        $worker = Auth::guard('worker')->user();
        $session = $this->findWorkerSessionOrFail($idTransaksi, $worker->id, $request->input('sop_session_id'));

        $validated = $request->validate([
            'item_id' => 'required|integer',
            'is_checked' => 'required|boolean',
        ]);

        $item = SopChecklistItem::where('id', $validated['item_id'])
            ->where('sop_session_id', $session->id)
            ->firstOrFail();

        $checked = (bool) $validated['is_checked'];
        $item->update([
            'is_checked' => $checked,
            'checked_at' => $checked ? Carbon::now() : null,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'item_id' => $item->id,
                'is_checked' => $item->is_checked,
                'completion_percent' => $session->fresh('checklistItems')->checklistCompletionPercent(),
            ]);
        }

        return back()->with('success', 'Checklist SOP diperbarui.');
    }

    /**
     * Langkah 4: Check-out & Kirim Laporan Kerja ke Majikan (Escrow Gate 24 Jam).
     */
    public function checkOut(Request $request, string $idTransaksi)
    {
        $worker = Auth::guard('worker')->user();
        $session = $this->findWorkerSessionOrFail($idTransaksi, $worker->id, $request->input('sop_session_id'));

        $validated = $request->validate([
            'latitude' => 'nullable|numeric|between:-11.5,6.5',
            'longitude' => 'nullable|numeric|between:94.5,141.5',
        ]);

        $result = $this->sopService->submitCheckOut(
            $session,
            isset($validated['latitude']) ? (float) $validated['latitude'] : null,
            isset($validated['longitude']) ? (float) $validated['longitude'] : null
        );

        if (!$result['ok']) {
            return $this->respondError($request, $result['message']);
        }

        if ($request->expectsJson()) {
            return response()->json($result);
        }

        return redirect()->route('worker.transaksi')->with('success', $result['message']);
    }

    private function findWorkerSessionOrFail(string $idTransaksi, int $workerId, $sessionId = null): SopSession
    {
        $query = SopSession::where('id_transaksi', $idTransaksi)
            ->where('worker_id', $workerId);

        if ($sessionId) {
            return $query->where('id', $sessionId)->firstOrFail();
        }

        return $query->orderBy('work_date')->firstOrFail();
    }

    private function respondError(Request $request, string $message)
    {
        if ($request->expectsJson()) {
            return response()->json(['ok' => false, 'message' => $message], 422);
        }

        return back()->with('error', $message);
    }
}
