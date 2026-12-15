<?php

declare(strict_types=1);

namespace Tests\Feature\Integration;

use App\Modules\Platform\Audit\Models\AuditEvent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Support\ExchangeScenario;
use Tests\TestCase;

/** Who may register another system, name its patients and hold its credential. */
final class ExternalSystemTest extends TestCase
{
    use ExchangeScenario, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createExchangeScenario();
    }

    public function test_only_people_who_manage_the_workspace_see_its_systems(): void
    {
        $paths = ["external-systems/{$this->system}", "system-connections/{$this->connection}"];
        foreach ([$this->doctor, $this->rival, $this->patientUser, $this->admin] as $user) {
            $this->as($user);
            foreach ($paths as $path) {
                $this->getJson("/api/v1/{$path}")->assertNotFound();
            }
            foreach (['external-systems', 'system-connections', 'exchanges', 'synchronizations'] as $list) {
                $this->getJson("/api/v1/{$list}")->assertOk()->assertJsonPath('meta.total', 0);
            }
            $this->postJson('/api/v1/external-systems', ['workspaceId' => $this->workspace, 'name' => 'X', 'systemKey' => 'x', 'adapterType' => 'fhir_r4'])->assertForbidden();
            $this->postJson('/api/v1/system-connections', ['externalSystemId' => $this->system, 'allowedDirection' => 'inbound'])->assertNotFound();
            $this->postJson("/api/v1/system-connections/{$this->connection}/revoke")->assertNotFound();
            $this->postJson("/api/v1/external-systems/{$this->system}/disable")->assertNotFound();
        }
        $this->as($this->owner);
        foreach ($paths as $path) {
            $this->getJson("/api/v1/{$path}")->assertOk()->assertDontSee($this->credential);
        }
    }

    public function test_a_system_is_registered_once_with_a_known_adapter(): void
    {
        $body = ['workspaceId' => $this->workspace, 'name' => 'Other', 'systemKey' => 'other', 'adapterType' => 'fhir_r4'];
        $this->as($this->owner)->postJson('/api/v1/external-systems', [...$body, 'systemKey' => 'city-lab'])->assertUnprocessable()->assertJsonValidationErrors('systemKey');
        $this->postJson('/api/v1/external-systems', [...$body, 'systemKey' => 'Has Space'])->assertUnprocessable();
        $this->postJson('/api/v1/external-systems', [...$body, 'adapterType' => 'hl7_v2'])->assertUnprocessable();

        $version = $this->getJson("/api/v1/external-systems/{$this->system}")->json('version');
        $this->patchJson("/api/v1/external-systems/{$this->system}", ['version' => $version, 'name' => 'City Laboratory'])->assertOk()->assertJsonPath('name', 'City Laboratory');
        $this->patchJson("/api/v1/external-systems/{$this->system}", ['version' => $version, 'name' => 'Late'])->assertConflict();
        $this->patchJson("/api/v1/external-systems/{$this->system}", ['version' => $version + 1, 'systemKey' => 'new'])->assertUnprocessable();
    }

    public function test_a_patient_is_mapped_only_with_their_consent(): void
    {
        $this->map('LAB-2', '0198c0de-0000-7000-8000-000000000001')->assertUnprocessable();
        $this->map('LAB-1', null)->assertOk()->assertJsonPath('patientMappings.0.status', 'revoked');
        $this->map('LAB-1', $this->patient)->assertOk()->assertJsonPath('patientMappings.0.status', 'verified');

        $this->as($this->patientUser)->postJson("/api/v1/consents/{$this->consent}/revoke")->assertOk();
        $this->map('LAB-1', $this->patient)->assertUnprocessable()->assertJsonValidationErrors('patientMappings.0.patientId');
    }

    public function test_a_credential_is_shown_once_and_ends_with_its_connection(): void
    {
        $path = "/api/v1/system-connections/{$this->connection}";
        $this->assertDatabaseMissing('system_connections', ['credential_hash' => $this->credential]);
        $this->assertDatabaseHas('system_connections', ['credential_hash' => hash('sha256', $this->credential)]);
        $this->as($this->owner)->postJson("{$path}/activate")->assertConflict();
        $this->postJson('/api/v1/system-connections', ['externalSystemId' => $this->system, 'allowedDirection' => 'inbound'])->assertConflict();
        $this->postJson('/api/v1/system-connections', ['externalSystemId' => $this->system, 'allowedDirection' => 'outbound'])->assertUnprocessable();

        $this->postJson("{$path}/revoke")->assertOk()->assertJsonPath('status', 'revoked');
        $this->postJson("{$path}/revoke")->assertConflict();
        $this->postJson("{$path}/activate")->assertConflict();
        $this->send($this->bundle())->assertUnauthorized();
        $this->assertSame(1, AuditEvent::query()->where('action', 'integration.connection.revoke')->count());

        // A new connection gets a new credential.
        $new = $this->as($this->owner)->postJson('/api/v1/system-connections', ['externalSystemId' => $this->system, 'allowedDirection' => 'inbound'])->assertCreated()->json('id');
        $this->assertNotSame($this->credential, $this->postJson("/api/v1/system-connections/{$new}/activate")->assertOk()->json('credential'));
    }

    public function test_disabling_a_system_stops_it(): void
    {
        $this->as($this->owner)->postJson("/api/v1/external-systems/{$this->system}/disable")->assertOk()->assertJsonPath('status', 'disabled');
        $this->postJson("/api/v1/external-systems/{$this->system}/disable")->assertConflict();
        $this->getJson("/api/v1/system-connections/{$this->connection}")->assertOk()->assertJsonPath('status', 'revoked');
        $this->postJson('/api/v1/system-connections', ['externalSystemId' => $this->system, 'allowedDirection' => 'inbound'])->assertConflict();
        $this->map('LAB-3', $this->patient)->assertConflict();
        $this->send($this->bundle())->assertUnauthorized();
    }
}
