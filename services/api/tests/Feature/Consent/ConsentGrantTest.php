<?php

declare(strict_types=1);

namespace Tests\Feature\Consent;

use App\Modules\Privacy\ConsentManagement\Models\Consent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Support\CareScenario;
use Tests\TestCase;

final class ConsentGrantTest extends TestCase
{
    use CareScenario, RefreshDatabase;

    private const PATH = '/api/v1/consents';

    private const READ = ['recordKind' => 'observation', 'action' => 'read'];

    private const WRITE = ['recordKind' => 'observation', 'action' => 'write'];

    protected function setUp(): void
    {
        parent::setUp();
        $this->createCareScenario();
    }

    public function test_a_patient_gives_limited_consent(): void
    {
        $consent = $this->grant([self::READ, self::WRITE, self::READ])->assertCreated()->assertJsonCount(2, 'scopes')
            ->assertJsonPath('status', 'active')->assertJsonPath('recipient.name', 'Green Clinic Workspace')->assertJsonPath('history.0.status', 'active')->json('id');
        $this->grant([self::READ])->assertConflict();

        $this->as($this->doctor)->getJson(self::PATH."/{$consent}")->assertOk();
        $this->as($this->rival)->getJson(self::PATH."/{$consent}")->assertNotFound();
        $this->getJson(self::PATH)->assertOk()->assertJsonPath('meta.total', 0);
        $this->assertDatabaseHas('audit_events', ['action' => 'consent.grant', 'target_id' => $consent]);
    }

    public function test_invalid_consents_are_refused(): void
    {
        $own = $this->recordFor();
        $foreign = fake()->uuid();
        foreach ([
            ['confirmed' => false],
            ['scopes' => []],
            ['scopes' => [['action' => 'read']]],
            ['scopes' => [['recordKind' => 'everything', 'action' => 'read']]],
            ['scopes' => [['recordId' => $foreign, 'action' => 'read']]],
            ['scopes' => [['recordKind' => 'observation', 'recordId' => $own, 'action' => 'read']]],
            ['validUntil' => now()->subDay()->toIso8601ZuluString()],
            ['validUntil' => now()->addYears(2)->toIso8601ZuluString()],
            ['validUntil' => 'tomorrow'],
            ['validFrom' => now()->addDays(40)->toIso8601ZuluString()],
            ['recipientProfessionalId' => $this->doctorId],
            ['recipientWorkspaceId' => $foreign],
            ['purpose' => 'marketing'],
        ] as $change) {
            $this->grant([self::READ], ['purpose' => 'care_review', ...$change])->assertUnprocessable();
        }
        $this->grant([['recordId' => $own, 'action' => 'read']], ['purpose' => 'care_review'])->assertCreated();
        $this->withSession(['auth.password_confirmed_at' => 0])->postJson(self::PATH, $this->consentBody([self::READ]))->assertForbidden();
    }

    public function test_a_connected_provider_asks_and_the_patient_agrees_to_less(): void
    {
        $body = $this->consentBody([self::READ, ['recordKind' => 'diagnosis', 'action' => 'read']]);
        $this->as($this->doctor)->postJson(self::PATH, $body)->assertForbidden();
        $this->connect();
        $this->as($this->doctor)->postJson(self::PATH, [...$body, 'confirmed' => true])->assertUnprocessable();
        $this->as($this->rival)->postJson(self::PATH, $body)->assertForbidden();
        $request = $this->as($this->doctor)->postJson(self::PATH, $body)->assertCreated()->assertJsonPath('status', 'requested')->json('id');
        $this->postJson(self::PATH, $body)->assertConflict();
        $this->assertSame('connected', $this->getJson("/api/v1/patients/{$this->patient}")->json('access'));

        $this->grant([self::READ], ['requestId' => $request, 'recipientWorkspaceId' => $this->rivalWorkspace])->assertUnprocessable();
        $this->grant([self::READ], ['requestId' => $request])->assertCreated()->assertJsonPath('id', $request)
            ->assertJsonCount(1, 'scopes')->assertJsonPath('history.1.status', 'active');
        $this->assertSame(1, Consent::query()->count());
        $this->assertSame('consented', $this->as($this->doctor)->getJson("/api/v1/patients/{$this->patient}")->json('access'));
    }

    public function test_a_denied_request_gives_nothing(): void
    {
        $this->connect();
        $request = $this->as($this->doctor)->postJson(self::PATH, $this->consentBody([self::READ]))->assertCreated()->json('id');
        $this->postJson(self::PATH."/{$request}/deny")->assertForbidden();
        $this->as($this->patientUser)->postJson(self::PATH."/{$request}/deny")->assertOk()->assertJsonPath('status', 'denied');
        $this->postJson(self::PATH."/{$request}/deny")->assertConflict();
        $this->grant([self::READ], ['requestId' => $request])->assertConflict();
        $this->as($this->doctor)->getJson(self::PATH.'?status=denied')->assertOk()->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.patient.displayName', null);
    }

    /** A record that belongs to the patient. */
    private function recordFor(): string
    {
        $this->grant([self::WRITE])->assertCreated();

        return $this->writeRecord()->assertCreated()->json('id');
    }
}
