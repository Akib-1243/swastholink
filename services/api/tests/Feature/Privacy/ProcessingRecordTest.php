<?php

declare(strict_types=1);

namespace Tests\Feature\Privacy;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\Feature\Support\PlatformScenario;
use Tests\TestCase;

/** Records of processing activities (PDPO s.18–19, gap G-06): a manager records what is processed, why, and for how long it is kept. */
final class ProcessingRecordTest extends TestCase
{
    use PlatformScenario, RefreshDatabase;

    private const string BASE = '/api/v1/privacy/processing-records';

    protected function setUp(): void
    {
        parent::setUp();
        $this->createScenario();
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function body(array $overrides = []): array
    {
        return array_merge([
            'workspaceId' => $this->workspace,
            'purpose' => 'Outpatient care records',
            'dataCategories' => ['contact', 'clinical'],
            'legalBasis' => 'consent',
            'retentionDays' => 1825,
        ], $overrides);
    }

    public function test_a_manager_records_a_processing_activity(): void
    {
        $created = $this->as($this->owner)->postJson(self::BASE, $this->body())
            ->assertCreated()
            ->assertJsonPath('purpose', 'Outpatient care records')
            ->assertJsonPath('legalBasis', 'consent')
            ->assertJsonPath('retentionDays', 1825)
            ->assertJsonPath('crossBorderTransfer', false)
            ->assertJsonPath('version', 1);

        $this->assertSame($this->workspace, $created->json('workspaceId'));
        $this->assertSame(['contact', 'clinical'], $created->json('dataCategories'));
        $this->assertDatabaseHas('audit_events', ['action' => 'processing_record.create']);
        $this->assertSame(1, DB::table('processing_records')->count());
    }

    public function test_the_record_is_listed_and_readable_by_its_manager(): void
    {
        $id = $this->as($this->owner)->postJson(self::BASE, $this->body(['crossBorderTransfer' => true]))->assertCreated()->json('id');

        $this->as($this->owner)->getJson(self::BASE)->assertOk()->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.id', $id);
        $this->as($this->owner)->getJson(self::BASE.'/'.$id)->assertOk()->assertJsonPath('id', $id)->assertJsonPath('crossBorderTransfer', true);
        $this->as($this->owner)->getJson(self::BASE.'?workspaceId='.$this->workspace)->assertOk()->assertJsonPath('meta.total', 1);
    }

    public function test_retention_shorter_than_five_years_or_an_unknown_legal_basis_is_refused(): void
    {
        $this->as($this->owner)->postJson(self::BASE, $this->body(['retentionDays' => 30]))
            ->assertUnprocessable()->assertJsonValidationErrors(['retentionDays']);
        $this->as($this->owner)->postJson(self::BASE, $this->body(['legalBasis' => 'marketing']))
            ->assertUnprocessable()->assertJsonValidationErrors(['legalBasis']);
        $this->as($this->owner)->postJson(self::BASE, $this->body(['dataCategories' => []]))
            ->assertUnprocessable()->assertJsonValidationErrors(['dataCategories']);

        $this->assertSame(0, DB::table('processing_records')->count());
        $this->assertSame(0, DB::table('audit_events')->where('action', 'processing_record.create')->count());
    }

    public function test_only_managers_record_and_other_accounts_see_nothing(): void
    {
        $id = $this->as($this->owner)->postJson(self::BASE, $this->body())->assertCreated()->json('id');

        $this->as($this->member)->postJson(self::BASE, $this->body())->assertForbidden();
        $this->as($this->outsider)->postJson(self::BASE, $this->body())->assertForbidden();
        $this->as($this->member)->getJson(self::BASE)->assertOk()->assertJsonCount(0, 'data');
        $this->as($this->outsider)->getJson(self::BASE)->assertOk()->assertJsonCount(0, 'data');
        $this->as($this->outsider)->getJson(self::BASE.'/'.$id)->assertNotFound();
        $this->assertSame(1, DB::table('processing_records')->count());
    }
}
