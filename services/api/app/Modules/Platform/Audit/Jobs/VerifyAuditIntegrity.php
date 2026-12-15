<?php

declare(strict_types=1);

namespace App\Modules\Platform\Audit\Jobs;

use App\Modules\Platform\Audit\Events\AuditIntegrityViolationDetected;
use App\Modules\Platform\Audit\Exceptions\AuditIntegrityException;
use App\Modules\Platform\Audit\Services\AuditIntegrityService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

/** Compare sealed days with their checkpoints. Fails loudly when they differ. */
final class VerifyAuditIntegrity implements ShouldQueue
{
    use Queueable;

    public function handle(AuditIntegrityService $integrity): void
    {
        $days = $integrity->violations();
        if ($days === []) {
            return;
        }
        AuditIntegrityViolationDetected::dispatch($days);
        throw new AuditIntegrityException('Audit history does not match its checkpoints: '.implode(', ', $days));
    }
}
