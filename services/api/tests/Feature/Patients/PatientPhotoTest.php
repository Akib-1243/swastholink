<?php

declare(strict_types=1);

namespace Tests\Feature\Patients;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\Feature\Support\ClinicalScenario;
use Tests\TestCase;

final class PatientPhotoTest extends TestCase
{
    use ClinicalScenario, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createClinicalScenario();
    }

    public function test_the_patient_can_upload_replace_and_remove_a_normalized_private_photo(): void
    {
        $url = "/api/v1/patients/{$this->patient}/photo";
        $this->as($this->patientUser)->getJson($url)->assertExactJson(['jpegBase64' => null]);
        $upload = $this->postJson($url, ['photo' => UploadedFile::fake()->image('photo.png', 640, 320)])->assertOk();
        $jpeg = $upload->json('jpegBase64');
        $dimensions = getimagesizefromstring(base64_decode($jpeg, true));
        $this->assertSame([320, 160, IMAGETYPE_JPEG], array_slice($dimensions, 0, 3));
        $read = $this->getJson($url)->assertOk()->assertJsonPath('jpegBase64', $jpeg);
        $this->assertStringContainsString('no-store', $read->headers->get('Cache-Control'));
        $this->postJson($url, ['photo' => UploadedFile::fake()->image('replacement.png', 320, 640)])
            ->assertOk();
        $this->assertDatabaseCount('patient_profile_photos', 1);
        $this->getJson($url)->assertOk()->assertJsonMissing(['jpegBase64' => $jpeg]);
        $this->deleteJson($url)->assertOk()->assertExactJson(['jpegBase64' => null]);
        $this->assertDatabaseCount('patient_profile_photos', 0);
    }

    public function test_a_clinician_requires_a_readable_record_in_the_requested_workspace(): void
    {
        $url = "/api/v1/patients/{$this->patient}/photo";
        $jpeg = $this->as($this->patientUser)->postJson($url, [
            'photo' => UploadedFile::fake()->image('photo.jpg'),
        ])->assertOk()->json('jpegBase64');
        $workspaceUrl = $url.'?workspaceId='.$this->workspace;
        $this->as($this->doctor)->getJson($workspaceUrl)->assertNotFound();
        $this->enter('allergies', ['substance' => 'Synthetic material', 'clinicalStatus' => 'active'])->assertCreated();
        $this->getJson($workspaceUrl)->assertOk()->assertJsonPath('jpegBase64', $jpeg);
        $this->getJson($url.'?workspaceId='.$this->rivalWorkspace)->assertNotFound();
        $this->deleteJson($url)->assertNotFound();
        $this->as($this->rival)->getJson($workspaceUrl)->assertNotFound();
        $this->as($this->patientUser)->postJson("/api/v1/consents/{$this->consent}/revoke")->assertOk();
        $this->as($this->doctor)->getJson($workspaceUrl)->assertNotFound();
    }

    public function test_invalid_or_oversized_photo_does_not_replace_the_current_photo(): void
    {
        $url = "/api/v1/patients/{$this->patient}/photo";
        $jpeg = $this->as($this->patientUser)->postJson($url, [
            'photo' => UploadedFile::fake()->image('photo.png'),
        ])->assertOk()->json('jpegBase64');
        $this->postJson($url, ['photo' => UploadedFile::fake()->createWithContent('fake.png', 'invalid')])->assertUnprocessable();
        $this->postJson($url, ['photo' => UploadedFile::fake()->image('large.png', 4097, 2)])->assertUnprocessable();
        $this->getJson($url)->assertOk()->assertJsonPath('jpegBase64', $jpeg);
    }
}
