<?php

declare(strict_types=1);

namespace Tests\Feature\Platform;

use App\Modules\Platform\Memberships\Requests\StoreMembershipRequest;
use App\Modules\Platform\Organizations\Requests\UpdateOrganizationRequest;
use App\Modules\Platform\Workspaces\Requests\UpdateWorkspaceRequest;
use Tests\TestCase;

/**
 * Parity between the zod request schemas and the server validation rules.
 *
 * `packages/contracts/src/schemas/platform.ts` is the schema the
 * frontend validates against before sending; the `FormRequest` rules are what
 * the server actually enforces. If the two disagree the frontend either
 * rejects a request the server would accept, or sends a payload the server
 * rejects with a runtime 422.
 *
 * The zod schemas are read from disk as source text so the two cannot drift
 * without one of the two gates below failing.
 */
final class ContractSchemaParityTest extends TestCase
{
    /**
     * The zod schema source for the Platform request payloads.
     */
    private static function platformSchemaSource(): string
    {
        $path = dirname(__DIR__, 5).'/packages/contracts/src/schemas/platform.ts';

        if (! is_file($path)) {
            return '';
        }

        return (string) file_get_contents($path);
    }

    public function test_the_platform_schema_file_declares_the_request_schemas(): void
    {
        $source = self::platformSchemaSource();

        $this->assertNotSame('', $source, 'Could not read the Platform contract schemas.');

        foreach ([
            'updateOrganizationInputSchema',
            'updateWorkspaceInputSchema',
            'createMembershipInputSchema',
        ] as $schema) {
            $this->assertStringContainsString(
                "export const {$schema}",
                $source,
                "The Platform contract is missing '{$schema}'.",
            );
        }
    }

    public function test_the_update_schemas_match_the_server_name_limits(): void
    {
        $source = self::platformSchemaSource();

        foreach ([UpdateOrganizationRequest::class, UpdateWorkspaceRequest::class] as $request) {
            $max = $this->maxBound($this->ruleFor($request, 'name'));

            $this->assertGreaterThan(0, $max);

            $this->assertMatchesRegularExpression(
                '/export const \w+InputSchema = z\.object\(\{\s*name: z\.string\(\)\.trim\(\)\.min\(1\)\.max\('.$max.'\),/m',
                $source,
                "The contract 'name' limit does not match {$request}.",
            );
        }
    }

    public function test_the_membership_schema_matches_the_server_field_types(): void
    {
        $rules = $this->rulesFor(StoreMembershipRequest::class);

        $this->assertContains('uuid', $rules['workspaceId']);
        $this->assertContains('integer', $rules['userId']);
        $this->assertContains('exists:roles,code,scope,workspace', $rules['roleCode']);

        $source = self::platformSchemaSource();

        $this->assertStringContainsString('workspaceId: z.string().trim().uuid()', $source);
        $this->assertStringContainsString('userId: z.coerce.number().int().positive()', $source);
        $this->assertMatchesRegularExpression(
            '/roleCode: z\.string\(\)\.trim\(\)\.min\(1\)\.max\('.$this->maxBound($rules['roleCode']).'\),/',
            $source,
        );
    }

    /**
     * The validation rules declared by a form request.
     *
     * @return array<string, list<string>>
     */
    private function rulesFor(string $request): array
    {
        $instance = new $request;

        return $instance->rules();
    }

    /**
     * A single rule for a field, by its position in the rule list.
     */
    private function ruleFor(string $request, string $field): array
    {
        $rules = $this->rulesFor($request);

        $this->assertArrayHasKey($field, $rules, "{$request} does not validate '{$field}'.");

        return $rules[$field];
    }

    /**
     * The numeric `max:` bound declared by a field's rules.
     */
    private function maxBound(array $rules): int
    {
        foreach ($rules as $rule) {
            if (is_string($rule) && str_starts_with($rule, 'max:')) {
                return (int) substr($rule, 4);
            }
        }

        $this->fail('The rule set declares no "max:" bound.');
    }
}
