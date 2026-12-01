<?php

namespace App\Http\Controllers;

use App\Models\SopSession;
use App\Models\Transaction;
use App\Services\SopWorkflowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerSopReportController extends Controller
{
    public function __construct(
        private readonly SopWorkflowService $sopService
    ) {}

    /**
     * Halaman Laporan Pekerjaan SOP untuk Majikan (Before/After + Checklist + Re-work + Konfirmasi).
     */
    public function show(Request $request, string $idTransaksi)
    {
        $user = Auth::guard('web')->user();

        $firstTrx = Transaction::with('worker')
            ->where('id_transaksi', $idTransaksi)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $allSessions = SopSession::with(['evidences', 'checklistItems', 'reworkRequests.checklistItem', 'reworkRequests.resolutionEvidence', 'worker'])
            ->where('id_transaksi', $idTransaksi)
            ->where('user_id', $user->id)
            ->orderBy('work_date')
            ->get();

        $selectedDate = $request->query('date');
        $session = $this->sopService->resolveActiveSession($idTransaksi, $selectedDate);

        if ($session && (int) $session->user_id !== (int) $user->id) {
            abort(403);
        }

        $requiredAreas = SopWorkflowService::REQUIRED_AREAS;
        $areaLabels = SopWorkflowService::allAreaLabels();

        // Teks ringkasan laporan siap bagikan ke WhatsApp
        $waSummary = null;
        if ($session) {
            $pct = $session->checklistCompletionPercent();
            $waSummary = "Laporan SOP MyBantu #{$idTransaksi}\n"
                . "Mitra ART: " . ($firstTrx->worker->fullname ?? '-') . "\n"
                . "Tanggal: " . $session->work_date->format('d M Y') . "\n"
                . "Check-in: " . ($session->checked_in_at ? $session->checked_in_at->format('H:i') . ' WIB' : '-') . "\n"
                . "Check-out: " . ($session->checked_out_at ? $session->checked_out_at->format('H:i') . ' WIB' : '-') . "\n"
                . "Checklist SOP: {$pct}% selesai\n"
                . "Bukti Foto/Video: " . $session->evidences->count() . " berkas tersimpan.";
        }

        return view('product.sop-report', compact(
            'firstTrx',
            'session',
            'allSessions',
            'requiredAreas',
            'areaLabels',
            'waSummary'
        ));
    }

    /**
     * Majikan menekan tombol "Konfirmasi Selesai" pada sesi SOP -> membuka pencairan Rekber.
     */
    public function approve(Request $request, string $idTransaksi)
    {
        $user = Auth::guard('web')->user();

        $session = SopSession::where('id_transaksi', $idTransaksi)
            ->where('user_id', $user->id)
            ->when($request->filled('sop_session_id'), fn ($q) => $q->where('id', $request->input('sop_session_id')))
            ->firstOrFail();

        $this->sopService->approveSession($session, 'customer');

        return redirect()->route('transaksi.sop.report', ['idTransaksi' => $idTransaksi, 'date' => $session->work_date->format('Y-m-d')])
            ->with('success', "Laporan SOP #{$idTransaksi} berhasil dikonfirmasi selesai! Dana Rekening Bersama kini dapat dicairkan oleh Mitra ART.");
    }

    /**
     * Majikan menekan tombol "Ada yang Kurang" untuk meminta perbaikan gratis (re-work).
     */
    public function requestRework(Request $request, string $idTransaksi)
    {
        $user = Auth::guard('web')->user();

        $validated = $request->validate([
            'sop_session_id' => 'required|integer',
            'sop_checklist_item_id' => 'nullable|integer',
            'complaint_note' => 'required|string|min:5|max:500',
        ], [
            'complaint_note.required' => 'Tuliskan bagian mana yang perlu diperbaiki oleh Mitra ART.',
            'complaint_note.min' => 'Catatan perbaikan minimal 5 karakter agar jelas bagi Mitra ART.',
        ]);

        $session = SopSession::where('id', $validated['sop_session_id'])
            ->where('id_transaksi', $idTransaksi)
            ->where('user_id', $user->id)
            ->firstOrFail();

        if ($session->isApproved()) {
            return back()->with('error', 'Pesanan ini sudah dikonfirmasi selesai sebelumnya.');
        }

        $this->sopService->requestRework(
            $session,
            (int) $user->id,
            $validated['sop_checklist_item_id'] ? (int) $validated['sop_checklist_item_id'] : null,
            $validated['complaint_note']
        );

        return redirect()->route('transaksi.sop.report', ['idTransaksi' => $idTransaksi, 'date' => $session->work_date->format('Y-m-d')])
            ->with('success', 'Permintaan perbaikan (re-work) berhasil dikirim ke Mitra ART tanpa biaya tambahan. Pencairan dana ditahan hingga perbaikan selesai.');
    }

    /**
     * Riwayat semua laporan SOP milik Majikan dari waktu ke waktu.
     */
    public function history()
    {
        $user = Auth::guard('web')->user();

        $sessions = SopSession::with(['worker', 'evidences', 'checklistItems', 'reworkRequests'])
            ->where('user_id', $user->id)
            ->orderBy('work_date', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(12);

        return view('product.sop-history', compact('sessions'));
    }
}
