<?php

declare(strict_types=1);

namespace Tests\Feature\Diagnostics;

use App\Modules\SharedServices\Notifications\Models\OutboxEvent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Support\AssertsOutboxPayload;
use Tests\Feature\Support\CareScenario;
use Tests\TestCase;

/** Outbox producer for laboratory reports (Slice 7): a final report that answers an order publishes one event; a preliminary draft does not. */
final class LaboratoryReportOutboxTest extends TestCase
{
    use AssertsOutboxPayload, CareScenario, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createCareScenario();
        $this->grant([
            ['action' => 'read', 'recordKind' => 'diagnostic_report'],
            ['action' => 'write', 'recordKind' => 'diagnostic_report'],
            ['action' => 'read', 'recordKind' => 'observation'],
            ['action' => 'write', 'recordKind' => 'observation'],
        ])->assertCreated();
    }

    /**
     * @return array{0: string, 1: array<string, mixed>} order id and the shared report body
     */
    private function orderAndReport(): array
    {
        $scope = ['workspaceId' => $this->workspace, 'patientId' => $this->patient];
        $order = $this->as($this->doctor)->postJson('/api/v1/diagnostic-orders', $scope + ['testName' => 'Fixture'])
            ->assertCreated()->json('id');
        $entry = $scope + ['eventAt' => now()->toIso8601ZuluString()];
        $obs = $this->as($this->doctor)->postJson('/api/v1/observations', $entry + ['valueKind' => 'text', 'display' => 'Fixture', 'value' => 'Synthetic'])
            ->assertCreated()->json('id');

        return [(string) $order, $entry + ['title' => 'Fixture', 'observationIds' => [$obs], 'orderId' => $order]];
    }

    public function test_a_final_report_answering_an_order_writes_one_published_event(): void
    {
        [$order, $report] = $this->orderAndReport();

        $id = $this->as($this->doctor)->postJson('/api/v1/diagnostic-results', $report + ['reportStatus' => 'final', 'orderVersion' => 1])
            ->assertCreated()->assertJsonPath('reportStatus', 'final')->json('id');

        $events = OutboxEvent::query()->where('event_type', 'laboratory.report.published')->get();
        $this->assertCount(1, $events);
        $event = $events->first();
        $this->assertSame('diagnostic_report', $event->subject_type);
        $this->assertSame($id, $event->subject_id);
        $this->assertSamePayload(['reportId' => $id, 'orderId' => $order], $event->payload);
        $this->assertNull($event->processed_at);
    }

    public function test_a_preliminary_report_writes_no_published_event_until_the_final_one(): void
    {
        [$order, $report] = $this->orderAndReport();

        $this->as($this->doctor)->postJson('/api/v1/diagnostic-results', $report + ['reportStatus' => 'preliminary', 'orderVersion' => 1])
            ->assertCreated();
        $this->assertSame(0, OutboxEvent::query()->where('event_type', 'laboratory.report.published')->count());

        $final = $this->as($this->doctor)->postJson('/api/v1/diagnostic-results', $report + ['reportStatus' => 'final', 'orderVersion' => 1])
            ->assertCreated()->json('id');

        $events = OutboxEvent::query()->where('event_type', 'laboratory.report.published')->get();
        $this->assertCount(1, $events);
        $this->assertSame($final, $events->first()->subject_id);
        $this->assertSame($order, $events->first()->payload['orderId']);
    }

    public function test_a_refused_final_report_writes_no_event(): void
    {
        [$order, $report] = $this->orderAndReport();

        // Stale order version: the order transition is refused and the report is not created.
        $this->as($this->doctor)->postJson('/api/v1/diagnostic-results', $report + ['reportStatus' => 'final', 'orderVersion' => 9])
            ->assertConflict();

        $this->assertSame(0, OutboxEvent::query()->where('event_type', 'laboratory.report.published')->count());
    }
}
