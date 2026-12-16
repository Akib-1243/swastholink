<?php

declare(strict_types=1);

namespace App\Modules\Platform\AccessManagement\Controllers;

use App\Modules\Platform\AccessManagement\Actions\CreateAccessReview;
use App\Modules\Platform\AccessManagement\Actions\UpdateAccessReview;
use App\Modules\Platform\AccessManagement\Enums\AccessReviewDecision;
use App\Modules\Platform\AccessManagement\Models\AccessReview;
use App\Modules\Platform\AccessManagement\Queries\AccessReviewQuery;
use App\Modules\Platform\AccessManagement\Requests\StoreAccessReviewRequest;
use App\Modules\Platform\AccessManagement\Requests\UpdateAccessReviewRequest;
use App\Modules\Platform\AccessManagement\Resources\AccessReviewResource;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

final class AccessReviewController
{
    public function __construct(private AccessReviewQuery $reviews) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'workspaceId' => ['sometimes', 'nullable', 'uuid'],
            'membershipId' => ['sometimes', 'nullable', 'uuid'],
            'decision' => ['sometimes', 'nullable', Rule::enum(AccessReviewDecision::class)],
        ]);

        return Page::response($request, $this->reviews->paginate($request->user(), $filters, Page::size($request)), AccessReviewResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->reviews->visibleTo($request->user())->findOrFail($id));
    }

    public function store(StoreAccessReviewRequest $request, CreateAccessReview $create): JsonResponse
    {
        return $this->respond($request, $create->handle($request), 201);
    }

    public function update(UpdateAccessReviewRequest $request, string $id, UpdateAccessReview $update): JsonResponse
    {
        $review = $this->reviews->visibleTo($request->user())->findOrFail($id);
        $update->handle($request, $review);

        return $this->respond($request, $review);
    }

    private function respond(Request $request, AccessReview $review, int $status = 200): JsonResponse
    {
        return response()->json((new AccessReviewResource($review->load(['membership.user', 'reviewer'])))->resolve($request), $status);
    }
}
