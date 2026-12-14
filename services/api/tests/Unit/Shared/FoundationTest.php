<?php

namespace Tests\Unit\Shared;

use App\Shared\Http\ProblemDetails;
use App\Shared\Support\FeatureRegistry;
use PHPUnit\Framework\TestCase;

final class FoundationTest extends TestCase
{
    public function test_registry(): void
    {
        self::assertCount(23, FeatureRegistry::names(require dirname(__DIR__, 3).'/config/features.php'));
    }

    public function test_safe_problem(): void
    {
        self::assertSame(['type' => 'about:blank', 'title' => 'Internal server error', 'status' => 500, 'request_id' => 'test'], ProblemDetails::payload(500, 'test'));
    }
}
