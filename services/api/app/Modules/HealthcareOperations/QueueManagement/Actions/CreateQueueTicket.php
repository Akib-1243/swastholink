<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\QueueManagement\Actions;

use App\Modules\HealthcareOperations\QueueManagement\Models\QueueTicket;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Clinical\HospitalWriteGuard;
use Illuminate\Support\Facades\DB;

/**
 * Checks a patient in and gives the next ticket number of the department for today.
 *
 * Call inside the request's transaction.
 */
final class CreateQueueTicket
{
    public function __construct(
        private HospitalWriteGuard $guard,
    ) {}

    /**
     * @param  array<string, mixed>  $input  the validated body
     * @return array{0: QueueTicket, 1: string} the record and its workspace
     */
    public function handle(array $input, User $actor): array
    {
        // A queue ticket holds no clinical content, so working in the workspace is enough.
        $workspaceId = $this->guard->actsIn($actor, $input['workspaceId']);
        $this->guard->department($input['departmentId'], $workspaceId);
        if (isset($input['checkInPointId'])) {
            abort_unless(DB::table('check_in_points')->where('id', $input['checkInPointId'])->where('workspace_id', $workspaceId)->exists(), 422, 'The check-in point is not part of this workspace.');
        }
        if (isset($input['appointmentId'])) {
            abort_unless(DB::table('appointments')->where('id', $input['appointmentId'])->where('patient_id', $input['patientId'])->exists(), 422, 'The appointment is not this patient\'s.');
        }
        $serviceDate = now()->toDateString();
        // Numbers restart each day in each department; the lock keeps them unique.
        $last = QueueTicket::query()->where('workspace_id', $workspaceId)->where('department_id', $input['departmentId'])
            ->where('service_date', $serviceDate)->lockForUpdate()->max('ticket_number');

        $record = QueueTicket::query()->create([
            'workspace_id' => $workspaceId,
            'department_id' => $input['departmentId'],
            'patient_id' => $input['patientId'],
            'appointment_id' => $input['appointmentId'] ?? null,
            'check_in_point_id' => $input['checkInPointId'] ?? null,
            'service_date' => $serviceDate,
            'ticket_number' => ((int) $last) + 1,
            'priority' => $input['priority'] ?? 'normal',
            'checked_in_at' => now(),
        ]);

        return [$record->refresh(), $workspaceId];
    }
}
