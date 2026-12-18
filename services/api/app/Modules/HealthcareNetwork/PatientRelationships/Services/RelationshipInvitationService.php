<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\PatientRelationships\Services;

use App\Modules\HealthcareNetwork\PatientRelationships\Enums\RelationshipStatus;
use App\Modules\PersonalHealth\FamilyHealth\Models\PatientDelegate;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Support\Carbon;

/**
 * The invitation lifecycle of a patient relationship.
 *
 * An accepted relationship records that the invitee agreed to it. It grants no
 * access, no authority and no consent, so nothing here touches the consent or
 * the clinical tables.
 *
 * A row that predates the invitation lifecycle keeps a null status and is never
 * answerable. It was never sent to anybody, so there is nothing to accept.
 */
final class RelationshipInvitationService
{
    /** How long the invitee has to answer. The product default for synthetic verification. */
    public const INVITATION_WINDOW_DAYS = 7;

    /**
     * The invitation addressed to the signed-in account.
     *
     * The invitee is the account named on the row. The account's own id comes
     * from the session, never from the request.
     */
    public function findInvitationFor(User $actor, string $id): PatientDelegate
    {
        $invitation = PatientDelegate::query()->with('familyMember')
            ->whereKey($id)
            ->whereNotNull('invitation_sent_at')
            ->whereNotNull('status')
            ->firstOrFail();

        // An invitation for somebody else is not found, so the response does
        // not confirm that it exists.
        abort_unless($invitation->delegate_user_id === $actor->getKey(), 404);

        return $invitation;
    }

    /**
     * Accepts the invitation.
     *
     * The row is locked and the decision is applied as a conditional update, so
     * two competing requests cannot both record a decision.
     */
    public function accept(User $actor, string $id, int $version): InvitationDecision
    {
        return $this->decide($actor, $id, $version, RelationshipStatus::Accepted);
    }

    /** Declines the invitation. */
    public function decline(User $actor, string $id, int $version): InvitationDecision
    {
        return $this->decide($actor, $id, $version, RelationshipStatus::Declined);
    }

    /**
     * Withdraws a relationship on behalf of the patient who sent it.
     *
     * The withdrawal follows the same discipline as an answer. The row is
     * locked, the version the caller read is checked, and the change is
     * applied as a conditional update, so two competing withdrawals cannot both
     * apply and the version only moves once.
     *
     * A withdrawal of an already withdrawn row is idempotent, so a retried
     * request does not see a failure and no second audit event is written. A
     * withdrawal against a row that has since been declined is refused with
     * 409, because the decline stands. A relationship the invitee accepted can
     * still be withdrawn, because the patient may end a relationship they
     * established, and that transition was already part of the contract.
     *
     * The version is optional. A row that predates the invitation lifecycle is
     * withdrawn without one, but when the caller sends it, it is enforced.
     */
    public function withdraw(string $patientId, string $id, ?int $version): InvitationDecision
    {
        $relationship = PatientDelegate::query()->whereKey($id)->lockForUpdate()->firstOrFail();

        // Only the patient the relationship belongs to may withdraw it.
        abort_unless($relationship->patient_id === $patientId, 404);

        // A withdrawal that already happened is idempotent, so a retried
        // request does not see a failure for a change already recorded.
        if ($relationship->revoked_at !== null) {
            return new InvitationDecision($relationship, recorded: false);
        }

        // A declined invitation stands. The invitee refused it, so the patient
        // withdrawing it afterwards would rewrite a recorded decision.
        abort_if(
            $relationship->status === RelationshipStatus::Declined->value,
            409,
            'This invitation has already been declined.'
        );

        abort_unless(
            $version === null || $relationship->version === $version,
            409,
            'This record was changed by someone else. Reload it and try again.'
        );

        // A pending or accepted invitation becomes a withdrawn invitation. A row
        // that was never an invitation keeps its null status, so it stays
        // legacy.
        $attributes = [
            'revoked_at' => now(),
            'version' => $relationship->version + 1,
        ];
        if (in_array($relationship->status, [
            RelationshipStatus::Pending->value,
            RelationshipStatus::Accepted->value,
        ], true)) {
            $attributes['status'] = RelationshipStatus::Revoked->value;
        }

        $updated = PatientDelegate::query()
            ->whereKey($id)
            ->where('version', $relationship->version)
            ->whereNull('revoked_at')
            ->update($attributes + ['updated_at' => now()]);

        abort_unless($updated === 1, 409, 'This record was changed by someone else. Reload it and try again.');

        return new InvitationDecision($relationship->refresh(), recorded: true);
    }

    /**
     * Records the invitee's decision.
     *
     * Repeating the same decision is allowed and returns the same record, so a
     * client that lost the response may retry safely. The opposite decision is
     * refused with 409, so the first decision stands.
     */
    private function decide(User $actor, string $id, int $version, RelationshipStatus $decision): InvitationDecision
    {
        $invitation = PatientDelegate::query()->whereKey($id)->lockForUpdate()->firstOrFail();
        abort_unless($invitation->delegate_user_id === $actor->getKey(), 404);
        abort_unless($invitation->invitation_sent_at !== null && $invitation->status !== null, 404);

        $status = $invitation->relationshipStatus();

        // The same decision again is idempotent, so a retried request does not
        // see a failure for a decision that was already recorded.
        if ($status === $decision) {
            return new InvitationDecision($invitation, recorded: false);
        }

        abort_if($status !== RelationshipStatus::Pending, 409, 'This invitation has already been answered.');
        abort_if(
            $invitation->expires_at !== null && $invitation->expires_at->isPast(),
            409,
            'This invitation has expired.'
        );
        abort_unless($invitation->version === $version, 409, 'This record was changed by someone else. Reload it and try again.');

        $updated = PatientDelegate::query()
            ->whereKey($id)
            ->where('status', RelationshipStatus::Pending->value)
            ->where('version', $version)
            ->update([
                'status' => $decision->value,
                'decided_by_user_id' => $actor->getKey(),
                'accepted_at' => $decision === RelationshipStatus::Accepted ? now() : null,
                'declined_at' => $decision === RelationshipStatus::Declined ? now() : null,
                'version' => $version + 1,
                'updated_at' => now(),
            ]);

        abort_unless($updated === 1, 409, 'This invitation has already been answered.');

        return new InvitationDecision($invitation->refresh(), recorded: true);
    }

    /** The deadline for an invitation sent now. */
    public function deadline(): Carbon
    {
        return now()->addDays(self::INVITATION_WINDOW_DAYS);
    }
}
