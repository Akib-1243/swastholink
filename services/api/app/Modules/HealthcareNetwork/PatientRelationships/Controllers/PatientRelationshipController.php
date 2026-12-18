<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\PatientRelationships\Controllers;

use App\Modules\HealthcareNetwork\PatientRelationships\Enums\RelationshipStatus;
use App\Modules\HealthcareNetwork\PatientRelationships\Requests\AnswerRelationshipInvitationRequest;
use App\Modules\HealthcareNetwork\PatientRelationships\Requests\WithdrawRelationshipRequest;
use App\Modules\HealthcareNetwork\PatientRelationships\Services\RelationshipInvitationService;
use App\Modules\PersonalHealth\FamilyHealth\Models\FamilyMember;
use App\Modules\PersonalHealth\FamilyHealth\Models\PatientDelegate;
use App\Modules\PersonalHealth\FamilyHealth\Requests\StorePatientDelegateRequest;
use App\Modules\PersonalHealth\FamilyHealth\Resources\PatientDelegateResource;
use App\Modules\PersonalHealth\FamilyHealth\Services\FamilyMemberService;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Shared\Http\Page;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

/** The people a patient allows to act for them. */
final class PatientRelationshipController
{
    public function index(Request $request, FamilyMemberService $service): JsonResponse
    {
        $patient = $service->ownPatient($request->user());

        // Without a filter the list is what it always was. The filter is how
        // the patient sees the invitations that were not answered.
        $status = $request->validate([
            'status' => ['sometimes', 'string', Rule::in([
                RelationshipStatus::Pending->value,
                RelationshipStatus::Accepted->value,
                RelationshipStatus::Declined->value,
                RelationshipStatus::Expired->value,
                RelationshipStatus::Revoked->value,
                RelationshipStatus::Legacy->value,
            ])],
        ])['status'] ?? null;

        $query = PatientDelegate::query()->with('familyMember')
            ->where('patient_id', $patient->id);

        if ($status !== null) {
            $query = $this->filterByStatus($query, $status);
        } else {
            $query = $query->whereNull('revoked_at');
        }

        $page = $query->orderBy('created_at')->orderBy('id')->paginate(Page::size($request));

        return Page::response($request, $page, PatientDelegateResource::class);
    }

    /**
     * Filters the history by the status the API reports.
     *
     * The filter has to agree with `PatientDelegate::relationshipStatus()`,
     * because that is the status the row is shown with. A pending invitation
     * whose deadline has passed reads as `expired`, so a filter on `pending`
     * must leave it out and a filter on `expired` must find it. The deadline is
     * therefore part of the filter and not only of the row's own status.
     *
     * @param  Builder<PatientDelegate>  $query
     * @return Builder<PatientDelegate>
     */
    private function filterByStatus(Builder $query, string $status): Builder
    {
        if ($status === RelationshipStatus::Legacy->value) {
            return $query->whereNull('status');
        }

        // An expired invitation is a pending invitation whose deadline has
        // passed. It is never stored as `expired`, because no job closes it.
        if ($status === RelationshipStatus::Expired->value) {
            return $query->where('status', RelationshipStatus::Pending->value)
                ->whereNotNull('expires_at')
                ->where('expires_at', '<', now());
        }

        // A pending invitation is one the invitee can still answer, so an
        // invitation that has run out of time is not pending.
        if ($status === RelationshipStatus::Pending->value) {
            return $query->where('status', RelationshipStatus::Pending->value)
                ->where(function (Builder $pending): void {
                    $pending->whereNull('expires_at')->orWhere('expires_at', '>=', now());
                });
        }

        return $query->where('status', $status);
    }

    public function show(Request $request, FamilyMemberService $service, string $id): JsonResponse
    {
        $patient = $service->ownPatient($request->user());
        $delegate = PatientDelegate::query()->with('familyMember')
            ->where('patient_id', $patient->id)->whereNull('revoked_at')->findOrFail($id);

        return response()->json((new PatientDelegateResource($delegate))->resolve($request));
    }

    public function store(StorePatientDelegateRequest $request, FamilyMemberService $service, AuditService $audit): JsonResponse
    {
        $patient = $service->ownPatient($request->user());
        $data = $request->validated();

        $member = FamilyMember::query()->where('patient_id', $patient->id)
            ->whereNull('revoked_at')->findOrFail($data['familyMemberId']);

        // An invitation addressed to an account waits for that account to
        // answer it. Without one there is nobody to answer, so the row is
        // recorded directly and it is not an invitation.
        $delegateUserId = $data['delegateUserId'] ?? null;
        $invites = $delegateUserId !== null;

        $delegate = PatientDelegate::query()->create([
            'patient_id' => $patient->id,
            'family_member_id' => $member->id,
            'delegate_user_id' => $delegateUserId,
            'relationship_type' => $data['relationshipType'],
            'valid_from' => Carbon::parse($data['validFrom'])->utc(),
            'valid_until' => isset($data['validUntil']) ? Carbon::parse($data['validUntil'])->utc() : null,
            'status' => $invites ? RelationshipStatus::Pending->value : null,
            'invitation_sent_at' => $invites ? now() : null,
            'expires_at' => $invites ? now()->addDays(RelationshipInvitationService::INVITATION_WINDOW_DAYS) : null,
        ]);

        if ($invites) {
            $audit->record($request, 'patient_delegate.invite', 'patient_delegate', $delegate->id);
        } else {
            $audit->record($request, 'patient_delegate.create', 'patient_delegate', $delegate->id);
        }

        return response()->json((new PatientDelegateResource($delegate->load('familyMember')))->resolve($request), 201);
    }

    /**
     * The patient withdraws a relationship.
     *
     * The withdrawal uses the same row-locking and version discipline as an
     * answer, so a retry and a competing request cannot withdraw twice.
     */
    public function revoke(
        WithdrawRelationshipRequest $request,
        FamilyMemberService $service,
        RelationshipInvitationService $invitations,
        AuditService $audit,
        string $id
    ): JsonResponse {
        $patient = $service->ownPatient($request->user());

        $version = $request->validated('version');
        $withdrawal = $invitations->withdraw(
            $patient->id,
            $id,
            $version === null ? null : (int) $version
        );

        // A retried withdrawal returns the record that is already there, so the
        // audit event is written once, by the request that recorded it.
        if ($withdrawal->recorded) {
            $audit->record($request, 'patient_delegate.revoke', 'patient_delegate', $withdrawal->invitation->id);
        }

        return response()->json((new PatientDelegateResource($withdrawal->invitation->load('familyMember')))->resolve($request));
    }

    /** The named invitee accepts the invitation. */
    public function accept(
        AnswerRelationshipInvitationRequest $request,
        RelationshipInvitationService $invitations,
        AuditService $audit,
        string $id
    ): JsonResponse {
        $actor = $request->user();
        abort_unless($actor->hasVerifiedEmail(), 403, 'Verify your email address first.');

        $decision = $invitations->accept($actor, $id, (int) $request->validated('version'));

        // A retried answer returns the record that is already there, so the
        // audit event is written once, by the request that recorded it.
        if ($decision->recorded) {
            $audit->record($request, 'patient_delegate.accept', 'patient_delegate', $decision->invitation->id);
        }

        return response()->json((new PatientDelegateResource($decision->invitation->load('familyMember')))->resolve($request));
    }

    /** The named invitee declines the invitation. */
    public function decline(
        AnswerRelationshipInvitationRequest $request,
        RelationshipInvitationService $invitations,
        AuditService $audit,
        string $id
    ): JsonResponse {
        $actor = $request->user();
        abort_unless($actor->hasVerifiedEmail(), 403, 'Verify your email address first.');

        $decision = $invitations->decline($actor, $id, (int) $request->validated('version'));

        if ($decision->recorded) {
            $audit->record($request, 'patient_delegate.decline', 'patient_delegate', $decision->invitation->id);
        }

        return response()->json((new PatientDelegateResource($decision->invitation->load('familyMember')))->resolve($request));
    }
}
