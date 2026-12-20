<?php

declare(strict_types=1);

namespace App\Modules\Governance\AIGovernance\Controllers;

use App\Modules\Governance\AIGovernance\Actions\CreateAiGovernanceReview;
use App\Modules\Governance\AIGovernance\Policies\AiGovernanceReviewPolicy;
use App\Modules\Governance\AIGovernance\Queries\AiGovernanceReviewQuery;
use App\Modules\Governance\AIGovernance\Requests\StoreAiGovernanceReviewRequest;
use App\Modules\Governance\AIGovernance\Resources\AiGovernanceReviewResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Reads and records the governance decisions for the synthetic AI tasks (SL-API-649 to SL-API-651). */
final class AiGovernanceReviewController
{
    public function __construct(
        private AiGovernanceReviewQuery $reviews,
        private AiGovernanceReviewPolicy $policy,
        private CreateAiGovernanceReview $create,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $this->policy->authorize($request);
        $input = $request->validate([
            'task_type' => ['required', Rule::in(AiGovernanceReviewPolicy::TASKS)],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:50'],
        ]);
        $reviews = $this->reviews->paginate(['taskType' => $input['task_type']], (int) ($input['per_page'] ?? 20));

        return response()->json([
            'items' => array_map(static fn ($review): array => (new AiGovernanceReviewResource($review))->resolve($request), $reviews->items()),
            'total' => $reviews->total(),
        ]);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $this->policy->authorize($request);

        return response()->json((new AiGovernanceReviewResource($this->reviews->findOrFail($id)))->resolve($request));
    }

    public function store(StoreAiGovernanceReviewRequest $request): JsonResponse
    {
        $this->policy->authorize($request);
        $review = $this->create->handle($request, $request->validated());

        return response()->json((new AiGovernanceReviewResource($review))->resolve($request), 201);
    }
}
