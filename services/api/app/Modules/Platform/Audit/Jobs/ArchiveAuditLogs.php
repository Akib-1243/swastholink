<?php

declare(strict_types=1);

namespace App\Modules\Platform\Audit\Jobs;

use App\Modules\Platform\Audit\Services\AuditIntegrityService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

/** Seal finished days. Events stay in place: retention is not approved, so nothing is removed. */
final class ArchiveAuditLogs implements ShouldQueue
{
    use Queueable;

    public function handle(AuditIntegrityService $integrity): void
    {
        $integrity->seal();
    }
}
