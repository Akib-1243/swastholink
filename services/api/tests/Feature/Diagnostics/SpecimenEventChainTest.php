<?php

declare(strict_types=1);

namespace Tests\Feature\Diagnostics;

use App\Modules\Diagnostics\TestCatalog\Models\DiagnosticTest;
use Database\Seeders\ReferenceDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\Feature\Support\CareScenario;
use Tests\TestCase;

/** Specimen event chain and accession search (gap G-18, Slice 28). */
final class SpecimenEventChainTest extends TestCase
{
    use CareScenario, RefreshDatabase;

    private const string PATH = '/api/v1/diagnostics/specimen-management';

    protected function setUp(): void
    {
        parent::setUp();
        $this->createCareScenario();
        $this->seed(ReferenceDataSeeder::class);
        $this->grant([
            ['action' => 'read', 'recordKind' => 'diagnostic_report'],
            ['action' => 'write', 'recordKind' => 'diagnostic_report'],
        ])->assertCreated();
    }

    /**
     * Creates an order for a catalogue test, then a specimen for its only line.
     *
     * @return array{0: string, 1: string}
     */
    private function specimen(): array
    {
        $scope = ['workspaceId' => $this->workspace, 'patientId' => $this->patient];
        $testId = (string) DiagnosticTest::query()->where('code', 'CBC')->value('id');
        $order = $this->as($this->doctor)->postJson('/api/v1/diagnostic-orders', $scope + ['items' => [['testId' => $testId]]])
            ->assertCreated()->json('id');
        $item = (string) DB::table('diagnostic_order_items')->where('order_id', $order)->value('id');

        $created = $this->as($this->doctor)->postJson(self::PATH, ['orderItemId' => $item, 'specimenType' => 'blood'])
            ->assertCreated();

        return [(string) $created->json('id'), (string) $created->json('accessionNumber')];
    }

    /**
     * @return list<string>
     */
    private function eventTypes(string $id): array
    {
        return array_column($this->as($this->doctor)->getJson(self::PATH."/{$id}/events")->assertOk()->json('data'), 'eventType');
    }

    public function test_every_step_of_a_specimen_is_recorded_in_order(): void
    {
        [$id] = $this->specimen();

        $this->as($this->doctor)->postJson(self::PATH."/{$id}/collect", ['version' => 1, 'collectedAt' => now()->toIso8601ZuluString()])->assertOk();
        $this->as($this->doctor)->postJson(self::PATH."/{$id}/receive", ['version' => 2])->assertOk();
        $this->as($this->doctor)->postJson(self::PATH."/{$id}/discard", ['version' => 3])->assertOk();

        $events = $this->as($this->doctor)->getJson(self::PATH."/{$id}/events")->assertOk()->json('data');

        $this->assertSame(['created', 'collected', 'received', 'discarded'], array_column($events, 'eventType'));
        $this->assertSame([null, 'expected', 'collected', 'received'], array_column($events, 'fromStatus'));
        $this->assertSame(['expected', 'collected', 'received', 'discarded'], array_column($events, 'toStatus'));
        $this->assertSame([1, 2, 3, 4], array_column($events, 'sequence'));
        $this->assertSame($this->doctor->id, $events[0]['actorId']);
        $this->assertNotEmpty($events[0]['occurredAt']);
    }

    public function test_a_rejected_specimen_records_the_reason_and_a_refused_step_writes_nothing(): void
    {
        [$id] = $this->specimen();
        $this->as($this->doctor)->postJson(self::PATH."/{$id}/collect", ['version' => 1])->assertOk();

        // A stale version is refused and adds no event.
        $this->as($this->doctor)->postJson(self::PATH."/{$id}/reject", ['version' => 1, 'reasonCode' => 'haemolysed'])->assertStatus(409);
        $this->assertSame(['created', 'collected'], $this->eventTypes($id));

        $this->as($this->doctor)->postJson(self::PATH."/{$id}/reject", ['version' => 2, 'reasonCode' => 'haemolysed'])->assertOk();

        $events = $this->as($this->doctor)->getJson(self::PATH."/{$id}/events")->assertOk()->json('data');
        $this->assertSame(['created', 'collected', 'rejected'], array_column($events, 'eventType'));
        $this->assertSame('haemolysed', $events[2]['note']);
        $this->assertSame('rejected', $events[2]['toStatus']);
    }

    public function test_an_accession_search_finds_the_specimen_within_what_the_caller_may_read(): void
    {
        [$id, $accession] = $this->specimen();

        $found = $this->as($this->doctor)->getJson(self::PATH.'/search?accession='.urlencode($accession))->assertOk()->json('data');
        $this->assertCount(1, $found);
        $this->assertSame($id, $found[0]['id']);
        $this->assertSame($accession, $found[0]['accessionNumber']);

        $this->as($this->doctor)->getJson(self::PATH.'/search?accession='.urlencode(substr($accession, 0, 6)))->assertOk()->assertJsonCount(1, 'data');
        $this->as($this->doctor)->getJson(self::PATH.'/search?accession=NOPE0000')->assertOk()->assertJsonCount(0, 'data');
        $this->as($this->doctor)->getJson(self::PATH.'/search')->assertUnprocessable();

        // Another workspace's professional reads nothing and cannot open the chain.
        $this->as($this->rival)->getJson(self::PATH.'/search?accession='.urlencode($accession))->assertOk()->assertJsonCount(0, 'data');
        $this->as($this->rival)->getJson(self::PATH."/{$id}/events")->assertNotFound();
    }
}
