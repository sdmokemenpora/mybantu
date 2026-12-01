<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SopAudit;
use App\Models\SopSession;
use App\Models\Worker;
use App\Models\WorkerSanction;
use App\Services\WorkerSopLevelService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminSopAuditController extends Controller
{
    public function __construct(
        private readonly WorkerSopLevelService $levelService
    ) {}

    public function index(Request $request)
    {
        $randomMode = $request->boolean('random');

        $query = SopSession::with(['worker', 'user', 'evidences', 'checklistItems', 'audits.admin', 'reworkRequests'])
            ->whereIn('status', ['awaiting_confirmation', 'approved', 'auto_approved', 'rework_requested']);

        if ($randomMode) {
            $sessions = (clone $query)
                ->doesntHave('audits')
                ->inRandomOrder()
                ->take(5)
                ->get();
        } else {
            $sessions = $query->latest('updated_at')->paginate(12)->withQueryString();
        }

        $recentSanctions = WorkerSanction::with(['worker', 'admin'])->latest()->take(10)->get();

        $summary = [
            'total_sessions' => SopSession::count(),
            'audited_count' => SopAudit::count(),
            'violation_count' => SopAudit::where('result', 'violation')->count(),
            'active_sanctions' => WorkerSanction::where('is_active', true)->count(),
        ];

        return view('admin.sop.audits', compact('sessions', 'randomMode', 'recentSanctions', 'summary'));
    }

    public function storeAudit(Request $request, SopSession $session)
    {
        $validated = $request->validate([
            'result' => 'required|in:pass,needs_coaching,violation',
            'photo_quality_score' => 'required|integer|min:1|max:5',
            'checklist_accuracy_score' => 'required|integer|min:1|max:5',
            'notes' => 'nullable|string|max:1000',
        ]);

        $admin = Auth::guard('admin')->user();

        SopAudit::create([
            'sop_session_id' => $session->id,
            'admin_id' => $admin->id,
            'result' => $validated['result'],
            'photo_quality_score' => $validated['photo_quality_score'],
            'checklist_accuracy_score' => $validated['checklist_accuracy_score'],
            'notes' => $validated['notes'] ?? null,
        ]);

        $worker = Worker::find($session->worker_id);
        if ($worker) {
            $this->levelService->recalculate($worker);
        }

        return back()->with('success', "Hasil audit SOP untuk sesi #{$session->id_transaksi} berhasil dicatat dan skor kepatuhan Mitra ART diperbarui.");
    }

    public function storeSanction(Request $request, Worker $worker)
    {
        $validated = $request->validate([
            'level' => 'required|in:peringatan,suspend,blokir',
            'reason' => 'required|string|min:5|max:1000',
            'suspend_days' => 'nullable|integer|min:1|max:90',
        ]);

        $admin = Auth::guard('admin')->user();
        $expiresAt = null;

        if ($validated['level'] === 'suspend') {
            $days = (int) ($validated['suspend_days'] ?? 7);
            $expiresAt = Carbon::now()->addDays($days);
            $worker->update(['suspended_until' => $expiresAt]);
        } elseif ($validated['level'] === 'blokir') {
            $worker->update([
                'status_worker' => 'NONAKTIF',
                'suspended_until' => null,
            ]);
        }

        WorkerSanction::create([
            'worker_id' => $worker->id,
            'admin_id' => $admin->id,
            'level' => $validated['level'],
            'reason' => trim($validated['reason']),
            'expires_at' => $expiresAt,
            'is_active' => true,
        ]);

        $this->levelService->recalculate($worker);

        $levelLabel = strtoupper($validated['level']);
        return back()->with('success', "Sanksi bertingkat ({$levelLabel}) berhasil diterapkan kepada Mitra {$worker->fullname}.");
    }
}
