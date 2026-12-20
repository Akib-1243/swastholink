<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Actions;

use App\Modules\Intelligence\Assistance\Models\IntelligenceResult;
use Illuminate\Http\Request;

/** Approves one waiting AI output, optionally with a corrected text. */
final class ApproveIntelligenceResult
{
    public function __construct(private ReviewAiOutput $review) {}

    public function handle(Request $request, string $outputId, int $version, ?string $correctedText = null): IntelligenceResult
    {
        return $this->review->handle($request, [
            'output_id' => $outputId,
            'version' => $version,
            'decision' => 'approved',
            'corrected_text' => $correctedText,
        ]);
    }
}
