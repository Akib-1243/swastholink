<?php

declare(strict_types=1);

namespace App\Modules\Platform\Audit\Events;

use Illuminate\Foundation\Events\Dispatchable;

final readonly class AuditIntegrityViolationDetected
{
    use Dispatchable;

    /**
     * @param  list<string>  $days  Days whose events no longer match their checkpoint.
     */
    public function __construct(public array $days) {}
}
