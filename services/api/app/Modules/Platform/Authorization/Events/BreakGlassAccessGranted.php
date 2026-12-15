<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Events;

use App\Modules\Platform\Authorization\Models\BreakGlassAccess;
use Illuminate\Foundation\Events\Dispatchable;

final readonly class BreakGlassAccessGranted
{
    use Dispatchable;

    public function __construct(public BreakGlassAccess $access) {}
}
