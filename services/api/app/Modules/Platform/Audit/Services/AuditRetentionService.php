<?php

declare(strict_types=1);

namespace App\Modules\Platform\Audit\Services;

use App\Modules\Platform\Audit\Models\AuditEvent;
use Illuminate\Support\Carbon;

/** Aggregate review only. All evidence remains held pending explicit retention approval. */
final class AuditRetentionService
{
    /** @return array{reviewBefore:string,held:int,eligibleForDeletion:int} */
    public function review(Carbon $demoEnd): array
    {
        $boundary = now()->subDays(30)->min($demoEnd);

        return ['reviewBefore' => $boundary->toIso8601ZuluString(),
            'held' => AuditEvent::query()->where('occurred_at', '<', $boundary)->count(), 'eligibleForDeletion' => 0];
    }
}
