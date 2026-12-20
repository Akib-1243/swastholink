<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Notifications\Services;

use App\Modules\SharedServices\Notifications\Models\OutboxEvent;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

/**
 * Records a business event in the outbox (gap G-10).
 *
 * Call inside the transaction of the change it describes, so the change and
 * its event commit or roll back together. The payload carries ids and minimal
 * fields only — never free clinical text.
 */
final class OutboxService
{
    /**
     * @param  array<string, mixed>  $payload
     * @param  string|null  $workspaceId  the workspace the change belongs to; its organisation scopes the event
     */
    public function record(
        string $eventType,
        string $subjectType,
        string $subjectId,
        array $payload = [],
        ?CarbonInterface $availableAt = null,
        ?string $workspaceId = null,
    ): OutboxEvent {
        $eventType = trim($eventType);
        $subjectType = trim($subjectType);

        if ($eventType === '' || strlen($eventType) > 120) {
            throw new InvalidArgumentException('An event type of 1 to 120 characters is required.');
        }

        if ($subjectType === '' || strlen($subjectType) > 64) {
            throw new InvalidArgumentException('A subject type of 1 to 64 characters is required.');
        }

        if (! Str::isUuid($subjectId)) {
            throw new InvalidArgumentException('The subject id must be a UUID.');
        }

        if ($workspaceId !== null && ! Str::isUuid($workspaceId)) {
            throw new InvalidArgumentException('The workspace id must be a UUID.');
        }

        return OutboxEvent::query()->create([
            'event_type' => $eventType,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
            'organization_id' => $this->organizationOf($workspaceId),
            'payload' => $payload,
            'available_at' => $availableAt ?? now(),
        ]);
    }

    /** The organisation that owns a workspace, or null when the workspace is personal or unknown. */
    private function organizationOf(?string $workspaceId): ?string
    {
        if ($workspaceId === null) {
            return null;
        }

        $organizationId = DB::table('workspaces')->where('id', $workspaceId)->value('organization_id');

        return is_string($organizationId) ? $organizationId : null;
    }
}
