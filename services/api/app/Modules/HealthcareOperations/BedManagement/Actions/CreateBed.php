<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\BedManagement\Actions;

use App\Modules\HealthcareOperations\BedManagement\Models\Bed;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Clinical\HospitalWriteGuard;

/**
 * Adds a bed to a ward of a facility the actor works in. A new bed is available.
 *
 * Call inside the request's transaction.
 */
final class CreateBed
{
    public function __construct(
        private HospitalWriteGuard $guard,
    ) {}

    /**
     * @param  array<string, mixed>  $input  the validated body
     * @return array{0: Bed, 1: string} the record and its workspace
     */
    public function handle(array $input, User $actor): array
    {
        $workspaceId = $this->guard->ward($actor, $input['wardId']);
        abort_if(Bed::query()->where('ward_id', $input['wardId'])->where('code', $input['code'])->exists(), 409, 'The ward already has a bed with this code.');

        $record = Bed::query()->create([
            'ward_id' => $input['wardId'],
            'code' => $input['code'],
            'bed_type' => $input['bedType'] ?? 'general',
            'label' => $input['label'] ?? null,
        ]);

        return [$record->refresh(), $workspaceId];
    }
}
