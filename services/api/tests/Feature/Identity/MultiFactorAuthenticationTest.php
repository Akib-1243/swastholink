<?php

declare(strict_types=1);

namespace Tests\Feature\Identity;

use Tests\TestCase;

final class MultiFactorAuthenticationTest extends TestCase
{
    public function test_planned_scaffold_is_skipped(): void
    {
        $this->markTestSkipped('Planned scaffold; not implemented.');
    }
}
