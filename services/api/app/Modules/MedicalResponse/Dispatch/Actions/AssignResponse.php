<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\Dispatch\Actions;

use App\Modules\MedicalResponse\ActiveResponses\Enums\ActiveResponseStatus;
use App\Modules\MedicalResponse\ActiveResponses\Models\ActiveResponse;
use App\Modules\MedicalResponse\Dispatch\Models\DispatchEvent;
use App\Modules\MedicalResponse\ResponseAssignments\Models\ResponseAssignment;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Sends an active responder of the response's own workspace, and optionally one
 * of its active vehicles, to a response that is still under way. The assignment
 * and a dispatch event are written together. A responder is never sent twice to
 * the same response while an earlier assignment still stands.
 * Call inside a transaction.
 *
 * @return array{assignment: ResponseAssignment, event: DispatchEvent, workspaceId: string}
 */
final class AssignResponse
{
    /**
     * @param  array<string, mixed>  $input  the validated body
     * @return array{assignment: ResponseAssignment, event: DispatchEvent, workspaceId: string}
     */
    public function handle(User $actor, array $input): array
    {
        $response = ActiveResponse::query()->whereKey($input['responseId'])->lockForUpdate()->firstOrFail();
        abort_unless(in_array($response->status, [ActiveResponseStatus::Accepted, ActiveResponseStatus::Dispatched, ActiveResponseStatus::OnScene, ActiveResponseStatus::Transporting], true),
            409, 'This response is not under way.');
        $responderWorkspace = DB::table('responders')->join('memberships', 'memberships.id', '=', 'responders.membership_id')
            ->where('responders.id', $input['responderId'])->where('responders.status', 'active')->value('memberships.workspace_id');
        abort_unless($responderWorkspace === $response->workspace_id, 422, 'The responder is not an active responder of this workspace.');
        if (($input['vehicleId'] ?? null) !== null) {
            abort_unless(DB::table('fleet_vehicles')->where('id', $input['vehicleId'])->where('workspace_id', $response->workspace_id)->where('status', 'active')->exists(),
                422, 'The vehicle is not an active vehicle of this workspace.');
        }
        abort_if(ResponseAssignment::query()->where('response_id', $response->id)->where('responder_id', $input['responderId'])
            ->whereIn('status', ['assigned', 'accepted'])->exists(), 409, 'This responder is already assigned here.');

        $assignment = ResponseAssignment::query()->create([
            'response_id' => $response->id,
            'responder_id' => $input['responderId'],
            'vehicle_id' => $input['vehicleId'] ?? null,
            'assigned_by' => $actor->id,
            'assigned_at' => now(),
            'status' => 'assigned',
        ]);
        $event = DispatchEvent::query()->create([
            'request_id' => $response->request_id,
            'response_id' => $response->id,
            'dispatcher_id' => $actor->id,
            'event_type' => 'assigned',
            'note' => $input['note'] ?? null,
            'occurred_at' => now(),
        ]);

        return ['assignment' => $assignment->refresh(), 'event' => $event->refresh(), 'workspaceId' => $response->workspace_id];
    }
}
