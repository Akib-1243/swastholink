<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Actions;

use App\Modules\Intelligence\Assistance\Models\IntelligenceResult;
use App\Modules\Intelligence\Assistance\Services\IntelligenceReviewService;
use Illuminate\Http\Request;

/** Reviews one AI output through the bounded review service. */
final class ReviewAiOutput
{
    public function __construct(private IntelligenceReviewService $reviews) {}

    /**
     * @param  array{output_id: string, version: int, decision: string, corrected_text?: string|null, comment?: string|null}  $input
     */
    public function handle(Request $request, array $input): IntelligenceResult
    {
        return $this->reviews->decide($request, $input);
    }
}
