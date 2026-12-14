<?php

declare(strict_types=1);

namespace Tests\Feature\Documents;

use Tests\TestCase;

final class PrivateDocumentAccessTest extends TestCase
{
    public function test_planned_scaffold_is_skipped(): void
    {
        $this->markTestSkipped('Planned scaffold; not implemented.');
    }
}
