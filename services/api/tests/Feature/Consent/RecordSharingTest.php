<?php

declare(strict_types=1);

namespace Tests\Feature\Consent;

use App\Modules\Platform\Audit\Models\AuditEvent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\Feature\Support\ClinicalScenario;
use Tests\TestCase;

final class RecordSharingTest extends TestCase
{
    use ClinicalScenario, RefreshDatabase;

    private const string PATH = '/api/v1/record-shares';

    private string $record;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createClinicalScenario();
        $this->record = $this->enter('allergies', ['substance' => 'Penicillin', 'clinicalStatus' => 'active'])->assertCreated()->json('record.id');
        $this->enter('diagnoses', ['display' => 'Asthma', 'clinicalStatus' => 'active'])->assertCreated();
    }

    /**
     * @param  array<string, mixed>  $changes
     */
    private function share(array $changes = []): TestResponse
    {
        return $this->as($this->patientUser)->postJson(self::PATH, ['consentId' => $this->consent, 'recordIds' => [$this->record],
            'expiresAt' => now()->addDay()->toIso8601ZuluString(), ...$changes]);
    }

    public function test_the_named_provider_opens_exactly_the_chosen_records(): void
    {
        $share = $this->share()->assertCreated()->assertJson(['status' => 'active', 'recordIds' => [$this->record], 'recipient' => ['kind' => 'workspace', 'id' => $this->workspace]]);
        $token = $share->json('token');
        $this->getJson(self::PATH.'/'.$share->json('id'))->assertOk()->assertJsonMissingPath('token');
        $this->getJson(self::PATH)->assertOk()->assertJsonPath('meta.total', 1)->assertDontSee($token);
        $this->assertDatabaseMissing('share_links', ['token_hash' => $token]);

        $this->as($this->doctor)->postJson(self::PATH.'/resolve', ['token' => $token])->assertOk()->assertHeader('Cache-Control', 'no-store, private')
            ->assertJsonPath('patient.displayName', 'Pat Patient')->assertJsonPath('purpose', 'treatment')
            ->assertJsonCount(1, 'records')->assertJsonPath('records.0.content.substance', 'Penicillin');
        foreach (['record.share.open', 'clinical.record.access'] as $action) {
            $this->assertSame(1, AuditEvent::query()->where('action', $action)->count());
        }
        $this->getJson(self::PATH)->assertOk()->assertJsonPath('meta.total', 0);
        $this->getJson(self::PATH.'/'.$share->json('id'))->assertNotFound();
        $this->postJson(self::PATH.'/'.$share->json('id').'/revoke')->assertNotFound();
    }

    public function test_a_token_is_useless_to_anyone_else(): void
    {
        $token = $this->share()->json('token');
        $this->as($this->rival)->postJson(self::PATH.'/resolve', ['token' => $token])->assertNotFound();
        // Even with a consent of their own.
        $this->grant([['recordKind' => 'allergy', 'action' => 'read']], ['recipientWorkspaceId' => $this->rivalWorkspace])->assertCreated();
        $this->as($this->rival)->postJson(self::PATH.'/resolve', ['token' => $token])->assertNotFound();
        $this->as($this->doctor)->postJson(self::PATH.'/resolve', ['token' => str_repeat('a', 64)])->assertNotFound();
        $this->postJson(self::PATH.'/resolve', ['token' => 'short'])->assertUnprocessable();
    }

    public function test_a_share_ends_when_revoked_expired_or_without_consent(): void
    {
        $open = fn (string $token): TestResponse => $this->as($this->doctor)->postJson(self::PATH.'/resolve', ['token' => $token]);
        $first = $this->share();
        $second = $this->share(['expiresAt' => now()->addHour()->toIso8601ZuluString()]);
        $third = $this->share();

        $revoke = self::PATH.'/'.$first->json('id').'/revoke';
        $this->postJson($revoke)->assertOk()->assertJsonPath('status', 'revoked');
        $this->postJson($revoke)->assertConflict();
        $open($first->json('token'))->assertNotFound();
        $open($second->json('token'))->assertOk();

        $this->travel(2)->hours();
        $open($second->json('token'))->assertNotFound();
        $open($third->json('token'))->assertOk();
        $this->as($this->patientUser)->getJson(self::PATH.'/'.$second->json('id'))->assertOk()->assertJsonPath('status', 'expired');

        $this->postJson("/api/v1/consents/{$this->consent}/revoke")->assertOk();
        $open($third->json('token'))->assertNotFound();
        $this->as($this->patientUser)->getJson(self::PATH.'/'.$third->json('id'))->assertOk()->assertJsonPath('status', 'revoked');
    }

    public function test_a_share_cannot_give_more_than_its_consent(): void
    {
        $this->share(['expiresAt' => now()->addDays(31)->toIso8601ZuluString()])->assertUnprocessable()->assertJsonValidationErrors('expiresAt');
        $this->share(['expiresAt' => now()->subMinute()->toIso8601ZuluString()])->assertUnprocessable();
        $this->share(['recordIds' => []])->assertUnprocessable();

        $narrow = $this->grant([['recordKind' => 'diagnosis', 'action' => 'read'], ['recordKind' => 'allergy', 'action' => 'write']],
            ['recipientWorkspaceId' => $this->rivalWorkspace])->assertCreated()->json('id');
        $this->share(['consentId' => $narrow])->assertUnprocessable()->assertJsonValidationErrors('recordIds');

        // A provider cannot share the patient's records, with this consent or any other.
        $this->as($this->doctor)->postJson(self::PATH, ['consentId' => $this->consent, 'recordIds' => [$this->record], 'expiresAt' => now()->addDay()->toIso8601ZuluString()])
            ->assertUnprocessable()->assertJsonValidationErrors('consentId');
        $this->assertDatabaseCount('share_links', 0);
    }

    public function test_a_record_entered_in_error_leaves_the_share(): void
    {
        $token = $this->share()->json('token');
        $id = $this->as($this->doctor)->getJson('/api/v1/allergies')->json('data.0.id');
        $this->postJson("/api/v1/allergies/{$id}/amendments", ['version' => 1, 'reasonCode' => 'wrong_patient', 'enteredInError' => true])->assertOk();
        $this->postJson(self::PATH.'/resolve', ['token' => $token])->assertOk()->assertJsonCount(0, 'records');
    }
}
