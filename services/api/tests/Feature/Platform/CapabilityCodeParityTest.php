<?php

declare(strict_types=1);

namespace Tests\Feature\Platform;

use App\Modules\Platform\Authorization\Models\Capability;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Capability-code parity between the backend and the frontend.
 *
 * The frontend evaluates a capability with `hasCapability()`, which compares
 * capability codes as plain strings. A code that exists on only one side is
 * therefore either a permanently-granted permission (backend code missing from
 * the frontend) or a permanently-hidden control (frontend code missing from the
 * backend). Both fail silently, so the two sets are pinned to each other here.
 *
 * The frontend list is read from
 * `packages/permissions/src/capabilities/platform.ts` — the same
 * read-the-source approach the audit-action test uses for the inverse check.
 */
final class CapabilityCodeParityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    public function test_every_backend_capability_is_declared_by_the_frontend(): void
    {
        $backend = Capability::query()->pluck('code')->sort()->values()->all();
        $frontend = $this->frontendCapabilityCodes();

        $this->assertNotEmpty($backend, 'Expected the RoleSeeder to define capabilities.');

        foreach ($backend as $code) {
            $this->assertContains(
                $code,
                $frontend,
                "The backend grants '{$code}' but the frontend cannot evaluate it, so the UI hides the control.",
            );
        }
    }

    public function test_every_frontend_capability_is_granted_by_the_backend(): void
    {
        $backend = Capability::query()->pluck('code')->all();
        $frontend = $this->frontendCapabilityCodes();

        foreach ($frontend as $code) {
            $this->assertContains(
                $code,
                $backend,
                "The frontend declares '{$code}' but the backend never grants it, so the control is always hidden.",
            );
        }
    }

    public function test_the_backend_does_not_grant_a_capability_the_frontend_cannot_reach(): void
    {
        // Every seeded capability must be attached to at least one role, or it
        // is granted to nobody while still appearing in the session payload.
        $orphan = Capability::query()
            ->whereDoesntHave('roles')
            ->pluck('code')
            ->all();

        $this->assertSame([], $orphan, 'Capabilities with no role are unreachable but still resolvable.');
    }

    /**
     * Read the platform capability codes out of the frontend package.
     *
     * @return list<string>
     */
    private function frontendCapabilityCodes(): array
    {
        $path = $this->repositoryRoot().'/packages/permissions/src/capabilities/platform.ts';

        $this->assertFileExists($path, 'The frontend platform capability list is missing.');

        $source = (string) file_get_contents($path);

        $count = preg_match_all('/"([^"]+)"/', $source, $matches);

        $this->assertGreaterThan(0, $count, 'Could not read the frontend capability list.');

        return array_values($matches[1]);
    }

    private function repositoryRoot(): string
    {
        // The API service lives at <root>/services/api.
        return dirname(__DIR__, 5);
    }
}
