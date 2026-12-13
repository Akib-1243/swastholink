<?php
 namespace Tests\Unit\Shared;
 use PHPUnit\Framework\TestCase;
 use App\Shared\Support\FeatureRegistry;
 use App\Shared\Http\ProblemDetails;
 final class FoundationTest extends TestCase {
 public function testRegistry(): void { self::assertCount(23,FeatureRegistry::names(require dirname(__DIR__,3).'/config/features.php')); }
 public function testSafeProblem(): void { self::assertSame(['type'=>'about:blank','title'=>'Internal server error','status'=>500,'request_id'=>'test'],ProblemDetails::payload(500,'test')); }
 }
