<?php

declare(strict_types=1);

namespace Tests\Feature\Diagnostics;

use Tests\TestCase;

final class DiagnosticResultVerificationTest extends TestCase
{
    public function test_planned_scaffold_is_skipped(): void
    {
        $this->markTestSkipped('Planned scaffold; not implemented.');
    }
}
