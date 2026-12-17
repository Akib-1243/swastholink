<?php

declare(strict_types=1);

namespace Tests\Feature\Platform;

use App\Modules\Platform\Audit\Enums\AuditAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pins the emitted audit action identifiers to the AuditAction enum.
 *
 * Audit rows are written with raw string literals at the call site; this test
 * fails if a call site emits an action the enum does not declare, which would
 * otherwise leave an unqueryable action in the audit trail.
 */
final class AuditActionTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return list<string>
     */
    private function declaredActions(): array
    {
        $actions = [];

        $files = array_merge(
            glob(app_path('Modules/*/*/Actions/*.php')) ?: [],
            glob(app_path('Modules/*/*/Controllers/*.php')) ?: [],
            glob(app_path('Modules/*/*/Services/*.php')) ?: [],
        );

        // Listeners name the action through the enum instead of a string.
        foreach (glob(app_path('Modules/*/*/Listeners/*.php')) ?: [] as $file) {
            preg_match_all('/new AuditEventData\(AuditAction::(\w+)/', (string) file_get_contents($file), $matches);
            foreach ($matches[1] as $case) {
                $actions[] = constant(AuditAction::class.'::'.$case)->value;
            }
        }

        foreach ($files as $file) {
            $source = (string) file_get_contents($file);

            if (preg_match_all("/(?:audit|this)->record\(\s*\\\$request,\s*'([^']+)'\s*,/", $source, $matches) > 0) {
                foreach ($matches[1] as $action) {
                    $actions[] = $action;
                }
            }

            if (preg_match_all('/AuditAction::(\w+)->value/', $source, $enumMatches) > 0) {
                foreach ($enumMatches[1] as $case) {
                    $actions[] = constant(AuditAction::class.'::'.$case)->value;
                }
            }
        }

        // Audit events written directly through the model rather than the service.
        foreach (glob(app_path('Modules/*/*/Services/*.php')) ?: [] as $file) {
            $source = (string) file_get_contents($file);

            if (preg_match_all("/'action'\s*=>\s*'([^']+)'/", $source, $matches) === 0) {
                continue;
            }

            foreach ($matches[1] as $action) {
                $actions[] = $action;
            }
        }

        sort($actions);

        return array_values(array_unique($actions));
    }

    public function test_every_emitted_audit_action_is_declared_by_the_enum(): void
    {
        $declared = array_map(
            static fn (AuditAction $action): string => $action->value,
            AuditAction::cases(),
        );

        foreach ($this->declaredActions() as $emitted) {
            $this->assertContains(
                $emitted,
                $declared,
                "Audit action '{$emitted}' is emitted by a controller but is not declared in AuditAction.",
            );
        }
    }

    public function test_the_enum_declares_the_actions_the_platform_emits(): void
    {
        $declared = array_map(
            static fn (AuditAction $action): string => $action->value,
            AuditAction::cases(),
        );

        $emitted = $this->declaredActions();

        $this->assertNotEmpty($emitted);
        $this->assertSame([], array_values(array_diff($declared, $emitted)));
    }
}
