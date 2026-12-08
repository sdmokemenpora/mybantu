<?php

namespace App\Console\Commands;

use App\Services\SopWorkflowService;
use Illuminate\Console\Command;

class PurgeExpiredSopEvidenceCommand extends Command
{
    protected $signature = 'sop:purge-expired-evidence';

    protected $description = 'Hapus berkas foto/video bukti kerja SOP yang telah melewati masa retensi privasi 30 hari.';

    public function handle(SopWorkflowService $sopService): int
    {
        $count = $sopService->purgeExpiredEvidences();
        $this->info("Purged {$count} expired SOP evidence file(s).");
        return self::SUCCESS;
    }
}
