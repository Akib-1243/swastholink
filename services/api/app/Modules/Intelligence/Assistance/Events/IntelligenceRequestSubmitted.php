<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/** Raised when a bounded intelligence request has been accepted and queued. */
final class IntelligenceRequestSubmitted
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(public readonly string $requestId, public readonly string $taskType) {}
}
