<?php

declare(strict_types=1);

namespace App\Modules\Platform\Verification\Services;

use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Memberships\Services\OrganizationMembershipService;
use App\Modules\Platform\Organizations\Models\Organization;
use App\Modules\Platform\Verification\Events\VerificationDecided;
use App\Modules\Platform\Verification\Models\VerificationRequest;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class VerificationService
{
    public function __construct(
        private readonly CapabilityResolver $capabilities,
        private readonly OrganizationMembershipService $memberships,
    ) {}

    /**
     * @return LengthAwarePaginator<int, VerificationRequest>
     */
    public function paginateForUser(User $user, int $page = 1, int $perPage = 20, ?string $status = null, ?string $subjectType = null): LengthAwarePaginator
    {
        $canReview = $this->capabilities->hasPlatformCapability($user, 'verification.read.scoped');
        $query = VerificationRequest::query()->with(VerificationRequest::SUBJECT)
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($subjectType, fn ($q) => $subjectType === 'organization'
                ? $q->whereNotNull('organization_id') : $q->whereNull('organization_id'))
            // Waiting work is reviewed oldest first; history reads newest first.
            ->orderBy('created_at', $status === 'submitted' ? 'asc' : 'desc')->orderBy('id');

        if (! $canReview) {
            $query->where('requested_by', $user->id);
        }

        return $query->paginate($perPage, ['*'], 'page', $page);
    }

    public function findVisibleForUser(User $user, string $id): VerificationRequest
    {
        if (! Str::isUuid($id)) {
            abort(404, 'Verification request not found.');
        }

        $vr = VerificationRequest::query()->find($id);
        if (! $vr instanceof VerificationRequest) {
            abort(404, 'Verification request not found.');
        }

        $canReview = $this->capabilities->hasPlatformCapability($user, 'verification.read.scoped');
        if (! $canReview && $vr->requested_by !== $user->id) {
            abort(404, 'Verification request not found.');
        }

        return $vr;
    }

    /** @param array{issuer: string, credentialType: string, identifier: string}|null $credential */
    public function submit(User $user, string $subjectType, string $subjectId, ?array $credential = null): VerificationRequest
    {
        return DB::transaction(fn (): VerificationRequest => $this->createRequest($user, $subjectType, $subjectId, $credential));
    }

    /** @param array{issuer: string, credentialType: string, identifier: string}|null $corrected */
    private function createRequest(User $user, string $subjectType, string $subjectId, ?array $corrected): VerificationRequest
    {
        if ($subjectType === 'professional') {
            if ((string) $user->id !== $subjectId || ! $user->professional()->exists()) {
                abort(403, 'You may only submit verification for your own professional profile.');
            }

            // Locking the subject row serializes concurrent submissions for it.
            $professional = $user->professional()->lockForUpdate()->firstOrFail();
            $this->ensureNoneAwaitingReview('subject_user_id', $user->id);
            $credential = $corrected === null ? $professional->credentials()->latest()->first() : $professional->credentials()->create([
                'issuer' => trim($corrected['issuer']),
                'credential_type' => $corrected['credentialType'],
                'identifier' => trim($corrected['identifier']),
                'status' => 'pending',
            ]);

            return VerificationRequest::query()->create([
                'subject_user_id' => $user->id,
                'professional_credential_id' => $credential?->id,
                'requested_by' => $user->id,
                'status' => 'submitted',
                'version' => 1,
            ]);
        }

        if (! Str::isUuid($subjectId)) {
            abort(422, 'Invalid organization identifier.');
        }

        if (! $this->memberships->ownsOrganization($user, $subjectId)) {
            abort(403, 'You may only submit verification for an organization you own.');
        }

        Organization::query()->whereKey($subjectId)->lockForUpdate()->first();
        $this->ensureNoneAwaitingReview('organization_id', $subjectId);

        return VerificationRequest::query()->create([
            'organization_id' => $subjectId,
            'requested_by' => $user->id,
            'status' => 'submitted',
            'version' => 1,
        ]);
    }

    private function ensureNoneAwaitingReview(string $subjectColumn, int|string $subjectId): void
    {
        abort_if(
            VerificationRequest::query()->where($subjectColumn, $subjectId)->where('status', 'submitted')->exists(),
            409,
            'A verification request is already awaiting review.',
        );
    }

    public function decide(User $reviewer, string $id, string $decision, ?string $reasonCode): VerificationRequest
    {
        if (! Str::isUuid($id)) {
            abort(404, 'Verification request not found.');
        }

        if (! $this->capabilities->hasPlatformCapability($reviewer, 'verification.review')) {
            abort(403, 'Not authorized to review verification requests.');
        }

        return DB::transaction(function () use ($id, $reviewer, $decision, $reasonCode): VerificationRequest {
            $vr = VerificationRequest::query()->lockForUpdate()->find($id);
            if (! $vr instanceof VerificationRequest) {
                abort(404, 'Verification request not found.');
            }

            if ($vr->organization_id !== null) {
                abort_unless(Organization::query()->whereKey($vr->organization_id)->where('status', 'active')->exists(), 409);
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
                'reason_code' => $reasonCode,
                'version' => $vr->version + 1,
            ]);

            event(new VerificationDecided(
                verificationRequestId: $vr->id,
                decision: $decision,
                professionalCredentialId: $vr->professional_credential_id,
                organizationId: $vr->organization_id,
            ));

            return $vr->refresh();
        });
    }
}
