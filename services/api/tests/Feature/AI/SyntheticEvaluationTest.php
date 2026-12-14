<?php

declare(strict_types=1);

namespace Tests\Feature\AI;

use App\Integrations\AI\SyntheticEvaluation;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

final class SyntheticEvaluationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        config(['intelligence.enabled' => true, 'intelligence.url' => 'http://ai:8001',
            'intelligence.token' => str_repeat('s', 32), 'cache.default' => 'array']);
    }

    public function test_proves_the_fixture_and_releases_capacity(): void
    {
        Http::fake(['http://ai:8001/v1/evaluation/evaluate' => static fn (Request $request) => Http::response([
            'mode' => 'synthetic', 'result' => 'passed', 'sources' => ['synthetic:alpha'],
        ], 200, ['X-Request-ID' => $request->header('X-Request-ID')[0]])]);
        $this->artisan('ai:evaluate')->assertSuccessful();
        Http::assertSent(fn (Request $r) => $r->method() === 'POST'
            && $r->hasHeader('Authorization', 'Bearer '.str_repeat('s', 32))
            && $r->data() === ['fixture' => 'synthetic-source-check']);
        $this->assertTrue(Cache::lock('ai:admission:0', 1)->get());
    }

    public function test_rejects_uncorrelated_results_without_retrying(): void
    {
        Http::fake(['*' => Http::response(['mode' => 'synthetic', 'result' => 'passed', 'sources' => ['synthetic:alpha']])]);
        $this->assertFalse((new SyntheticEvaluation)->run());
        Http::assertSentCount(1);
    }

    public function test_rejects_excess_load_before_dispatch(): void
    {
        Http::fake();
        Cache::lock('ai:admission:0', 30)->get();
        Cache::lock('ai:admission:1', 30)->get();
        $this->assertFalse((new SyntheticEvaluation)->run());
        Http::assertNothingSent();
    }

    public function test_token_cannot_be_sent_to_an_insecure_remote_service(): void
    {
        config(['intelligence.url' => 'http://remote.test']);
        Http::fake();
        $this->assertFalse((new SyntheticEvaluation)->run());
        Http::assertNothingSent();
    }
}
