<?php

declare(strict_types=1);

namespace Tests\Feature\Integration;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\Feature\Support\PlatformScenario;
use Tests\TestCase;

/** Partner id mappings (gap G-11, Slice 22): list, read and the upsert an inbound connector calls. */
final class ExternalIdentifierTest extends TestCase
{
    use PlatformScenario, RefreshDatabase;

    private const string BASE = '/api/v1/interoperability/external-identifiers';

    private string $connectionId;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createScenario();

        $systemId = (string) Str::uuid();
        DB::table('external_systems')->insert([
            'id' => $systemId, 'workspace_id' => $this->workspace, 'name' => 'Synthetic Partner Hospital',
            'system_key' => 'synthetic-partner', 'adapter_type' => 'fhir_r4', 'status' => 'active', 'version' => 1,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->connectionId = (string) Str::uuid();
        DB::table('system_connections')->insert([
            'id' => $this->connectionId, 'external_system_id' => $systemId, 'workspace_id' => $this->workspace,
            'credential_hash' => hash('sha256', 'synthetic-partner-credential'), 'status' => 'active', 'allowed_direction' => 'inbound',
            'activated_at' => now(), 'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function body(array $overrides = []): array
    {
        return array_merge([
            'connectionId' => $this->connectionId,
            'entityType' => 'patient',
            'entityId' => (string) Str::uuid(),
            'externalValue' => 'PARTNER-PAT-1',
        ], $overrides);
    }

    public function test_a_manager_maps_an_external_id_and_a_repeat_returns_the_same_row(): void
    {
        $entityId = (string) Str::uuid();

        $created = $this->as($this->owner)->postJson(self::BASE, $this->body(['entityId' => $entityId]))
            ->assertCreated()
            ->assertJsonPath('connectionId', $this->connectionId)
            ->assertJsonPath('entityType', 'patient')
            ->assertJsonPath('entityId', $entityId)
            ->assertJsonPath('externalValue', 'PARTNER-PAT-1');
        $id = (string) $created->json('id');

        $again = $this->as($this->owner)->postJson(self::BASE, $this->body(['entityId' => $entityId]))->assertOk();
        $this->assertSame($id, $again->json('id'));
        $this->assertSame(1, DB::table('external_identifiers')->count());
        $this->assertDatabaseHas('audit_events', ['action' => 'external_identifier.create']);
    }

    public function test_listing_filters_by_entity_and_the_mapping_is_readable(): void
    {
        $entityId = (string) Str::uuid();
        $id = $this->as($this->owner)->postJson(self::BASE, $this->body(['entityId' => $entityId]))->assertCreated()->json('id');

        $this->as($this->owner)->getJson(self::BASE.'?entityType=patient&entityId='.$entityId)
            ->assertOk()->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.id', $id);
        $this->as($this->owner)->getJson(self::BASE.'?entityType=encounter')
            ->assertOk()->assertJsonPath('meta.total', 0);
        $this->as($this->owner)->getJson(self::BASE.'/'.$id)
            ->assertOk()->assertJsonPath('id', $id)->assertJsonPath('externalValue', 'PARTNER-PAT-1');
    }

    public function test_a_different_record_for_the_same_external_value_is_a_conflict(): void
    {
        $this->as($this->owner)->postJson(self::BASE, $this->body(['entityId' => (string) Str::uuid()]))->assertCreated();
        $this->as($this->owner)->postJson(self::BASE, $this->body(['entityId' => (string) Str::uuid()]))->assertConflict();

        $this->assertSame(1, DB::table('external_identifiers')->count());
        $this->assertSame(1, DB::table('audit_events')->where('action', 'external_identifier.create')->count());
    }

    public function test_only_workspace_managers_map_and_other_users_cannot_see_it(): void
    {
        $id = $this->as($this->owner)->postJson(self::BASE, $this->body())->assertCreated()->json('id');

        $this->as($this->member)->postJson(self::BASE, $this->body(['externalValue' => 'PARTNER-PAT-2']))->assertForbidden();
        $this->as($this->outsider)->getJson(self::BASE)->assertOk()->assertJsonCount(0, 'data');
        $this->as($this->outsider)->getJson(self::BASE.'/'.$id)->assertNotFound();
        // A member may read the mapping (workspace read), but cannot change it.
        $this->as($this->member)->getJson(self::BASE.'/'.$id)->assertOk()->assertJsonPath('id', $id);

        $this->assertSame(1, DB::table('external_identifiers')->count());
    }

    public function test_an_unknown_entity_type_or_a_foreign_connection_is_refused(): void
    {
        $this->as($this->owner)->postJson(self::BASE, $this->body(['entityType' => 'device']))->assertUnprocessable();
        $this->as($this->owner)->postJson(self::BASE, $this->body(['connectionId' => (string) Str::uuid()]))->assertUnprocessable();

        $this->assertSame(0, DB::table('external_identifiers')->count());
    }
}
