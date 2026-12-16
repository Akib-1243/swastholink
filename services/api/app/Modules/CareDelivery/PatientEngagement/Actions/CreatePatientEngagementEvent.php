<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\PatientEngagement\Actions;

use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\CareDelivery\PatientEngagement\Models\PatientEngagementEvent;
use App\Modules\CareDelivery\PatientEngagement\Requests\StorePatientEngagementEventRequest;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Timestamp;

/** Call inside a transaction. */
final class CreatePatientEngagementEvent
{
    public function __construct(private CareAccess $access) {}

    public function handle(StorePatientEngagementEventRequest $request, User $user): PatientEngagementEvent
    {
        $patientId = $request->string('patientId')->toString();
        $workspaceId = $request->string('workspaceId')->toString();
        $this->access->authorizeWrite($user, $patientId, $workspaceId);

        return PatientEngagementEvent::query()->create([
            'patient_id' => $patientId,
            'workspace_id' => $workspaceId,
            'channel' => $request->validated('channel'),
            'event_type' => $request->validated('eventType'),
            'occurred_at' => Timestamp::from($request, 'occurredAt'),
            'recorded_by' => $user->id,
        ]);
    }
}
