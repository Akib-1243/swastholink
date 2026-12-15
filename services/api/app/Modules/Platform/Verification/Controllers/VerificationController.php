<?php

declare(strict_types=1);

namespace App\Modules\Platform\Verification\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Verification\Requests\SubmitVerificationRequest;
use App\Modules\Platform\Verification\Resources\VerificationResource;
use App\Modules\Platform\Verification\Services\VerificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class VerificationController
{
    public function __construct(
        private readonly VerificationService $verifications,
        private readonly AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $perPage = min(max((int) $request->integer('perPage', 20), 1), 100);
        $page = max((int) $request->integer('page', 1), 1);
        $filters = $request->validate([
            'status' => ['sometimes', 'string', 'in:submitted,approved,rejected'],
            'subjectType' => ['sometimes', 'string', 'in:professional,organization'],
        ]);

        $paginator = $this->verifications->paginateForUser($user, $page, $perPage, $filters['status'] ?? null, $filters['subjectType'] ?? null);

        return response()->json([
            'data' => VerificationResource::collection($paginator->items())->resolve($request),
            'meta' => [
                'page' => $paginator->currentPage(),
                'perPage' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ]);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $vr = $this->verifications->findVisibleForUser($user, $id);

        return response()->json((new VerificationResource($vr))->resolve($request));
    }

    public function store(SubmitVerificationRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $validated = $request->validated();

        $vr = $this->verifications->submit(
            $user,
            (string) $validated['subjectType'],
            (string) $validated['subjectId'],
            $validated['credential'] ?? null,
        );

        $this->audit->record($request, 'verification.submit', 'verification_request', $vr->id, 'success', $user->id);

        return response()->json((new VerificationResource($vr))->resolve($request), 201);
    }

    public function approve(Request $request, string $id): JsonResponse
    {
        $validated = $request->validate(['reasonCode' => ['nullable', 'string', 'in:verified_synthetic']]);

        /** @var User $reviewer */
        $reviewer = $request->user();
        $updated = $this->verifications->decide($reviewer, $id, 'approved', isset($validated['reasonCode']) ? (string) $validated['reasonCode'] : null);

        $this->audit->record($request, 'verification.approved', 'verification_request', $updated->id, 'success', $reviewer->id, null, $updated->reason_code);

        return response()->json((new VerificationResource($updated))->resolve($request));
    }

    public function reject(Request $request, string $id): JsonResponse
    {
        $validated = $request->validate(['reasonCode' => ['required', 'string', 'in:incomplete,invalid_document,duplicate,expired,policy_violation']]);

        /** @var User $reviewer */
        $reviewer = $request->user();
        $updated = $this->verifications->decide($reviewer, $id, 'rejected', (string) $validated['reasonCode']);

        $this->audit->record($request, 'verification.rejected', 'verification_request', $updated->id, 'success', $reviewer->id, null, $updated->reason_code);

        return response()->json((new VerificationResource($updated))->resolve($request));
    }
}
