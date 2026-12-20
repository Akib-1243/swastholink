<?php

declare(strict_types=1);

namespace Tests\Feature\Patients;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Support\CareScenario;
use Tests\TestCase;

/** HTTP surface for patient identifiers (Slice 1 wiring). */
final class PatientIdentifierHttpTest extends TestCase
{
    use CareScenario, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        if (blank(config('app.key'))) {
            config(['app.key' => 'base64:'.base64_encode(random_bytes(32))]);
        }

        $this->createCareScenario();
    }

    public function test_the_owner_records_lists_and_reveals_an_identifier_without_exposing_it_in_the_list(): void
    {
        $url = "/api/v1/patients/{$this->patient}/identifiers";

        $created = $this->as($this->patientUser)->postJson($url, ['type' => 'national_id', 'value' => '1990 1234 567890'])
            ->assertCreated()
            ->assertJsonPath('patientId', $this->patient)
            ->assertJsonPath('type', 'national_id')
            ->assertJsonPath('last4', '7890')
            ->assertJsonPath('status', 'unverified')
            ->assertJsonPath('version', 1)
            ->json();

        $this->assertArrayNotHasKey('value', $created);

        $this->as($this->patientUser)->getJson($url)->assertOk()->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $created['id'])
            ->assertJsonMissingPath('data.0.value');

        $this->as($this->patientUser)->getJson("{$url}/{$created['id']}/reveal")->assertOk()
            ->assertExactJson(['value' => '19901234567890']);
    }

    public function test_invalid_and_duplicate_identifiers_are_refused(): void
    {
        $url = "/api/v1/patients/{$this->patient}/identifiers";

        $this->as($this->patientUser)->postJson($url, ['type' => 'national_id', 'value' => '12'])->assertUnprocessable();
        $this->as($this->patientUser)->postJson($url, ['type' => 'passport', 'value' => 'BX1234567'])->assertCreated();
        $this->as($this->patientUser)->postJson($url, ['type' => 'passport', 'value' => 'BX1234567'])->assertConflict();
    }

    public function test_another_user_cannot_list_reveal_or_record_identifiers(): void
    {
        $url = "/api/v1/patients/{$this->patient}/identifiers";
        $id = $this->as($this->patientUser)->postJson($url, ['type' => 'passport', 'value' => 'BX1234567'])->assertCreated()->json('id');

        $this->as($this->rival)->getJson($url)->assertNotFound();
        $this->as($this->rival)->getJson("{$url}/{$id}/reveal")->assertNotFound();
        $this->as($this->rival)->postJson($url, ['type' => 'passport', 'value' => 'BX9999999'])->assertNotFound();
    }

    public function test_only_a_platform_verifier_can_verify_and_the_owner_can_retire(): void
    {
        $url = "/api/v1/patients/{$this->patient}/identifiers";
        $id = $this->as($this->patientUser)->postJson($url, ['type' => 'national_id', 'value' => '1990123456789'])->assertCreated()->json('id');

        $this->as($this->patientUser)->postJson("{$url}/{$id}/verify", ['method' => 'document_seen'])->assertForbidden();

        $this->as($this->admin)->postJson("{$url}/{$id}/verify", ['method' => 'document_seen'])->assertOk()
            ->assertJsonPath('status', 'verified')
            ->assertJsonPath('verificationMethod', 'document_seen');

        $this->as($this->patientUser)->postJson("{$url}/{$id}/retire")->assertOk()->assertJsonPath('status', 'retired');
        $this->as($this->patientUser)->postJson($url, ['type' => 'national_id', 'value' => '1990999999999'])->assertCreated();
    }
}
