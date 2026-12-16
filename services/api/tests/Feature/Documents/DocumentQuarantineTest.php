<?php

declare(strict_types=1);

namespace Tests\Feature\Documents;

use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

final class DocumentQuarantineTest extends TestCase
{
    use DatabaseMigrations;

    private const string PDF = "%PDF-1.7\nsynthetic upload\n%%EOF";

    private User $patientUser;

    private Patient $patient;

    protected function setUp(): void
    {
        parent::setUp();
        $this->patientUser = User::factory()->create();
        $this->patient = Patient::query()->create([
            'user_id' => $this->patientUser->id,
            'display_name' => 'Synthetic Patient',
        ]);
        config(['filesystems.documents' => 'local']);
        Storage::fake('local');
    }

    public function test_upload_creates_a_private_pending_document_and_one_audit_entry(): void
    {
        $this->actingAs($this->patientUser);
        $key = (string) Str::uuid();
        $response = $this->upload($key)->assertCreated()
            ->assertJsonStructure(['id', 'scan_status'])
            ->assertJsonCount(2)
            ->assertJsonPath('scan_status', 'pending')
            ->assertHeader('Cache-Control', 'no-store, private');
        $id = $response->json('id');
        $this->upload($key)->assertCreated()->assertExactJson($response->json());

        $this->assertDatabaseCount('documents', 1);
        $this->assertDatabaseHas('documents', [
            'id' => $id, 'patient_id' => $this->patient->id, 'scan_status' => 'pending',
        ]);
        $this->assertSame(1, DB::table('audit_events')->where('action', 'document.upload')->where('target_id', $id)->count());
        $row = DB::table('private_object_writes')->find($id);
        $this->assertSame(self::PDF, Storage::disk('local')->get($row->object_key));

        $this->upload($key, self::PDF, ['title' => 'Another title'])->assertConflict();
        $this->upload($key, "%PDF-1.7\nother fixture\n%%EOF")->assertConflict();
    }

    public function test_upload_rejects_requests_without_an_active_patient(): void
    {
        $this->upload((string) Str::uuid())->assertUnauthorized();
        $this->actingAs(User::factory()->create());
        $this->upload((string) Str::uuid())->assertForbidden();
        $this->assertDatabaseEmpty('documents');
        $this->assertDatabaseEmpty('private_object_writes');
    }

    public function test_upload_rejects_invalid_files_and_caller_supplied_scope(): void
    {
        $this->actingAs($this->patientUser);
        $this->upload((string) Str::uuid(), 'plain text')->assertUnprocessable()->assertJsonValidationErrors('file');
        $this->upload((string) Str::uuid(), '')->assertUnprocessable()->assertJsonValidationErrors('file');
        $this->upload((string) Str::uuid(), "%PDF-1.7\n".str_repeat('a', 10 * 1024 * 1024)."\n%%EOF")
            ->assertUnprocessable()->assertJsonValidationErrors('file');
        $this->upload((string) Str::uuid(), self::PDF, ['patient_id' => (string) Str::uuid()])
            ->assertUnprocessable()->assertJsonValidationErrors('patient_id');
        $this->upload('bad-key')->assertUnprocessable()->assertJsonValidationErrors('upload_key');
        $this->assertDatabaseEmpty('documents');
        $this->assertDatabaseEmpty('private_object_writes');
    }

    #[TestWith([0, 'clean'])]
    #[TestWith([1, 'infected'])]
    #[TestWith([2, 'failed'])]
    public function test_the_scanner_alone_can_release_a_document(int $code, string $status): void
    {
        $this->actingAs($this->patientUser);
        config(['filesystems.document_scanner' => 'synthetic-scanner']);
        Process::fake(fn () => Process::result(exitCode: $code));

        $document = $this->upload((string) Str::uuid())->assertCreated()
            ->assertJsonPath('scan_status', $status)->json('id');

        $this->assertDatabaseHas('documents', ['id' => $document, 'scan_status' => $status]);
        Process::assertRan(fn ($process) => $process->input === self::PDF);
    }

    public function test_a_failed_storage_write_never_creates_a_document(): void
    {
        $this->actingAs($this->patientUser);
        $filesystem = \Mockery::mock(Storage::disk('local'))->makePartial();
        $filesystem->shouldReceive('put')->once()->andReturnFalse();
        Storage::set('local', $filesystem);

        $this->upload((string) Str::uuid())->assertServiceUnavailable();
        $this->assertDatabaseEmpty('documents');
        $this->assertDatabaseHas('private_object_writes', ['finalized_at' => null]);
    }

    private function upload(string $key, string $bytes = self::PDF, array $fields = []): TestResponse
    {
        return $this->post('/api/v1/documents', $fields + [
            'title' => 'Synthetic report',
            'file' => UploadedFile::fake()->createWithContent('synthetic.pdf', $bytes),
        ], ['Accept' => 'application/json', 'Idempotency-Key' => $key]);
    }
}
