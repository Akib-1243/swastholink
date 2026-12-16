<?php

declare(strict_types=1);

namespace Tests\Feature\Documents;

use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

final class PrivateDocumentAccessTest extends TestCase
{
    use DatabaseMigrations;

    private const string PDF = "%PDF-1.7\nsynthetic download\n%%EOF";

    protected function setUp(): void
    {
        parent::setUp();
        config(['filesystems.documents' => 'local', 'filesystems.document_scanner' => null]);
        Storage::fake('local');
    }

    public function test_signed_out_requests_cannot_list_open_download_or_archive_documents(): void
    {
        $path = '/api/v1/documents/'.Str::uuid();
        $this->getJson('/api/v1/documents')->assertUnauthorized();
        $this->getJson($path)->assertUnauthorized();
        $this->getJson($path.'/download')->assertUnauthorized();
        $this->postJson($path.'/archive', ['version' => 1])->assertUnauthorized();
    }

    public function test_another_patient_cannot_discover_open_download_or_archive_a_document(): void
    {
        $id = $this->upload($this->patient(), 0);
        $this->actingAs($this->patient());
        $path = '/api/v1/documents/'.$id;

        $this->getJson('/api/v1/documents')->assertOk()->assertExactJson(['items' => [], 'page' => 1, 'last_page' => 1]);
        $this->getJson($path)->assertNotFound();
        $this->getJson($path.'/download')->assertNotFound();
        $this->postJson($path.'/archive', ['version' => 2])->assertNotFound();
    }

    public function test_only_clean_documents_can_be_downloaded(): void
    {
        $patient = $this->patient();
        foreach ([null, 1, 2] as $code) {
            $id = $this->upload($patient, $code);
            $this->getJson('/api/v1/documents/'.$id.'/download')->assertConflict();
        }

        $id = $this->upload($patient, 0);
        $download = $this->get('/api/v1/documents/'.$id.'/download')->assertOk()
            ->assertHeader('Cache-Control', 'no-store, private')
            ->assertHeader('Content-Type', 'application/pdf')
            ->assertHeader('Content-Disposition', 'attachment; filename="document.pdf"');
        $this->assertSame(self::PDF, $download->getContent());
        $this->assertDatabaseHas('audit_events', ['action' => 'document.download', 'target_id' => $id]);
    }

    public function test_active_and_archived_documents_can_be_filtered_without_deleting_the_file(): void
    {
        $id = $this->upload($this->patient(), 0);
        $path = '/api/v1/documents/'.$id;
        $details = $this->getJson($path)->assertOk()->assertJsonMissingPath('storage_key');
        $this->getJson('/api/v1/documents?content_type=application%2Fpdf')->assertJsonPath('items.0.id', $id);
        $this->getJson('/api/v1/documents?content_type=image%2Fpng')->assertJsonCount(0, 'items');
        $this->getJson('/api/v1/documents?from=2099-01-02&to=2099-01-01')->assertUnprocessable();
        $this->getJson('/api/v1/documents?from=2099-01-01')->assertJsonCount(0, 'items');

        $version = $details->json('version');
        $this->postJson($path.'/archive', ['version' => $version])->assertOk()
            ->assertJsonPath('status', 'archived')->assertJsonPath('version', $version + 1);
        $this->postJson($path.'/archive', ['version' => $version])->assertConflict();
        $this->getJson('/api/v1/documents')->assertJsonCount(0, 'items');
        $this->getJson('/api/v1/documents?status=archived')->assertJsonPath('items.0.id', $id);
        $this->get($path.'/download')->assertOk();
        $this->assertDatabaseHas('audit_events', ['action' => 'document.archive', 'target_id' => $id]);
    }

    private function patient(): User
    {
        $user = User::factory()->create();
        Patient::query()->create(['user_id' => $user->id, 'display_name' => 'Synthetic Patient']);

        return $user;
    }

    private function upload(User $user, ?int $verdict): string
    {
        config(['filesystems.document_scanner' => $verdict === null ? null : 'synthetic-scanner']);
        Process::fake(fn () => Process::result(exitCode: $verdict));
        $this->actingAs($user);

        return $this->post('/api/v1/documents', [
            'title' => 'Synthetic report',
            'file' => UploadedFile::fake()->createWithContent('synthetic.pdf', self::PDF),
        ], ['Accept' => 'application/json', 'Idempotency-Key' => (string) Str::uuid()])->assertCreated()->json('id');
    }
}
