<?php

declare(strict_types=1);

namespace Tests\Feature\Platform;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Parity between the server routes and the documented account API contract.
 *
 * The "Served operations" table in `docs/api/API_CONTRACTS.md` is the authoritative
 * list of endpoints the account domain must serve. A documented endpoint that
 * the server does not serve is an integration failure the frontend hits only at
 * runtime; an endpoint the server serves but the contract does not describe is
 * an undocumented surface.
 *
 * The contract document is read from disk so the two cannot drift apart.
 */
final class DocumentedContractParityTest extends TestCase
{
    private const string SAMPLE_ID = '00000000-0000-4000-8000-000000000000';

    /**
     * Every endpoint in the contract document, including the parameterised ones.
     *
     * @return array<string, array{0: string, 1: string}>
     */
    public static function documentedEndpoints(): array
    {
        $cases = [];

        foreach (self::contractRows() as [$method, $endpoint]) {
            $cases[$method.' '.$endpoint] = [$method, $endpoint];
        }

        return $cases;
    }

    /**
     * The raw method/endpoint pairs parsed from the contract document.
     *
     * @return list<array{0: string, 1: string}>
     */
    private static function contractRows(): array
    {
        $path = dirname(__DIR__, 5).'/docs/api/API_CONTRACTS.md';

        if (! is_file($path)) {
            return [];
        }

        // Other tables in the document are proposals, so only the served section counts.
        $source = (string) file_get_contents($path);
        $section = preg_match('/^## Served operations$(.*?)^## /ms', $source, $found) === 1 ? $found[1] : '';

        preg_match_all('/^\|\s*(GET|POST|PUT|PATCH|DELETE)\s*\|\s*`\/api\/v1(\/[A-Za-z0-9_\-\/{}.]+)`\s*\|/m', $section, $matches, PREG_SET_ORDER);

        $rows = [];

        foreach ($matches as $match) {
            $rows[] = [$match[1], trim($match[2])];
        }

        return $rows;
    }

    public function test_the_contract_document_declares_endpoints(): void
    {
        $this->assertNotEmpty(
            self::documentedEndpoints(),
            'Could not read the documented account API contract.',
        );
    }

    #[DataProvider('documentedEndpoints')]
    public function test_every_documented_endpoint_is_served(string $method, string $endpoint): void
    {
        $route = Route::getRoutes()->match(Request::create('/api/v1'.str_replace(['{id}', '{patientId}', '{countId}', '{messageId}', '{reportId}', '{actionId}', '{roomId}', '{unitId}', '{crossmatchId}'], self::SAMPLE_ID, $endpoint), $method));

        $this->assertContains(
            $method,
            array_map('strtoupper', $route->methods()),
            "The contract documents '{$method} {$endpoint}' but the server does not serve it.",
        );
    }

    public function test_the_server_serves_no_undocumented_endpoint(): void
    {
        $documented = [];

        foreach (self::contractRows() as [$method, $endpoint]) {
            $documented[] = $method.' /api/v1'.$endpoint;
        }

        $undocumented = [];

        foreach (Route::getRoutes() as $route) {
            $uri = '/'.$route->uri();

            if (! str_starts_with($uri, '/api/v1/')) {
                continue;
            }

            if ($uri === '/api/v1/health') {
                continue;
            }

            foreach (array_diff($route->methods(), ['HEAD']) as $method) {
                $candidate = $method.' '.$uri;

                if (in_array($candidate, $documented, true)) {
                    continue;
                }

                $undocumented[] = $candidate;
            }
        }

        $this->assertSame(
            [],
            $undocumented,
            'The server serves endpoints the account API contract does not document: '.implode(', ', $undocumented),
        );
    }

    public function test_served_business_routes_use_the_implementing_module(): void
    {
        $registry = json_decode(
            file_get_contents(dirname(__DIR__, 5).'/docs/api/registry/business-operations.json'),
            true,
            flags: JSON_THROW_ON_ERROR,
        );
        $routeKey = static fn (string $method, string $path): string => $method.' '.preg_replace('/\{[^}]+\}/', '{}', $path);
        $active = [];

        foreach ($registry as $operation) {
            if ($operation['approval'] !== 'REPLACED') {
                $active[$routeKey($operation['method'], $operation['path'])] = $operation;
            }
        }

        // Transitional shared-controller routes (local synthetic-AI facades and
        // FamilyHealth PatientRelationshipController pending MO-07 move). Remove
        // each entry once its target module serves its own controller.
        $transitional = [
            'SL-API-059' => 'App\Modules\PersonalHealth\FamilyHealth\Controllers\PatientRelationshipController',
            'SL-API-060' => 'App\Modules\PersonalHealth\FamilyHealth\Controllers\PatientRelationshipController',
            'SL-API-061' => 'App\Modules\PersonalHealth\FamilyHealth\Controllers\PatientRelationshipController',
            'SL-API-062' => 'App\Modules\PersonalHealth\FamilyHealth\Controllers\PatientRelationshipController',
            'SL-API-173' => 'App\Modules\Intelligence\Assistance\Controllers\FictionalAssistantController',
            'SL-API-174' => 'App\Modules\Intelligence\Assistance\Controllers\FictionalAssistantController',
            'SL-API-575' => 'App\Modules\Intelligence\Assistance\Controllers\FictionalAssistantController',
            'SL-API-576' => 'App\Modules\Intelligence\Assistance\Controllers\FictionalAssistantController',
            'SL-API-577' => 'App\Modules\Intelligence\Assistance\Controllers\FictionalAssistantController',
            'SL-API-581' => 'App\Modules\Intelligence\Assistance\Controllers\IntelligenceRequestController',
            'SL-API-582' => 'App\Modules\Intelligence\Assistance\Controllers\IntelligenceRequestController',
            'SL-API-583' => 'App\Modules\Intelligence\Assistance\Controllers\IntelligenceRequestController',
            'SL-API-587' => 'App\Modules\Intelligence\Assistance\Controllers\FictionalAssistantController',
            'SL-API-588' => 'App\Modules\Intelligence\Assistance\Controllers\FictionalAssistantController',
            'SL-API-589' => 'App\Modules\Intelligence\Assistance\Controllers\FictionalAssistantController',
            'SL-API-590' => 'App\Modules\Governance\AIGovernance\Controllers\AiGovernanceController',
            'SL-API-591' => 'App\Modules\Governance\AIGovernance\Controllers\AiGovernanceController',
            'SL-API-592' => 'App\Modules\Governance\AIGovernance\Controllers\AiGovernanceController',
            'SL-API-593' => 'App\Modules\Governance\AIGovernance\Controllers\AiGovernanceController',
            'SL-API-594' => 'App\Modules\Intelligence\Assistance\Controllers\FictionalAssistantController',
            'SL-API-595' => 'App\Modules\Intelligence\Assistance\Controllers\FictionalAssistantController',
            'SL-API-596' => 'App\Modules\Intelligence\Assistance\Controllers\FictionalAssistantController',
            'SL-API-597' => 'App\Modules\Intelligence\Assistance\Controllers\FictionalAssistantController',
            'SL-API-598' => 'App\Modules\Intelligence\Assistance\Controllers\FictionalAssistantController',
            'SL-API-599' => 'App\Modules\Intelligence\Assistance\Controllers\IntelligenceReviewController',
            'SL-API-600' => 'App\Modules\Intelligence\Assistance\Controllers\IntelligenceReviewController',
            'SL-API-601' => 'App\Modules\Intelligence\Assistance\Controllers\IntelligenceReviewController',
        ];

        foreach (Route::getRoutes() as $route) {
            foreach ($route->methods() as $method) {
                $operation = $active[$routeKey($method, '/'.$route->uri())] ?? null;
                if ($operation === null) {
                    continue;
                }

                if (isset($transitional[$operation['id']])) {
                    $this->assertStringStartsWith(
                        $transitional[$operation['id']].'@',
                        $route->getActionName(),
                        $operation['id'].' '.$method.' '.$route->uri(),
                    );

                    continue;
                }

                $domain = $operation['domain'];
                // MO-03 assigns all invitation handling to Memberships.
                $module = $domain === 'Platform' && $operation['module'] === 'Invitations'
                    ? 'Memberships'
                    : $operation['module'];
                $this->assertStringStartsWith(
                    "App\\Modules\\{$domain}\\{$module}\\",
                    $route->getActionName(),
                    $operation['id'].' '.$method.' '.$route->uri(),
                );
            }
        }
    }
}
