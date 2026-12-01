<?php

namespace App\Console\Commands;

use App\Services\SopWorkflowService;
use Illuminate\Console\Command;

class AutoApproveSopSessionsCommand extends Command
{
    protected $signature = 'sop:auto-approve';

    protected $description = 'Setujui otomatis sesi SOP yang melewati batas konfirmasi 24 jam tanpa komplain terbuka.';

    public function handle(SopWorkflowService $sopService): int
    {
        $count = $sopService->autoApproveExpiredSessions();
        $this->info("Auto-approved {$count} SOP session(s).");
        return self::SUCCESS;
    }
}
