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
        $route = Route::getRoutes()->match(Request::create('/api/v1'.$endpoint, $method));

        $this->assertContains(
            $method,
            array_map('strtoupper', $route->methods()),
            "The contract documents '{$method} {$endpoint}' but the server does not serve it.",
        );
    }

    public function test_the_server_serves_no_undocumented_platform_endpoint(): void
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

            $isPlatform = str_starts_with($uri, '/api/v1/auth/')
                || str_starts_with($uri, '/api/v1/account/')
                || str_starts_with($uri, '/api/v1/identity/')
                || str_starts_with($uri, '/api/v1/onboarding/')
                || str_starts_with($uri, '/api/v1/authorization/')
                || str_starts_with($uri, '/api/v1/platform/')
                || str_starts_with($uri, '/api/v1/workspaces')
                || str_starts_with($uri, '/api/v1/memberships')
                || str_starts_with($uri, '/api/v1/verification-requests')
                || str_starts_with($uri, '/api/v1/audit-events');

            if (! $isPlatform) {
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
}
