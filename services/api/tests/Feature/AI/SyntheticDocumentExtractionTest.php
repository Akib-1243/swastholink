<?php

declare(strict_types=1);

namespace Tests\Feature\AI;

use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\Platform\Authorization\Models\Role;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\Client\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

final class SyntheticDocumentExtractionTest extends TestCase
{
    use DatabaseMigrations;

    private const string Tasks = '/api/v1/intelligence/assisted-tasks';

    private const string Reviews = '/api/v1/intelligence/ai-review';

    private User $owner;

    private string $document;

    protected function setUp(): void
    {
        parent::setUp();
        $this->owner = $this->patient();
        $admin = User::factory()->create();
        $admin->roles()->attach(Role::where('code', 'platform_admin')->firstOrFail());
        $task = ['task_type' => 'extraction'];
        $this->actingAs($admin);
        $review = $this->postJson('/api/v1/governance/ai-governance', $task + ['revision' => 0, 'decision' => 'approved'])->assertCreated()->json('id');
        $path = '/api/v1/intelligence/ai-settings';
        $setting = $this->postJson($path, $task)->assertCreated()->json('id');
        $this->patchJson($path.'/'.$setting, ['version' => 1, 'enabled' => true, 'approved_review_id' => $review])->assertOk();
        $image = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAACklEQVR4nGNgAAAAAgABSK+kcQAAAABJRU5ErkJggg==', true);
        config(['filesystems.documents' => 'local', 'filesystems.document_scanner' => 'synthetic-scanner',
            'intelligence.enabled' => true, 'intelligence.url' => 'http://127.0.0.1:8001',
            'intelligence.token' => str_repeat('s', 32), 'intelligence.synthetic_fixture_hashes' => hash('sha256', $image)]);
        Storage::fake('local');
        Process::fake(fn () => Process::result(exitCode: 0));
        Http::preventStrayRequests();
        Http::fake(['http://127.0.0.1:8001/v1/extraction/extract' => static fn (Request $request) => Http::response(['text' => 'Example value: 12.4'], 200, ['X-Request-ID' => $request->header('X-Request-ID')[0]])]);
        $this->document = $this->actingAs($this->owner)->post('/api/v1/documents', [
            'title' => 'Synthetic image',
            'file' => UploadedFile::fake()->createWithContent('synthetic.png', $image),
        ], ['Accept' => 'application/json', 'Idempotency-Key' => (string) Str::uuid()])
            ->assertCreated()->assertJsonPath('scan_status', 'clean')->json('id');
    }

    public function test_patient_can_approve_a_corrected_draft_without_writing_a_record(): void
    {
        $this->getJson(self::Reviews.'?document_id='.$this->document)->assertExactJson(['result' => null]);
        $id = $this->postJson(self::Tasks, $this->requestBody())->assertCreated()
            ->assertJsonPath('review_status', 'waiting')->assertJsonPath('suggestion', 'Example value: 12.4')->json('id');
        $this->postJson(self::Tasks, $this->requestBody())->assertCreated()->assertJsonPath('id', $id);
        Http::assertSentCount(1);
        $this->assertNotSame('Example value: 12.4', DB::table('ai_outputs')->find($id)->output_text_encrypted);

        $this->postJson(self::Reviews, [
            'output_id' => $id, 'version' => 1, 'decision' => 'approved', 'corrected_text' => 'Example value: 12.5',
        ])->assertOk()->assertJsonPath('suggestion', 'Example value: 12.5')->assertJsonPath('review_status', 'approved');
        $this->getJson(self::Reviews.'/'.$id)->assertOk()->assertJsonPath('version', 2);
        $this->postJson(self::Reviews, ['output_id' => $id, 'version' => 1, 'decision' => 'rejected'])->assertConflict();
        $this->assertDatabaseEmpty('patient_records');
    }

    public function test_another_patient_cannot_request_or_review_the_document_and_rejection_hides_text(): void
    {
        $id = $this->postJson(self::Tasks, $this->requestBody())->assertCreated()->json('id');
        $this->actingAs($this->patient());
        $this->postJson(self::Tasks, $this->requestBody())->assertNotFound();
        $this->getJson(self::Reviews.'/'.$id)->assertNotFound();
        $this->postJson(self::Reviews, ['output_id' => $id, 'version' => 1, 'decision' => 'approved'])->assertNotFound();

        $this->actingAs($this->owner)->postJson(self::Reviews, [
            'output_id' => $id, 'version' => 1, 'decision' => 'rejected',
        ])->assertOk()->assertJsonPath('suggestion', null)->assertJsonPath('review_status', 'rejected');
    }

    public function test_disabled_or_non_allowlisted_tasks_leave_the_document_usable(): void
    {
        config(['intelligence.synthetic_fixture_hashes' => '']);
        $this->postJson(self::Tasks, $this->requestBody())->assertUnprocessable();
        config(['intelligence.enabled' => false]);
        $this->postJson(self::Tasks, $this->requestBody())->assertServiceUnavailable();
        $this->getJson('/api/v1/documents/'.$this->document)->assertOk();
        Http::assertNothingSent();
        $this->assertDatabaseEmpty('ai_outputs');
    }

    public function test_approved_activity_requires_current_source_and_owner(): void
    {
        $output = $this->postJson(self::Tasks, $this->requestBody())->assertCreated()->json('id');
        $this->getJson(self::Tasks)->assertJsonCount(0, 'items');
        $this->postJson(self::Reviews, ['output_id' => $output, 'version' => 1, 'decision' => 'approved'])->assertOk();
        $id = $this->getJson(self::Tasks)->assertJsonCount(1, 'items')->assertJsonPath('items.0.output_id', $output)->json('items.0.id');
        $url = self::Tasks.'/'.$id;
        $this->getJson($url)->assertOk()->assertJsonMissingPath('output_text_encrypted')->assertJsonPath('document_id', $this->document);
        $this->actingAs($this->patient())->getJson($url)->assertNotFound();
        $this->getJson(self::Tasks)->assertJsonCount(0, 'items');
        $this->actingAs($this->owner);
        $this->travel(25)->hours();
        $this->getJson($url)->assertNotFound();
        $this->travelBack();
        DB::table('documents')->where('id', $this->document)->update(['status' => 'archived']);
        $this->getJson($url)->assertNotFound();
    }

    public function test_suspension_blocks_extraction_and_review(): void
    {
        $admin = User::factory()->create();
        $admin->roles()->attach(Role::where('code', 'platform_admin')->firstOrFail());
        $this->actingAs($admin)->postJson('/api/v1/governance/ai-governance', ['task_type' => 'extraction', 'revision' => 1, 'decision' => 'suspended'])->assertCreated();
        $this->actingAs($this->owner)->postJson(self::Tasks, $this->requestBody())->assertServiceUnavailable();
        $this->getJson(self::Tasks)->assertServiceUnavailable();
        $this->getJson(self::Reviews.'?document_id='.$this->document)->assertServiceUnavailable();
        Http::assertNothingSent();
    }

    private function requestBody(): array
    {
        return ['task_type' => 'document_extraction', 'document_id' => $this->document];
    }

    private function patient(): User
    {
        $user = User::factory()->create();
        Patient::query()->create(['user_id' => $user->id, 'display_name' => 'Synthetic OCR Patient']);

        return $user;
    }
}
