<?php

declare(strict_types=1);

namespace App\Modules\Privacy\DataRetention\Controllers;

use App\Modules\Privacy\DataRetention\Actions\ReviewRetentionRule;
use App\Modules\Privacy\DataRetention\Enums\RetentionStatus;
use App\Modules\Privacy\DataRetention\Models\RetentionRule;
use App\Modules\Privacy\DataRetention\Policies\RetentionRulePolicy;
use App\Modules\Privacy\DataRetention\Queries\RetentionRuleQuery;
use App\Modules\Privacy\DataRetention\Requests\ReviewRetentionRuleRequest;
use App\Modules\Privacy\DataRetention\Resources\RetentionRuleResource;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

final class RetentionRuleController
{
    public function __construct(private RetentionRuleQuery $rules, private RetentionRulePolicy $policy) {}

    public function index(Request $request): JsonResponse
    {
        abort_unless($this->policy->manage($request->user()), 403);
        $filters = $request->validate([
            'recordKind' => ['sometimes', 'nullable', 'string', 'max:64'],
            'jurisdiction' => ['sometimes', 'nullable', 'string', 'size:2'],
            'status' => ['sometimes', 'nullable', Rule::enum(RetentionStatus::class)],
        ]);

        return Page::response($request, $this->rules->paginate($filters, Page::size($request)), RetentionRuleResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        abort_unless($this->policy->manage($request->user()), 403);

        return $this->respond($request, RetentionRule::query()->findOrFail($id));
    }

    public function review(ReviewRetentionRuleRequest $request, string $id, ReviewRetentionRule $review): JsonResponse
    {
        $rule = RetentionRule::query()->findOrFail($id);
        $review->handle($request, $rule);

        return $this->respond($request, $rule);
    }

    private function respond(Request $request, RetentionRule $rule): JsonResponse
    {
        return response()->json((new RetentionRuleResource($rule->load('approver')))->resolve($request));
    }
}
