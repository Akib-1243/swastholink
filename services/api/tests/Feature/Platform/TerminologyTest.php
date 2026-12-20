<?php

declare(strict_types=1);

namespace Tests\Feature\Platform;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\MasterData\Models\MasterDataEntry;
use App\Modules\Platform\MasterData\Services\TerminologyService;
use App\Modules\Platform\MasterData\Services\TerminologySyncService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use InvalidArgumentException;
use RuntimeException;
use Tests\TestCase;

/** Cached national terminology (gap X-03): read endpoint, import rules and the OCL sync gate. */
final class TerminologyTest extends TestCase
{
    use RefreshDatabase;

    private function concept(string $namespace, string $code, string $display, string $release = '2026', string $status = 'active'): void
    {
        MasterDataEntry::query()->create([
            'namespace' => $namespace, 'code' => $code, 'display' => $display, 'release' => $release, 'status' => $status,
        ]);
    }

    public function test_signed_in_users_search_cached_concepts_by_namespace_and_query(): void
    {
        $this->concept('icd11', '1A00', 'Cholera');
        $this->concept('icd11', '1A01', 'Intestinal infection');
        $this->concept('icd11', '5A11', 'Retired entry', '2026', 'retired');
        $this->concept('loinc', '718-7', 'Haemoglobin');

        $user = User::factory()->create();

        $this->actingAs($user)->getJson('/api/v1/terminology/concepts?namespace=icd11')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.namespace', 'icd11')
            ->assertJsonPath('data.0.code', '1A00')
            ->assertJsonPath('data.0.display', 'Cholera')
            ->assertJsonPath('data.0.displayBn', null)
            ->assertJsonPath('data.0.status', 'active');

        $this->actingAs($user)->getJson('/api/v1/terminology/concepts?namespace=icd11&q=cholera')
            ->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.code', '1A00');
    }

    public function test_authentication_and_input_rules_are_enforced(): void
    {
        $this->getJson('/api/v1/terminology/concepts?namespace=icd11')->assertUnauthorized();

        $user = User::factory()->create();

        $this->actingAs($user)->getJson('/api/v1/terminology/concepts')->assertUnprocessable();
        $this->actingAs($user)->getJson('/api/v1/terminology/concepts?namespace=snomed')->assertUnprocessable();
        $this->actingAs($user)->getJson('/api/v1/terminology/concepts?namespace=loinc&limit=500')->assertUnprocessable();
    }

    public function test_import_is_idempotent_normalises_codes_and_refuses_unknown_namespaces(): void
    {
        $service = app(TerminologyService::class);

        $this->assertSame(1, $service->import('icd11', '2026', [
            ['code' => '1a00', 'display' => 'Cholera'],
            ['code' => '', 'display' => 'ignored'],
        ]));
        $this->assertTrue($service->has('icd11', '1a00'));

        $this->assertSame(1, $service->import('icd11', '2026', [['code' => '1A00', 'display' => 'Cholera, unspecified']]));
        $this->assertSame(1, MasterDataEntry::query()->where('namespace', 'icd11')->count());
        $this->assertSame('Cholera, unspecified', MasterDataEntry::query()->where('code', '1A00')->value('display'));

        $this->expectException(InvalidArgumentException::class);
        $service->import('snomed', '2026', [['code' => 'X', 'display' => 'Y']]);
    }

    public function test_sync_is_off_by_default_and_maps_the_ocl_response_when_configured(): void
    {
        $sync = app(TerminologySyncService::class);

        try {
            $sync->sync('icd11', '2026');
            $this->fail('Sync ran while disabled.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('disabled', $exception->getMessage());
        }

        config([
            'terminology.ocl.enabled' => true,
            'terminology.ocl.base_url' => 'https://ocl.test',
            'terminology.ocl.paths.icd11' => 'orgs/dghs/collections/icd11/concepts',
        ]);
        Http::fake(['ocl.test/*' => Http::response([
            ['code' => '1A00', 'display_name' => 'Cholera'],
            ['external_id' => '1A01', 'display' => 'Intestinal infection'],
            ['code' => '', 'display_name' => 'broken'],
        ])]);

        $result = $sync->sync('icd11', '2026');

        $this->assertSame(['namespace' => 'icd11', 'release' => '2026', 'fetched' => 2, 'imported' => 2], $result);
        $this->assertDatabaseHas('master_data_entries', ['namespace' => 'icd11', 'code' => '1A00', 'display' => 'Cholera', 'release' => '2026']);
        Http::assertSent(static fn ($request): bool => $request->url() === 'https://ocl.test/orgs/dghs/collections/icd11/concepts/?limit=100');
    }
}
