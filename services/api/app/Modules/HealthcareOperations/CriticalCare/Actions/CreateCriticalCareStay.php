<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\CriticalCare\Actions;

use App\Modules\HealthcareOperations\CriticalCare\Models\CriticalCareStay;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Clinical\HospitalWriteGuard;
use Illuminate\Support\Carbon;

/**
 * Starts critical care for an admitted patient, in a ward of the same hospital.
 *
 * Call inside the request's transaction.
 */
final class CreateCriticalCareStay
{
    public function __construct(
        private HospitalWriteGuard $guard,
    ) {}

    /**
     * @param  array<string, mixed>  $input  the validated body
     * @return array{0: CriticalCareStay, 1: string} the record and its workspace
     */
    public function handle(array $input, User $actor): array
    {
        $stay = $this->guard->stay($actor, $input['stayId']);
        abort_unless($stay->status->value === 'admitted', 409, 'Only an admitted patient can start critical care.');
        $workspaceId = $this->guard->ward($actor, $input['wardId']);
        abort_unless($workspaceId === $stay->workspace_id, 422, 'The ward is not in the stay\'s hospital.');
        abort_if(CriticalCareStay::query()->where('stay_id', $stay->id)->where('status', 'active')->exists(), 409, 'Critical care has already started for this stay.');

        $record = CriticalCareStay::query()->create([
            'stay_id' => $input['stayId'],
            'ward_id' => $input['wardId'],
            'started_at' => isset($input['startedAt']) ? Carbon::parse($input['startedAt'])->utc() : now(),
            'ventilated' => $input['ventilated'] ?? false,
        ]);

        return [$record->refresh(), $workspaceId];
    }
}
