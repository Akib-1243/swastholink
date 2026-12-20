<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Services;

use App\Modules\Intelligence\Assistance\Models\IntelligenceUsage;
use InvalidArgumentException;

/** Records append-only usage for one AI request. */
final class IntelligenceUsageService
{
    public function record(
        string $aiRequestId,
        ?int $inputTokens,
        ?int $outputTokens,
        ?int $durationMs,
        ?int $costMicro = null,
    ): IntelligenceUsage {
        if (($inputTokens ?? 0) < 0 || ($outputTokens ?? 0) < 0 || ($durationMs ?? 0) < 0) {
            throw new InvalidArgumentException('Usage values must not be negative.');
        }
        /** @var IntelligenceUsage $row */
        $row = IntelligenceUsage::query()->create([
            'ai_request_id' => $aiRequestId,
            'input_tokens' => $inputTokens,
            'output_tokens' => $outputTokens,
            'duration_ms' => $durationMs,
            'cost_micro' => $costMicro,
            'occurred_at' => now(),
        ]);

        return $row;
    }

    /**
     * @return array{events: int, input_tokens: int, output_tokens: int, duration_ms: int, cost_micro: int}
     */
    public function forRequest(string $aiRequestId): array
    {
        $rows = IntelligenceUsage::query()->where('ai_request_id', $aiRequestId)->orderBy('occurred_at')->get();

        return [
            'events' => $rows->count(),
            'input_tokens' => (int) $rows->sum('input_tokens'),
            'output_tokens' => (int) $rows->sum('output_tokens'),
            'duration_ms' => (int) $rows->sum('duration_ms'),
            'cost_micro' => (int) $rows->sum('cost_micro'),
        ];
    }
}
