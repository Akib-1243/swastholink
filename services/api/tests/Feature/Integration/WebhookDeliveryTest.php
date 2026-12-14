<?php

declare(strict_types=1);

namespace Tests\Feature\Integration;

use Tests\TestCase;

final class WebhookDeliveryTest extends TestCase
{
    public function test_planned_scaffold_is_skipped(): void
    {
        $this->markTestSkipped('Planned scaffold; not implemented.');
    }
}
