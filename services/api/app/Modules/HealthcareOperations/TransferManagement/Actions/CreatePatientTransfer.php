<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\TransferManagement\Actions;

use App\Modules\HealthcareOperations\TransferManagement\Models\PatientTransfer;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Clinical\HospitalWriteGuard;
use Illuminate\Support\Facades\DB;

/**
 * Asks to move an admitted patient to another ward of the same hospital.
 *
 * Call inside the request's transaction.
 */
final class CreatePatientTransfer
{
    public function __construct(
        private HospitalWriteGuard $guard,
    ) {}

    /**
     * @param  array<string, mixed>  $input  the validated body
     * @return array{0: PatientTransfer, 1: string} the record and its workspace
     */
    public function handle(array $input, User $actor): array
    {
        $stay = $this->guard->stay($actor, $input['stayId']);
        abort_unless($stay->status->value === 'admitted', 409, 'Only an admitted patient can be transferred.');
        $workspaceId = $this->guard->ward($actor, $input['toWardId']);
        abort_unless($workspaceId === $stay->workspace_id, 422, 'The ward is not in the stay\'s hospital.');
        if (isset($input['toBedId'])) {
            abort_unless(DB::table('beds')->where('id', $input['toBedId'])->where('ward_id', $input['toWardId'])->exists(), 422, 'The bed is not in that ward.');
        }
        abort_if(PatientTransfer::query()->where('stay_id', $stay->id)->where('status', 'requested')->exists(), 409, 'A transfer is already waiting for this stay.');
        $fromWardId = DB::table('bed_assignments')->join('beds', 'beds.id', '=', 'bed_assignments.bed_id')
            ->where('bed_assignments.stay_id', $stay->id)->whereNull('bed_assignments.ends_at')->value('beds.ward_id');

        $record = PatientTransfer::query()->create([
            'stay_id' => $stay->id,
            'from_ward_id' => $fromWardId,
            'to_ward_id' => $input['toWardId'],
            'to_bed_id' => $input['toBedId'] ?? null,
            'requested_by' => $actor->id,
            'reason' => $input['reason'] ?? null,
        ]);

        return [$record->refresh(), $workspaceId];
    }
}
