<?php

declare(strict_types=1);

namespace Tests\Feature\PersonalHealth;

use App\Modules\PersonalHealth\FamilyHealth\Models\FamilyMember;
use App\Modules\PersonalHealth\FamilyHealth\Models\PatientDelegate;
use App\Modules\Platform\Audit\Models\AuditEvent;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\Feature\Support\CareScenario;
use Tests\TestCase;

/**
 * The invitation lifecycle of a patient relationship, issue #42.
 *
 * The patient sends an invitation to an existing account and only the named
 * invitee may answer it. An accepted relationship records the agreement and
 * grants no access, no authority and no consent.
 */
final class RelationshipInvitationTest extends TestCase
{
    use CareScenario, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createCareScenario();
    }

    public function test_the_invitee_accepts_an_invitation(): void
    {
        $invitee = $this->verifiedUser('Nana Roy');
        $invitation = $this->sendInvitation($invitee->getKey());

        $this->as($invitee)->postJson("/api/v1/patient-relationships/{$invitation}/accept", ['version' => 1])
            ->assertOk()
            ->assertJsonPath('status', 'accepted')
            ->assertJsonPath('acceptedAt', fn ($value) => is_string($value));
    }

    public function test_the_invitee_declines_an_invitation(): void
    {
        $invitee = $this->verifiedUser('Nana Roy');
        $invitation = $this->sendInvitation($invitee->getKey());

        $this->as($invitee)->postJson("/api/v1/patient-relationships/{$invitation}/decline", ['version' => 1])
            ->assertOk()
            ->assertJsonPath('status', 'declined')
            ->assertJsonPath('declinedAt', fn ($value) => is_string($value));
    }

    public function test_accepting_grants_no_access_authority_or_consent(): void
    {
        $invitee = $this->verifiedUser('Nana Roy');
        $invitation = $this->sendInvitation($invitee->getKey());

        $this->as($invitee)->postJson("/api/v1/patient-relationships/{$invitation}/accept", ['version' => 1])->assertOk();

        // The delegate gains no access to the patient's list.
        $this->as($invitee)->getJson('/api/v1/patient-relationships')->assertForbidden();
        $this->as($invitee)->getJson('/api/v1/family-members')->assertForbidden();

        // No consent or scope was created for the delegate. The workspace
        // memberships in the scenario belong to the clinic, not the delegate.
        $this->assertDatabaseCount('consent_grants', 0);
        $this->assertDatabaseCount('consent_scopes', 0);
        $this->assertDatabaseMissing('memberships', ['user_id' => $invitee->getKey()]);
    }

    public function test_another_account_cannot_answer_the_invitation(): void
    {
        $invitee = $this->verifiedUser('Nana Roy');
        $stranger = $this->verifiedUser('Otto Outsider');
        $invitation = $this->sendInvitation($invitee->getKey());

        // Not found, so the response does not confirm that the invitation exists.
        $this->as($stranger)->postJson("/api/v1/patient-relationships/{$invitation}/accept", ['version' => 1])->assertNotFound();
        $this->as($stranger)->postJson("/api/v1/patient-relationships/{$invitation}/decline", ['version' => 1])->assertNotFound();

        $this->assertDatabaseHas('patient_delegates', ['id' => $invitation, 'status' => 'pending']);
    }

    public function test_the_patient_cannot_answer_their_own_invitation(): void
    {
        $invitee = $this->verifiedUser('Nana Roy');
        $invitation = $this->sendInvitation($invitee->getKey());

        $this->as($this->patientUser)->postJson("/api/v1/patient-relationships/{$invitation}/accept", ['version' => 1])->assertNotFound();
    }

    public function test_an_invitee_with_an_unverified_email_is_refused(): void
    {
        $invitee = User::factory()->unverified()->create(['name' => 'Unverified Uma']);
        $invitation = $this->sendInvitation($invitee->getKey());

        $this->as($invitee)->postJson("/api/v1/patient-relationships/{$invitation}/accept", ['version' => 1])->assertForbidden();
        $this->as($invitee)->postJson("/api/v1/patient-relationships/{$invitation}/decline", ['version' => 1])->assertForbidden();
    }

    public function test_a_signed_out_visitor_is_refused(): void
    {
        $this->flushSession();
        $this->app->make('auth')->forgetGuards();

        $this->postJson('/api/v1/patient-relationships/'.Str::uuid().'/accept', ['version' => 1])->assertUnauthorized();
        $this->postJson('/api/v1/patient-relationships/'.Str::uuid().'/decline', ['version' => 1])->assertUnauthorized();
    }

    public function test_a_version_is_required(): void
    {
        $invitee = $this->verifiedUser('Nana Roy');
        $invitation = $this->sendInvitation($invitee->getKey());

        $this->as($invitee)->postJson("/api/v1/patient-relationships/{$invitation}/accept", [])
            ->assertUnprocessable()->assertJsonValidationErrors('version');
    }

    public function test_a_stale_version_is_refused(): void
    {
        $invitee = $this->verifiedUser('Nana Roy');
        $invitation = $this->sendInvitation($invitee->getKey());

        $this->as($invitee)->postJson("/api/v1/patient-relationships/{$invitation}/accept", ['version' => 9])->assertStatus(409);
    }

    public function test_repeating_the_same_decision_is_allowed(): void
    {
        $invitee = $this->verifiedUser('Nana Roy');
        $invitation = $this->sendInvitation($invitee->getKey());

        $first = $this->as($invitee)->postJson("/api/v1/patient-relationships/{$invitation}/accept", ['version' => 1])
            ->assertOk()->json('id');

        // A retried request must not see a failure for a decision already recorded.
        $this->as($invitee)->postJson("/api/v1/patient-relationships/{$invitation}/accept", ['version' => 1])
            ->assertOk()->assertJsonPath('id', $first)->assertJsonPath('status', 'accepted');
    }

    public function test_the_opposite_decision_is_refused(): void
    {
        $invitee = $this->verifiedUser('Nana Roy');
        $invitation = $this->sendInvitation($invitee->getKey());

        $this->as($invitee)->postJson("/api/v1/patient-relationships/{$invitation}/accept", ['version' => 1])->assertOk();

        $this->as($invitee)->postJson("/api/v1/patient-relationships/{$invitation}/decline", ['version' => 2])->assertStatus(409);

        $this->assertDatabaseHas('patient_delegates', ['id' => $invitation, 'status' => 'accepted']);
    }

    public function test_only_one_decision_and_one_audit_event_are_recorded(): void
    {
        $invitee = $this->verifiedUser('Nana Roy');
        $invitation = $this->sendInvitation($invitee->getKey());

        $this->as($invitee)->postJson("/api/v1/patient-relationships/{$invitation}/accept", ['version' => 1])->assertOk();
        $this->as($invitee)->postJson("/api/v1/patient-relationships/{$invitation}/accept", ['version' => 1])->assertOk();

        $this->assertDatabaseHas('patient_delegates', [
            'id' => $invitation,
            'status' => 'accepted',
            'version' => 2,
        ]);

        // The audit event is written once, not once per retry.
        $this->assertSame(1, AuditEvent::query()
            ->where('action', 'patient_delegate.accept')
            ->where('target_id', $invitation)
            ->count());
    }

    public function test_a_competing_request_records_only_one_decision(): void
    {
        $invitee = $this->verifiedUser('Nana Roy');
        $invitation = $this->sendInvitation($invitee->getKey());

        // Two requests against the same version of the record.
        $accept = $this->as($invitee)->postJson("/api/v1/patient-relationships/{$invitation}/accept", ['version' => 1]);
        $decline = $this->as($invitee)->postJson("/api/v1/patient-relationships/{$invitation}/decline", ['version' => 1]);

        // Exactly one of them stands.
        $this->assertContains($accept->status(), [200, 409]);
        $this->assertContains($decline->status(), [200, 409]);
        $this->assertNotSame(200, $accept->status() === 200 ? $decline->status() : 200);

        $row = PatientDelegate::query()->findOrFail($invitation);
        $this->assertContains($row->status, ['accepted', 'declined']);
        $this->assertSame(2, $row->version);

        // One decision, and one audit event for it.
        $this->assertNotNull($row->accepted_at !== null ? $row->accepted_at : $row->declined_at);
        $this->assertSame(1, AuditEvent::query()
            ->whereIn('action', ['patient_delegate.accept', 'patient_delegate.decline'])
            ->where('target_id', $invitation)
            ->count());
    }

    public function test_the_patient_sees_their_declined_invitation_through_the_status_filter(): void
    {
        $invitee = $this->verifiedUser('Nana Roy');
        $invitation = $this->sendInvitation($invitee->getKey());

        $this->as($invitee)->postJson("/api/v1/patient-relationships/{$invitation}/decline", ['version' => 1])->assertOk();

        $this->as($this->patientUser)->getJson('/api/v1/patient-relationships?status=declined')
            ->assertOk()->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $invitation)
            ->assertJsonPath('data.0.status', 'declined');
    }

    public function test_the_default_list_behaviour_is_unchanged(): void
    {
        $invitee = $this->verifiedUser('Nana Roy');
        $this->sendInvitation($invitee->getKey());

        // Without a filter the list is what it always was.
        $this->as($this->patientUser)->getJson('/api/v1/patient-relationships')
            ->assertOk()->assertJsonCount(1, 'data');
    }

    public function test_an_expired_invitation_is_found_by_the_expired_filter(): void
    {
        $invitee = $this->verifiedUser('Nana Roy');
        $invitation = $this->sendInvitation($invitee->getKey());

        PatientDelegate::query()->whereKey($invitation)->update(['expires_at' => now()->subDay()]);

        // The row reads as expired, so the expired filter has to find it.
        $this->as($this->patientUser)->getJson('/api/v1/patient-relationships?status=expired')
            ->assertOk()->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $invitation)
            ->assertJsonPath('data.0.status', 'expired');
    }

    public function test_an_expired_invitation_is_not_found_by_the_pending_filter(): void
    {
        $invitee = $this->verifiedUser('Nana Roy');
        $invitation = $this->sendInvitation($invitee->getKey());

        PatientDelegate::query()->whereKey($invitation)->update(['expires_at' => now()->subDay()]);

        // The row reads as expired, so it must not also be listed as pending.
        $this->as($this->patientUser)->getJson('/api/v1/patient-relationships?status=pending')
            ->assertOk()->assertJsonCount(0, 'data');
    }

    public function test_a_live_invitation_is_found_by_the_pending_filter(): void
    {
        $invitee = $this->verifiedUser('Nana Roy');
        $invitation = $this->sendInvitation($invitee->getKey());

        // The row reads as pending, so the pending filter has to find it and
        // the expired filter must leave it out.
        $this->as($this->patientUser)->getJson('/api/v1/patient-relationships?status=pending')
            ->assertOk()->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $invitation)
            ->assertJsonPath('data.0.status', 'pending');

        $this->as($this->patientUser)->getJson('/api/v1/patient-relationships?status=expired')
            ->assertOk()->assertJsonCount(0, 'data');
    }

    public function test_the_filters_agree_with_the_status_of_every_row(): void
    {
        $invitee = $this->verifiedUser('Nana Roy');
        $live = $this->sendInvitation($invitee->getKey());
        $dead = $this->sendInvitation($invitee->getKey());
        $answered = $this->sendInvitation($invitee->getKey());

        PatientDelegate::query()->whereKey($dead)->update(['expires_at' => now()->subDay()]);
        $this->as($invitee)->postJson("/api/v1/patient-relationships/{$answered}/decline", ['version' => 1])->assertOk();

        $rows = $this->as($this->patientUser)->getJson('/api/v1/patient-relationships')
            ->assertOk()->json('data');

        // Every row the API reports as expired must be found by the expired
        // filter and must not be found by the pending filter, and the other
        // way round for a pending row.
        $expired = collect($rows)->where('status', 'expired')->pluck('id');
        $pending = collect($rows)->where('status', 'pending')->pluck('id');

        $this->assertSame([$dead], $expired->sort()->values()->all());
        $this->assertSame([$live], $pending->sort()->values()->all());

        $expiredFilter = $this->as($this->patientUser)->getJson('/api/v1/patient-relationships?status=expired')
            ->assertOk()->json('data');
        $pendingFilter = $this->as($this->patientUser)->getJson('/api/v1/patient-relationships?status=pending')
            ->assertOk()->json('data');

        $this->assertSame(
            $expired->sort()->values()->all(),
            collect($expiredFilter)->pluck('id')->sort()->values()->all()
        );
        $this->assertSame(
            $pending->sort()->values()->all(),
            collect($pendingFilter)->pluck('id')->sort()->values()->all()
        );
    }

    public function test_another_patient_cannot_see_the_invitation(): void
    {
        $invitee = $this->verifiedUser('Nana Roy');
        $this->sendInvitation($invitee->getKey());

        $stranger = $this->verifiedUser('Otto Outsider');
        $this->as($stranger)->getJson('/api/v1/patient-relationships')->assertForbidden();
    }

    public function test_the_patient_may_withdraw_a_pending_invitation(): void
    {
        $invitee = $this->verifiedUser('Nana Roy');
        $invitation = $this->sendInvitation($invitee->getKey());

        $this->as($this->patientUser)->postJson("/api/v1/patient-relationships/{$invitation}/revoke")
            ->assertOk()->assertJsonPath('status', 'revoked');

        // A withdrawn invitation cannot be answered.
        $this->as($invitee)->postJson("/api/v1/patient-relationships/{$invitation}/accept", ['version' => 1])->assertStatus(409);
    }

    public function test_a_withdrawn_invitation_stays_in_the_history(): void
    {
        $invitee = $this->verifiedUser('Nana Roy');
        $invitation = $this->sendInvitation($invitee->getKey());

        $this->as($this->patientUser)->postJson("/api/v1/patient-relationships/{$invitation}/revoke")->assertOk();

        $this->as($this->patientUser)->getJson('/api/v1/patient-relationships?status=revoked')
            ->assertOk()->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $invitation);
    }

    public function test_an_expired_invitation_cannot_be_answered(): void
    {
        $invitee = $this->verifiedUser('Nana Roy');
        $invitation = $this->sendInvitation($invitee->getKey());

        PatientDelegate::query()->whereKey($invitation)->update(['expires_at' => now()->subDay()]);

        $this->as($invitee)->postJson("/api/v1/patient-relationships/{$invitation}/accept", ['version' => 1])->assertStatus(409);
        $this->as($invitee)->postJson("/api/v1/patient-relationships/{$invitation}/decline", ['version' => 1])->assertStatus(409);
    }

    public function test_an_expired_invitation_reads_as_expired(): void
    {
        $invitee = $this->verifiedUser('Nana Roy');
        $invitation = $this->sendInvitation($invitee->getKey());

        PatientDelegate::query()->whereKey($invitation)->update(['expires_at' => now()->subDay()]);

        $this->as($this->patientUser)->getJson("/api/v1/patient-relationships/{$invitation}")
            ->assertOk()->assertJsonPath('status', 'expired');
    }

    public function test_the_invitation_deadline_is_separate_from_the_relationship_validity(): void
    {
        $invitee = $this->verifiedUser('Nana Roy');
        $invitation = $this->sendInvitation($invitee->getKey());

        $row = PatientDelegate::query()->findOrFail($invitation);

        // The invitation deadline is the server's, seven days on.
        $this->assertNotNull($row->expires_at);
        $this->assertTrue($row->expires_at->isFuture());

        // The relationship's own validity is the patient's statement and is
        // never the invitation deadline.
        $this->assertNotSame(
            $row->valid_until?->toIso8601ZuluString(),
            $row->expires_at?->toIso8601ZuluString()
        );
    }

    public function test_the_invitation_deadline_is_seven_days(): void
    {
        $invitee = $this->verifiedUser('Nana Roy');
        $invitation = $this->sendInvitation($invitee->getKey());

        $row = PatientDelegate::query()->findOrFail($invitation);

        $this->assertSame(7, (int) now()->startOfDay()->diffInDays($row->expires_at->startOfDay(), false));
    }

    public function test_a_new_invitation_is_a_new_row_and_keeps_the_old_history(): void
    {
        $invitee = $this->verifiedUser('Nana Roy');
        $first = $this->sendInvitation($invitee->getKey());

        $this->as($invitee)->postJson("/api/v1/patient-relationships/{$first}/decline", ['version' => 1])->assertOk();

        $second = $this->sendInvitation($invitee->getKey());
        $this->assertNotSame($first, $second);

        // The original decision is preserved.
        $this->assertDatabaseHas('patient_delegates', ['id' => $first, 'status' => 'declined']);
        $this->assertDatabaseHas('patient_delegates', ['id' => $second, 'status' => 'pending']);
    }

    public function test_a_legacy_relationship_is_not_answerable(): void
    {
        $legacy = $this->legacyRelationship();

        $this->assertNull($legacy->status);
        $this->assertNull($legacy->invitation_sent_at);

        $invitee = $this->verifiedUser('Nana Roy');
        PatientDelegate::query()->whereKey($legacy->id)->update(['delegate_user_id' => $invitee->getKey()]);

        // It is not an invitation, so it cannot be answered.
        $this->as($invitee)->postJson("/api/v1/patient-relationships/{$legacy->id}/accept", ['version' => 1])->assertNotFound();
        $this->as($invitee)->postJson("/api/v1/patient-relationships/{$legacy->id}/decline", ['version' => 1])->assertNotFound();

        $this->assertDatabaseHas('patient_delegates', ['id' => $legacy->id, 'status' => null]);
    }

    public function test_a_legacy_relationship_still_reads_as_it_did(): void
    {
        $legacy = $this->legacyRelationship();

        $this->as($this->patientUser)->getJson("/api/v1/patient-relationships/{$legacy->id}")
            ->assertOk()->assertJsonPath('status', 'legacy');

        $this->as($this->patientUser)->getJson('/api/v1/patient-relationships')
            ->assertOk()->assertJsonCount(1, 'data');
    }

    public function test_revoking_a_legacy_relationship_keeps_it_legacy(): void
    {
        $legacy = $this->legacyRelationship();

        $this->as($this->patientUser)->postJson("/api/v1/patient-relationships/{$legacy->id}/revoke")->assertOk();

        // A null status never becomes non-null, whatever happens to the row.
        $this->assertDatabaseHas('patient_delegates', ['id' => $legacy->id, 'status' => null]);
        $this->assertNotNull(PatientDelegate::query()->findOrFail($legacy->id)->revoked_at);
    }

    public function test_a_withdrawal_with_a_stale_version_is_refused(): void
    {
        $invitee = $this->verifiedUser('Nana Roy');
        $invitation = $this->sendInvitation($invitee->getKey());

        // The patient read version 1 and somebody else moved the row on.
        PatientDelegate::query()->whereKey($invitation)->update(['version' => 2]);

        $this->as($this->patientUser)->postJson("/api/v1/patient-relationships/{$invitation}/revoke", ['version' => 1])
            ->assertStatus(409);

        // The row is untouched, so a stale reader cannot withdraw it.
        $this->assertNull(PatientDelegate::query()->findOrFail($invitation)->revoked_at);
    }

    public function test_a_withdrawal_with_the_current_version_succeeds(): void
    {
        $invitee = $this->verifiedUser('Nana Roy');
        $invitation = $this->sendInvitation($invitee->getKey());

        $this->as($this->patientUser)->postJson("/api/v1/patient-relationships/{$invitation}/revoke", ['version' => 1])
            ->assertOk()->assertJsonPath('status', 'revoked');

        $this->assertNotNull(PatientDelegate::query()->findOrFail($invitation)->revoked_at);
    }

    public function test_repeating_a_withdrawal_is_idempotent(): void
    {
        $invitee = $this->verifiedUser('Nana Roy');
        $invitation = $this->sendInvitation($invitee->getKey());

        $first = $this->as($this->patientUser)->postJson("/api/v1/patient-relationships/{$invitation}/revoke", ['version' => 1])
            ->assertOk()->assertJsonPath('status', 'revoked');

        // The retry succeeds rather than failing, because the withdrawal
        // already happened. The version moved once, not twice.
        $second = $this->as($this->patientUser)->postJson("/api/v1/patient-relationships/{$invitation}/revoke", ['version' => 1])
            ->assertOk()->assertJsonPath('status', 'revoked');

        $this->assertSame($first->json('version'), $second->json('version'));
        $this->assertSame(2, (int) PatientDelegate::query()->findOrFail($invitation)->version);
    }

    public function test_a_withdrawal_is_audited_once(): void
    {
        $invitee = $this->verifiedUser('Nana Roy');
        $invitation = $this->sendInvitation($invitee->getKey());

        $this->as($this->patientUser)->postJson("/api/v1/patient-relationships/{$invitation}/revoke", ['version' => 1])->assertOk();
        $this->as($this->patientUser)->postJson("/api/v1/patient-relationships/{$invitation}/revoke", ['version' => 1])->assertOk();

        // The retried request does not write a second audit event.
        $this->assertSame(1, AuditEvent::query()
            ->where('action', 'patient_delegate.revoke')
            ->where('target_id', $invitation)
            ->count());
    }

    public function test_a_withdrawal_cannot_override_a_declined_invitation(): void
    {
        $invitee = $this->verifiedUser('Nana Roy');
        $invitation = $this->sendInvitation($invitee->getKey());

        $this->as($invitee)->postJson("/api/v1/patient-relationships/{$invitation}/decline", ['version' => 1])->assertOk();

        // The invitee's refusal stands, so a later withdrawal is refused.
        $this->as($this->patientUser)->postJson("/api/v1/patient-relationships/{$invitation}/revoke", ['version' => 2])
            ->assertStatus(409);

        $this->assertDatabaseHas('patient_delegates', ['id' => $invitation, 'status' => 'declined']);
        $this->assertNull(PatientDelegate::query()->findOrFail($invitation)->revoked_at);
    }

    public function test_an_accepted_relationship_can_still_be_withdrawn(): void
    {
        $invitee = $this->verifiedUser('Nana Roy');
        $invitation = $this->sendInvitation($invitee->getKey());

        $this->as($invitee)->postJson("/api/v1/patient-relationships/{$invitation}/accept", ['version' => 1])->assertOk();

        // The patient may end a relationship they established, so an accepted
        // invitation can still be withdrawn.
        $this->as($this->patientUser)->postJson("/api/v1/patient-relationships/{$invitation}/revoke", ['version' => 2])
            ->assertOk()->assertJsonPath('status', 'revoked');

        $this->assertNotNull(PatientDelegate::query()->findOrFail($invitation)->revoked_at);
    }

    public function test_a_competing_withdrawal_records_only_one_change(): void
    {
        $invitee = $this->verifiedUser('Nana Roy');
        $invitation = $this->sendInvitation($invitee->getKey());

        // Two requests against the same version. The second one finds the row
        // already withdrawn, so it is idempotent and the version moves once.
        $this->as($this->patientUser)->postJson("/api/v1/patient-relationships/{$invitation}/revoke", ['version' => 1])->assertOk();
        $this->as($this->patientUser)->postJson("/api/v1/patient-relationships/{$invitation}/revoke", ['version' => 1])->assertOk();

        $this->assertSame(2, (int) PatientDelegate::query()->findOrFail($invitation)->version);
        $this->assertSame(1, AuditEvent::query()
            ->where('action', 'patient_delegate.revoke')
            ->where('target_id', $invitation)
            ->count());
    }

    public function test_a_withdrawn_invitation_cannot_be_answered(): void
    {
        $invitee = $this->verifiedUser('Nana Roy');
        $invitation = $this->sendInvitation($invitee->getKey());

        $this->as($this->patientUser)->postJson("/api/v1/patient-relationships/{$invitation}/revoke", ['version' => 1])->assertOk();

        $this->as($invitee)->postJson("/api/v1/patient-relationships/{$invitation}/accept", ['version' => 2])
            ->assertStatus(409);
        $this->as($invitee)->postJson("/api/v1/patient-relationships/{$invitation}/decline", ['version' => 2])
            ->assertStatus(409);
    }

    public function test_another_patient_cannot_withdraw_an_invitation(): void
    {
        $invitee = $this->verifiedUser('Nana Roy');
        $invitation = $this->sendInvitation($invitee->getKey());
        $other = User::factory()->create();

        $this->as($other)->postJson("/api/v1/patient-relationships/{$invitation}/revoke", ['version' => 1])
            ->assertStatus(403);

        $this->assertNull(PatientDelegate::query()->findOrFail($invitation)->revoked_at);
    }

    public function test_a_relationship_without_a_delegate_is_not_an_invitation(): void
    {
        $member = $this->addFamilyMember('Nana Roy');

        $row = $this->as($this->patientUser)->postJson('/api/v1/patient-relationships', [
            'familyMemberId' => $member,
            'relationshipType' => 'guardian',
            'validFrom' => '2026-01-01T00:00:00Z',
        ])->assertCreated()->json();

        // Nothing was sent to anybody, so there is nothing to answer. The row
        // reads as legacy, because it was never an invitation.
        $this->assertSame('legacy', $row['status']);
        $this->assertNull($row['invitationSentAt']);
        $this->assertNull($row['expiresAt']);
        $this->assertNull($row['acceptedAt']);
        $this->assertNull($row['declinedAt']);
    }

    public function test_the_invitation_is_audited(): void
    {
        $invitee = $this->verifiedUser('Nana Roy');
        $invitation = $this->sendInvitation($invitee->getKey());

        $this->assertDatabaseHas('audit_events', [
            'action' => 'patient_delegate.invite',
            'target_id' => $invitation,
            'actor_user_id' => $this->patientUser->getKey(),
        ]);
    }

    public function test_the_acceptance_is_audited(): void
    {
        $invitee = $this->verifiedUser('Nana Roy');
        $invitation = $this->sendInvitation($invitee->getKey());

        $this->as($invitee)->postJson("/api/v1/patient-relationships/{$invitation}/accept", ['version' => 1])->assertOk();

        $this->assertDatabaseHas('audit_events', [
            'action' => 'patient_delegate.accept',
            'target_id' => $invitation,
            'actor_user_id' => $invitee->getKey(),
        ]);
    }

    public function test_the_decline_is_audited(): void
    {
        $invitee = $this->verifiedUser('Nana Roy');
        $invitation = $this->sendInvitation($invitee->getKey());

        $this->as($invitee)->postJson("/api/v1/patient-relationships/{$invitation}/decline", ['version' => 1])->assertOk();

        $this->assertDatabaseHas('audit_events', [
            'action' => 'patient_delegate.decline',
            'target_id' => $invitation,
            'actor_user_id' => $invitee->getKey(),
        ]);
    }

    /** An account with a verified email, so it may answer an invitation. */
    private function verifiedUser(string $name): User
    {
        return User::factory()->create(['name' => $name, 'email_verified_at' => now()]);
    }

    /** A family member of the patient, so a relationship can name them. */
    private function addFamilyMember(string $name): string
    {
        return $this->as($this->patientUser)->postJson('/api/v1/family-members', [
            'displayName' => $name,
            'relationshipType' => 'guardian',
        ])->assertCreated()->json('id');
    }

    /** The patient sends an invitation to an existing account. */
    private function sendInvitation(string $inviteeUserId): string
    {
        return $this->as($this->patientUser)->postJson('/api/v1/patient-relationships', [
            'familyMemberId' => $this->addFamilyMember('Nana Roy'),
            'delegateUserId' => $inviteeUserId,
            'relationshipType' => 'guardian',
            'validFrom' => '2026-01-01T00:00:00Z',
        ])->assertCreated()->json('id');
    }

    /** A relationship row from before the invitation lifecycle existed. */
    private function legacyRelationship(): PatientDelegate
    {
        $member = FamilyMember::query()->create([
            'patient_id' => $this->patient,
            'display_name' => 'Old Nana',
            'relationship_type' => 'guardian',
        ]);

        return PatientDelegate::query()->create([
            'patient_id' => $this->patient,
            'family_member_id' => $member->id,
            'delegate_user_id' => null,
            'relationship_type' => 'guardian',
            'valid_from' => now(),
        ]);
    }
}
