<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/** Raised when the private AI service has answered a bounded request. */
final class IntelligenceResultReceived
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(public readonly string $requestId, public readonly string $outputId) {}
}
