<?php

namespace App\Services;

use App\Models\SopAudit;
use App\Models\SopSession;
use App\Models\Worker;
use App\Models\WorkerSanction;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;

class WorkerSopLevelService
{
    /**
     * Hitung ulang skor kepatuhan SOP & Level ART ('Baru' | 'Terpercaya' | 'Pro').
     */
    public function recalculate(Worker $worker): array
    {
        if (!Schema::hasColumn('workers', 'sop_level') || !Schema::hasTable('sop_sessions')) {
            return ['level' => 'Baru', 'score' => 0.0];
        }

        $completedSessions = SopSession::with(['evidences', 'checklistItems', 'reworkRequests'])
            ->where('worker_id', $worker->id)
            ->whereIn('status', ['approved', 'auto_approved'])
            ->get();

        $completedCount = $completedSessions->count();

        if ($completedCount === 0) {
            $worker->update([
                'sop_level' => 'Baru',
                'sop_compliance_score' => 0,
            ]);
            return ['level' => 'Baru', 'score' => 0.0];
        }

        $sessionScores = [];
        foreach ($completedSessions as $session) {
            $score = 100.0;

            if (!$session->checked_in_at || !$session->checked_out_at) {
                $score -= 20;
            }

            if ($session->allow_area_photo) {
                $hasBefore = $session->evidences->where('phase', 'before')->isNotEmpty();
                $hasAfter = $session->evidences->where('phase', 'after')->isNotEmpty();
                if (!$hasBefore || !$hasAfter) {
                    $score -= 25;
                }
            }

            $checklistPct = $session->checklistCompletionPercent();
            if ($checklistPct < 100) {
                $score -= (100 - $checklistPct) * 0.3;
            }

            $reworkCount = $session->reworkRequests->count();
            if ($reworkCount > 0) {
                $score -= min(20, $reworkCount * 7);
            }

            $sessionScores[] = max(0, $score);
        }

        $avgScore = round(array_sum($sessionScores) / count($sessionScores), 2);

        $recentViolations = Schema::hasTable('sop_audits')
            ? SopAudit::whereHas('session', fn ($q) => $q->where('worker_id', $worker->id))
                ->where('result', 'violation')
                ->where('created_at', '>=', Carbon::now()->subDays(90))
                ->count()
            : 0;

        $activeSanctions = Schema::hasTable('worker_sanctions')
            ? WorkerSanction::where('worker_id', $worker->id)
                ->where('is_active', true)
                ->where(function ($q) {
                    $q->whereNull('expires_at')->orWhere('expires_at', '>', Carbon::now());
                })
                ->count()
            : 0;

        if ($recentViolations > 0) {
            $avgScore = max(0, round($avgScore - ($recentViolations * 15), 2));
        }

        $avgRating = $worker->ratings()->count() > 0 ? (float) $worker->ratings()->avg('rating') : 5.0;

        if ($completedCount >= 10 && $avgScore >= 95 && $avgRating >= 4.7 && $recentViolations === 0 && $activeSanctions === 0) {
            $level = 'Pro';
        } elseif ($completedCount >= 3 && $avgScore >= 85 && $avgRating >= 4.3 && $activeSanctions === 0) {
            $level = 'Terpercaya';
        } else {
            $level = 'Baru';
        }

        $worker->update([
            'sop_level' => $level,
            'sop_compliance_score' => $avgScore,
        ]);

        return ['level' => $level, 'score' => $avgScore];
    }

    public static function badgeMeta(?string $level): array
    {
        return match ($level) {
            'Pro' => [
                'label' => 'ART Pro SOP',
                'classes' => 'bg-ocean-700 text-white border-ocean-800',
            ],
            'Terpercaya' => [
                'label' => 'ART Terpercaya',
                'classes' => 'bg-sage-100 text-sage-800 border-sage-200',
            ],
            default => [
                'label' => 'ART Baru',
                'classes' => 'bg-ocean-50 text-ocean-800 border-ocean-200',
            ],
        };
    }
}
