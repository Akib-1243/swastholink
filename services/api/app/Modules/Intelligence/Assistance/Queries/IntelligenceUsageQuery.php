<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Queries;

use App\Modules\Intelligence\Assistance\Models\IntelligenceRequest;
use App\Modules\Intelligence\Assistance\Models\IntelligenceUsage;
use App\Modules\Intelligence\Assistance\Services\IntelligenceUsageService;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** Reads the usage records for the requests a person may see. */
final class IntelligenceUsageQuery
{
    public function __construct(private IntelligenceUsageService $service) {}

    /**
     * @return Builder<IntelligenceUsage>
     */
    public function visibleTo(User $user): Builder
    {
        return IntelligenceUsage::query()->whereIn('ai_request_id', function ($sub) use ($user): void {
            $sub->select('id')->from('ai_requests')->where('requester_id', $user->id);
        });
    }

    /**
     * @return array<string, int|string>
     */
    public function summarise(User $user, ?string $aiRequestId = null): array
    {
        if ($aiRequestId !== null) {
            abort_unless(IntelligenceRequest::query()->whereKey($aiRequestId)->where('requester_id', $user->id)->exists(), 404);

            return ['ai_request_id' => $aiRequestId, ...$this->service->forRequest($aiRequestId)];
        }
        $rows = $this->visibleTo($user)->get();

        return [
            'events' => $rows->count(),
            'input_tokens' => (int) $rows->sum('input_tokens'),
            'output_tokens' => (int) $rows->sum('output_tokens'),
            'duration_ms' => (int) $rows->sum('duration_ms'),
            'cost_micro' => (int) $rows->sum('cost_micro'),
        ];
    }

    /**
     * @return LengthAwarePaginator<int, IntelligenceUsage>
     */
    public function paginate(User $user, int $perPage = 20): LengthAwarePaginator
    {
        return $this->visibleTo($user)->orderByDesc('occurred_at')->paginate($perPage);
    }
}
