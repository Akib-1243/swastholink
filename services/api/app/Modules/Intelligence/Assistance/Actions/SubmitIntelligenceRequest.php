<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Actions;

use App\Modules\Intelligence\Assistance\Models\IntelligenceRequest;
use App\Modules\Intelligence\Assistance\Services\IntelligenceService;
use Illuminate\Http\Request;

/** Submits one bounded request through the IntelligenceService facade. */
final class SubmitIntelligenceRequest
{
    public function __construct(private IntelligenceService $service) {}

    /**
     * @param  array<string, mixed>  $input
     */
    public function handle(Request $request, array $input): IntelligenceRequest
    {
        return $this->service->submit($request, $input);
    }
}
