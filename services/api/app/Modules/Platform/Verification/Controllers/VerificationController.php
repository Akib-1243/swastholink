<?php

declare(strict_types=1);

namespace App\Modules\Platform\Verification\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Memberships\Models\Membership;
use App\Modules\Platform\Verification\Models\VerificationRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class VerificationController
{
    public function __construct(
        private readonly CapabilityResolver $capabilities,
        private readonly AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $perPage = min(max((int) $request->integer('perPage', 20), 1), 100);
        $page = max((int) $request->integer('page', 1), 1);

        $canReview = $this->capabilities->hasPlatformCapability($user, 'verification.read.scoped');

        $query = VerificationRequest::query()->orderByDesc('created_at')->orderBy('id');
        if (! $canReview) {
            $query->where('requested_by', $user->id);
        }

        $paginator = $query->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'data' => collect($paginator->items())->map(fn (VerificationRequest $vr): array => $this->serialize($vr))->values()->all(),
            'meta' => [
                'page' => $paginator->currentPage(),
                'perPage' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ]);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        if (! Str::isUuid($id)) {
            abort(404, 'Verification request not found.');
        }

        /** @var User $user */
        $user = $request->user();
        $vr = VerificationRequest::query()->find($id);

        if (! $vr instanceof VerificationRequest) {
            abort(404, 'Verification request not found.');
        }

        $canReview = $this->capabilities->hasPlatformCapability($user, 'verification.read.scoped');
        if (! $canReview && $vr->requested_by !== $user->id) {
            abort(404, 'Verification request not found.');
        }

        return response()->json($this->serialize($vr));
    }

    public function store(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $validated = $request->validate([
            'subjectType' => ['required', 'string', 'in:professional,organization'],
            'subjectId' => ['required', 'string'],
        ]);

        if ($validated['subjectType'] === 'professional') {
            if ((string) $user->id !== (string) $validated['subjectId'] || ! $user->professional()->exists()) {
                abort(403, 'You may only submit verification for your own professional profile.');
            }

            $credential = $user->professional()->first()?->credentials()->latest()->first();

            $vr = VerificationRequest::query()->create([
                'subject_user_id' => $user->id,
                'professional_credential_id' => $credential?->id,
                'requested_by' => $user->id,
                'status' => 'submitted',
                'version' => 1,
            ]);
        } else {
            if (! Str::isUuid((string) $validated['subjectId'])) {
                abort(422, 'Invalid organization identifier.');
            }

            $ownsOrg = Membership::query()
                ->where('user_id', $user->id)
                ->where('status', 'active')
                ->whereHas('workspace', fn ($q) => $q->where('organization_id', $validated['subjectId']))
                ->whereHas('roles', fn ($q) => $q->where('code', 'workspace_owner'))
                ->exists();

            if (! $ownsOrg) {
                abort(403, 'You may only submit verification for an organization you own.');
            }

            $vr = VerificationRequest::query()->create([
                'organization_id' => (string) $validated['subjectId'],
                'requested_by' => $user->id,
                'status' => 'submitted',
                'version' => 1,
            ]);
        }

        $this->audit->record($request, 'verification.submit', 'verification_request', $vr->id, 'success', $user->id);

        return response()->json($this->serialize($vr), 201);
    }

    public function approve(Request $request, string $id): JsonResponse
    {
        return $this->decide($request, $id, 'approved');
    }

    public function reject(Request $request, string $id): JsonResponse
    {
        return $this->decide($request, $id, 'rejected');
    }

    private function decide(Request $request, string $id, string $decision): JsonResponse
    {
        if (! Str::isUuid($id)) {
            abort(404, 'Verification request not found.');
        }

        /** @var User $reviewer */
        $reviewer = $request->user();
        if (! $this->capabilities->hasPlatformCapability($reviewer, 'verification.review')) {
            abort(403, 'Not authorized to review verification requests.');
        }

        $rules = $decision === 'rejected'
            ? ['reasonCode' => ['required', 'string', 'max:100']]
            : ['reasonCode' => ['nullable', 'string', 'max:100']];
        $validated = $request->validate($rules);

        $updated = DB::transaction(function () use ($id, $reviewer, $decision, $validated): VerificationRequest {
            $vr = VerificationRequest::query()->lockForUpdate()->find($id);
            if (! $vr instanceof VerificationRequest) {
                abort(404, 'Verification request not found.');
            }

            if ($vr->requested_by === $reviewer->id) {
                abort(403, 'Self-approval of verification requests is forbidden.');
            }

            if ($vr->status !== 'submitted') {
                abort(409, 'Verification request has already been decided.');
            }

            $vr->update([
                'status' => $decision,
                'reviewer_id' => $reviewer->id,
                'decision_at' => now(),
                'reason_code' => $validated['reasonCode'] ?? null,
                'version' => $vr->version + 1,
            ]);

            if ($decision === 'approved') {
                if ($vr->professionalCredential !== null) {
                    $vr->professionalCredential->update(['status' => 'verified']);
                    $vr->professionalCredential->professional?->update(['publication_status' => 'published']);
                } elseif ($vr->organization !== null) {
                    $vr->organization->healthcareOrganization?->update(['publication_status' => 'published']);
                }
            } elseif ($vr->professionalCredential !== null) {
                $vr->professionalCredential->update(['status' => 'rejected']);
            }

            return $vr->refresh();
        });

        $this->audit->record($request, "verification.{$decision}", 'verification_request', $updated->id, 'success', $reviewer->id, null, $updated->reason_code);

        return response()->json($this->serialize($updated));
    }

    /**
     * @return array<string, mixed>
     */
    private function serialize(VerificationRequest $vr): array
    {
        return [
            'id' => $vr->id,
            'subjectType' => $vr->organization_id !== null ? 'organization' : 'professional',
            'subjectId' => $vr->organization_id ?? (string) $vr->subject_user_id,
            'professionalCredentialId' => $vr->professional_credential_id,
            'status' => $vr->status,
            'reasonCode' => $vr->reason_code,
            'decisionAt' => $vr->decision_at?->toIso8601ZuluString(),
            'createdAt' => $vr->created_at?->toIso8601ZuluString(),
        ];
    }
}
