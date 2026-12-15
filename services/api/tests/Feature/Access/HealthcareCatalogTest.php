<?php

declare(strict_types=1);

namespace Tests\Feature\Access;

use App\Modules\Diagnostics\TestCatalog\Models\DiagnosticTest;
use App\Modules\HealthcareAccess\HealthcarePackages\Models\HealthcarePackage;
use App\Modules\HealthcareAccess\ServiceCatalog\Models\HealthcareService;
use App\Modules\Platform\Verification\Models\VerificationRequest;
use Database\Seeders\ReferenceDataSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Feature\Support\PlatformScenario;
use Tests\TestCase;

final class HealthcareCatalogTest extends TestCase
{
    use PlatformScenario, RefreshDatabase;

    private const PACKAGES = '/api/v1/healthcare-packages';

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([RoleSeeder::class, ReferenceDataSeeder::class]);
        $this->createScenario();
    }

    /** @return array<string, array{string, string}> */
    public static function catalogs(): array
    {
        return ['services' => ['/api/v1/service-catalog', 'description'], 'tests' => ['/api/v1/test-catalog', 'specimenType']];
    }

    #[DataProvider('catalogs')]
    public function test_administrators_maintain_a_catalog_that_everyone_reads(string $path, string $detail): void
    {
        $this->app['auth']->forgetGuards();
        $this->flushSession();
        $this->getJson($path)->assertUnauthorized();
        $entry = $this->as($this->admin)->postJson($path, ['code' => 'new_one', 'name' => 'New One', $detail => 'Text'])->assertCreated()
            ->assertJson(['code' => 'NEW_ONE', 'slug' => 'new-one', $detail => 'Text', 'status' => 'active', 'version' => 1])->json();
        $this->patchJson("{$path}/{$entry['id']}", ['name' => 'Renamed', 'version' => 1])->assertOk()->assertJson([$detail => 'Text', 'version' => 2]);
        $this->patchJson("{$path}/{$entry['id']}", [$detail => null, 'version' => 2])->assertOk()->assertJson([$detail => null, 'name' => 'Renamed']);
        $this->patchJson("{$path}/{$entry['id']}", ['name' => 'Stale', 'version' => 1])->assertConflict();
        $this->postJson($path, ['code' => 'NEW_ONE', 'name' => 'Other'])->assertUnprocessable();

        $this->as($this->member)->getJson("{$path}?search=renamed")->assertOk()->assertJsonPath('data.0.id', $entry['id']);
        $this->postJson($path, ['code' => 'X', 'name' => 'X'])->assertForbidden();
        $this->patchJson("{$path}/{$entry['id']}", ['name' => 'X', 'version' => 3])->assertForbidden();
        $this->as($this->admin)->patchJson("{$path}/{$entry['id']}", ['status' => 'inactive', 'version' => 3])->assertOk();
        $this->as($this->member)->getJson("{$path}/{$entry['id']}")->assertNotFound();
    }

    public function test_a_workspace_manager_builds_and_publishes_a_package(): void
    {
        $service = HealthcareService::query()->where('code', 'GENERAL_CONSULTATION')->sole()->id;
        $test = DiagnosticTest::query()->where('code', 'CBC')->sole()->id;
        $body = ['workspaceId' => $this->workspace, 'name' => 'Basic Check', 'price' => ['amount' => '999999999.99', 'currency' => 'BDT'],
            'items' => [['serviceId' => $service], ['testId' => $test, 'quantity' => 2]]];

        $this->as($this->member)->postJson(self::PACKAGES, $body)->assertForbidden();
        $package = $this->as($this->owner)->postJson(self::PACKAGES, $body)->assertCreated()
            ->assertJsonPath('price.amount', '999999999.99')->assertJsonPath('publicationStatus', 'draft')
            ->assertJsonPath('items.0.name', 'General Consultation')
            ->assertJsonPath('items.1', ['kind' => 'test', 'id' => $test, 'name' => 'Complete Blood Count', 'quantity' => 2])->json();
        $this->postJson(self::PACKAGES, $body)->assertUnprocessable();

        $path = self::PACKAGES."/{$package['id']}";
        $this->patchJson($path, ['publicationStatus' => 'published', 'version' => 1])->assertConflict();
        $this->as($this->member)->getJson($path)->assertOk();
        $this->patchJson($path, ['name' => 'Mine', 'version' => 1])->assertForbidden();
        $this->as($this->outsider)->getJson($path)->assertNotFound();
        $this->patchJson($path, ['name' => 'Mine', 'version' => 1])->assertNotFound();

        $review = VerificationRequest::query()->sole()->id;
        $this->as($this->admin)->postJson("/api/v1/verification-requests/{$review}/approve", ['reasonCode' => 'verified_synthetic'])->assertOk();
        $this->as($this->owner)->patchJson($path, ['publicationStatus' => 'published', 'price' => null, 'items' => [['testId' => $test]], 'version' => 1])
            ->assertOk()->assertJson(['publicationStatus' => 'published', 'price' => null, 'version' => 2])->assertJsonCount(1, 'items');
        $this->patchJson($path, ['name' => 'Stale', 'items' => [['serviceId' => $service]], 'version' => 1])->assertConflict();
        $this->as($this->outsider)->getJson($path)->assertOk()->assertJsonPath('items.0.kind', 'test');
    }

    public function test_a_package_needs_valid_items_and_a_valid_price(): void
    {
        $test = DiagnosticTest::query()->where('code', 'CBC')->sole()->id;
        $service = HealthcareService::query()->where('code', 'VACCINATION')->sole()->id;
        $retired = HealthcareService::query()->where('code', 'HOME_NURSING')->sole();
        $retired->update(['status' => 'inactive']);
        $base = ['workspaceId' => $this->workspace, 'name' => 'Broken', 'items' => [['testId' => $test]]];
        $this->as($this->owner);

        foreach ([[], [[]], [['testId' => $test, 'serviceId' => $service]], [['testId' => $test], ['testId' => $test]],
            [['serviceId' => $retired->id]], [['testId' => $test, 'quantity' => 0]], [['testId' => $service]]] as $items) {
            $this->postJson(self::PACKAGES, [...$base, 'items' => $items])->assertUnprocessable();
        }
        foreach ([['amount' => '-1', 'currency' => 'BDT'], ['amount' => '1.234', 'currency' => 'BDT'], ['amount' => '10', 'currency' => 'XXX'],
            ['amount' => 10, 'currency' => 'BDT'], ['amount' => '10']] as $price) {
            $this->postJson(self::PACKAGES, [...$base, 'price' => $price])->assertUnprocessable();
        }
        $this->postJson(self::PACKAGES, [...$base, 'workspaceId' => 'nope'])->assertUnprocessable();
        $this->assertSame(0, HealthcarePackage::query()->count());
    }
}
