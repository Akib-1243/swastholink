<?php

declare(strict_types=1);

namespace App\Modules\Platform\Audit\Contracts;

/**
 * Someone opened or changed a clinical record.
 *
 * The domain that owns the data implements this, so Platform audits it without
 * depending on that domain. Identifiers only: never put record contents here.
 */
interface ClinicalAccessEvent
{
    public function actorUserId(): string;

    public function workspaceId(): string;

    public function recordId(): string;

    /** One of success, denied, ignored or failure. */
    public function outcome(): string;
}
