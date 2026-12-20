<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Controllers;

use App\Modules\Intelligence\Assistance\Models\IntelligenceRequest;
use App\Modules\Intelligence\Assistance\Models\IntelligenceResult;
use App\Modules\Intelligence\Assistance\Policies\IntelligenceResultPolicy;
use App\Modules\Intelligence\Assistance\Resources\IntelligenceResultResource;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** Lists and shows the AI outputs a person requested. Encrypted text never leaves here. */
final class IntelligenceResultController
{
    public function __construct(private IntelligenceResultPolicy $policy) {}

    public function index(Request $request): JsonResponse
    {
        /** @var User $actor */
        $actor = $request->user();
        abort_unless($actor->hasVerifiedEmail(), 403);
        $page = $request->validate(['page' => 'sometimes|integer|min:1|max:10000'])['page'] ?? 1;
        $results = IntelligenceResult::query()
            ->whereIn('ai_request_id', IntelligenceRequest::query()->where('requester_id', $actor->id)->select('id'))
            ->orderByDesc('generated_at')
            ->simplePaginate(20, ['*'], 'page', (int) $page);

        return response()->json([
            'items' => array_map(
                static fn (IntelligenceResult $result): array => (new IntelligenceResultResource($result))->resolve($request),
                $results->items(),
            ),
            'more' => $results->hasMorePages(),
        ]);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        /** @var User $actor */
        $actor = $request->user();
        abort_unless($actor->hasVerifiedEmail(), 403);
        /** @var IntelligenceResult $result */
        $result = IntelligenceResult::query()->findOrFail($id);
        $requesterId = IntelligenceRequest::query()->whereKey($result->ai_request_id)->value('requester_id');
        abort_unless($this->policy->view($actor, (string) $requesterId), 404);

        return response()->json((new IntelligenceResultResource($result))->resolve($request));
    }
}
