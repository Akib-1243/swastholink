<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Actions;

use App\Modules\Intelligence\Assistance\Models\IntelligenceResult;
use Illuminate\Http\Request;

/** Rejects one waiting AI output. The text is never shown again. */
final class RejectIntelligenceResult
{
    public function __construct(private ReviewAiOutput $review) {}

    public function handle(Request $request, string $outputId, int $version, ?string $comment = null): IntelligenceResult
    {
        return $this->review->handle($request, [
            'output_id' => $outputId,
            'version' => $version,
            'decision' => 'rejected',
            'comment' => $comment,
        ]);
    }
}
