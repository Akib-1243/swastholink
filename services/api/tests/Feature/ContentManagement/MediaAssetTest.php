<?php

declare(strict_types=1);

namespace Tests\Feature\ContentManagement;

use App\Modules\Platform\Identity\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\Feature\Support\CareScenario;
use Tests\TestCase;

/**
 * Pictures a clinic publishes to the public directory.
 *
 * A picture is uploaded into private storage, scanned, and only then may become
 * a media asset. Nothing is public until it is published, and withdrawing it is
 * one column.
 *
 * `workspaceId` is a validated field on every route, matching ProviderCare.
 */
final class MediaAssetTest extends TestCase
{
    use CareScenario, DatabaseMigrations;

    private const PATH = '/api/v1/media-assets';

    protected function setUp(): void
    {
        parent::setUp();
        config(['filesystems.documents' => 'local']);
        Storage::fake('local');
    }

    protected function tearDown(): void
    {
        // Workspace-owned media documents have no patient, and the media migration
        // rollback refuses to restore patient_id NOT NULL while they exist.
        DB::table('professionals')->update(['photo_media_id' => null]);
        DB::table('healthcare_organizations')->update(['logo_media_id' => null, 'cover_media_id' => null]);
        DB::table('media_assets')->delete();
        DB::table('documents')->whereNull('patient_id')->delete();

        parent::tearDown();
    }

    public function test_a_picture_becomes_public_only_after_it_is_published(): void
    {
        $this->createCareScenario();
        $scope = ['workspaceId' => $this->workspace];

        $document = $this->uploadPicture($this->doctor);
        $this->assertSame('clean', DB::table('documents')->where('id', $document)->value('scan_status'));

        $asset = $this->as($this->doctor)->postJson(self::PATH, $scope + [
            'documentId' => $document, 'altText' => 'Dr. Max Member', 'purpose' => 'photo',
            'widthPx' => 800, 'heightPx' => 800,
        ])->assertCreated()->assertJsonPath('status', 'draft')->json('id');

        // A draft is not served, and it is not listed with a URL.
        $this->get("/api/v1/media/{$asset}")->assertNotFound();
        $this->as($this->doctor)->getJson(self::PATH.'?workspaceId='.$this->workspace)->assertOk()
            ->assertJsonPath('data.0.id', $asset)->assertJsonPath('data.0.url', null);

        $this->as($this->doctor)->postJson(self::PATH."/{$asset}/publish", $scope)->assertOk()
            ->assertJsonPath('status', 'published');

        // Now anyone, signed out, can fetch the bytes.
        $response = $this->get("/api/v1/media/{$asset}")->assertOk();
        $this->assertSame('image/png', $response->headers->get('Content-Type'));
        // The application's security headers apply to pictures too, so nothing is cached.
        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));
        $this->assertSame('nosniff', $response->headers->get('X-Content-Type-Options'));
        $this->assertStringContainsString("default-src 'none'", (string) $response->headers->get('Content-Security-Policy'));

        // Withdrawing it takes the public URL away again.
        $this->as($this->doctor)->postJson(self::PATH."/{$asset}/archive", $scope)->assertOk()
            ->assertJsonPath('status', 'archived');
        $this->get("/api/v1/media/{$asset}")->assertNotFound();
    }

    public function test_only_a_scanned_image_owned_by_the_workspace_can_become_an_asset(): void
    {
        $this->createCareScenario();
        $scope = ['workspaceId' => $this->workspace];
        $document = $this->uploadPicture($this->doctor);

        // The same document cannot be published twice.
        $this->as($this->doctor)->postJson(self::PATH, $scope + [
            'documentId' => $document, 'altText' => 'First', 'purpose' => 'photo',
        ])->assertCreated();
        $this->as($this->doctor)->postJson(self::PATH, $scope + [
            'documentId' => $document, 'altText' => 'Again', 'purpose' => 'logo',
        ])->assertConflict();

        // An infected picture never becomes an asset.
        $infected = $this->uploadPicture($this->doctor, infected: true);
        $this->as($this->doctor)->postJson(self::PATH, $scope + [
            'documentId' => $infected, 'altText' => 'Bad', 'purpose' => 'photo',
        ])->assertConflict();

        // A picture from another workspace is invisible to this one.
        $theirs = $this->uploadPicture($this->rival, workspace: $this->rivalWorkspace);
        $this->as($this->doctor)->postJson(self::PATH, $scope + [
            'documentId' => $theirs, 'altText' => 'Not mine', 'purpose' => 'photo',
        ])->assertNotFound();
    }

    public function test_a_patient_cannot_publish_pictures(): void
    {
        $this->createCareScenario();
        $this->as($this->patientUser)->postJson(self::PATH, [
            'workspaceId' => $this->workspace, 'documentId' => (string) Str::uuid(),
            'altText' => 'Nope', 'purpose' => 'photo',
        ])->assertForbidden();
        $this->as($this->outsider)->getJson(self::PATH.'?workspaceId='.$this->workspace)->assertForbidden();
    }

    public function test_an_upload_needs_a_workspace_an_idempotency_key_and_an_image(): void
    {
        $this->createCareScenario();

        // No workspace named at all.
        $this->as($this->doctor)->post(self::PATH.'/uploads',
            ['file' => UploadedFile::fake()->createWithContent('p.png', $this->png())],
            ['Accept' => 'application/json', 'Idempotency-Key' => (string) Str::uuid()])
            ->assertUnprocessable()->assertJsonValidationErrors('workspaceId');

        // A workspace the user does not belong to.
        $this->as($this->doctor)->post(self::PATH.'/uploads',
            ['workspaceId' => $this->rivalWorkspace, 'file' => UploadedFile::fake()->createWithContent('p.png', $this->png())],
            ['Accept' => 'application/json', 'Idempotency-Key' => (string) Str::uuid()])
            ->assertForbidden();

        // A file that is not an image.
        $this->as($this->doctor)->post(self::PATH.'/uploads',
            ['workspaceId' => $this->workspace, 'file' => UploadedFile::fake()->createWithContent('p.txt', 'plain text')],
            ['Accept' => 'application/json', 'Idempotency-Key' => (string) Str::uuid()])
            ->assertUnprocessable()->assertJsonValidationErrors('file');

        $this->assertDatabaseEmpty('media_assets');
    }

    public function test_a_published_photo_shows_on_the_doctors_public_profile(): void
    {
        $this->createCareScenario();
        $scope = ['workspaceId' => $this->workspace];
        $asset = $this->asset($this->doctor, 'photo');

        // A logo cannot stand in for a photo.
        $logo = $this->asset($this->doctor, 'logo');
        $this->as($this->doctor)->postJson(self::PATH."/{$logo}/attach", $scope + ['target' => 'professional_photo'])->assertUnprocessable();

        $this->as($this->doctor)->postJson(self::PATH."/{$asset}/attach", $scope + ['target' => 'professional_photo'])->assertOk();
        $this->assertSame($asset, DB::table('professionals')->where('id', $this->doctorId)->value('photo_media_id'));

        // Still a draft, so the directory shows no picture yet.
        $this->getJson('/api/v1/discovery/professionals')->assertOk()->assertJsonPath('data.0.photoUrl', null);
        $this->as($this->doctor)->postJson(self::PATH."/{$asset}/publish", $scope)->assertOk();
        $this->getJson('/api/v1/discovery/professionals')->assertOk()
            ->assertJsonPath('data.0.photoUrl', "/api/v1/media/{$asset}?v=2");
        $this->assertDatabaseHas('audit_events', ['action' => 'media_asset.attach', 'target_id' => $asset]);
    }

    public function test_only_the_organization_owner_sets_its_logo(): void
    {
        $this->createCareScenario();
        $scope = ['workspaceId' => $this->workspace];
        $asset = $this->asset($this->doctor, 'logo');

        // The doctor works here but does not own the organization.
        $this->as($this->doctor)->postJson(self::PATH."/{$asset}/attach", $scope + ['target' => 'organization_logo'])->assertForbidden();
        $this->assertNull(DB::table('healthcare_organizations')->value('logo_media_id'));

        // The owner can, and the organization page shows it once published.
        $owned = $this->asset($this->owner, 'logo');
        $this->as($this->owner)->postJson(self::PATH."/{$owned}/attach", $scope + ['target' => 'organization_logo'])->assertOk();
        $this->as($this->owner)->postJson(self::PATH."/{$owned}/publish", $scope)->assertOk();
        $this->assertSame($owned, DB::table('healthcare_organizations')->value('logo_media_id'));
    }

    /** A clean picture of the workspace, turned into a draft asset with the given purpose. */
    private function asset(User $user, string $purpose): string
    {
        return $this->as($user)->postJson(self::PATH, ['workspaceId' => $this->workspace,
            'documentId' => $this->uploadPicture($user), 'altText' => 'Picture', 'purpose' => $purpose])->assertCreated()->json('id');
    }

    private function uploadPicture(User $user, bool $infected = false, ?string $workspace = null): string
    {
        // The scanner is faked so the document reaches a verdict: exit code 0 is
        // clean and 1 is a finding, which is what the real scanner reports.
        config(['filesystems.document_scanner' => 'synthetic-scanner']);
        Process::fake(fn () => Process::result(exitCode: $infected ? 1 : 0));

        return $this->as($user)->post(self::PATH.'/uploads', [
            'workspaceId' => $workspace ?? $this->workspace,
            'title' => 'Portrait',
            'file' => UploadedFile::fake()->createWithContent('portrait.png', $this->png()),
        ], ['Accept' => 'application/json', 'Idempotency-Key' => (string) Str::uuid()])
            ->assertCreated()->json('id');
    }

    /** A real 1x1 PNG, so storage's content check accepts it. */
    private function png(): string
    {
        return base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==', true);
    }
}
