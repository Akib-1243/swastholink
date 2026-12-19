<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\Readiness\Actions;

use App\Modules\MedicalResponse\Readiness\Models\ReadinessCheck;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Support\Carbon;

/**
 * Creates a readiness check. The server sets who did it, the reference number and any
 * hash; the form never does.
 */
final class CreateReadinessCheck
{
    /** Field of the body => column. */
    private const array FIELDS = [
        'workspaceId' => 'workspace_id',
        'vehicleId' => 'vehicle_id',
        'checklist' => 'checklist',
        'outcome' => 'outcome',
        'checkedAt' => 'checked_at',
    ];

    /** Fields that hold a moment, stored in UTC. */
    private const array MOMENTS = ['checkedAt'];

    /**
     * The columns behind the fields the body holds. A field left out is left
     * alone, so this also serves a partial change.
     *
     * @param  array<string, mixed>  $input  the validated body
     * @return array<string, mixed>
     */
    public function columns(array $input): array
    {
        $columns = [];
        foreach (self::FIELDS as $field => $column) {
            if (! array_key_exists($field, $input)) {
                continue;
            }
            $value = $input[$field];
            $columns[$column] = $value !== null && in_array($field, self::MOMENTS, true) ? Carbon::parse($value)->utc() : $value;
        }

        return $columns;
    }

    /**
     * Call inside the request's transaction.
     *
     * @param  array<string, mixed>  $input  the validated body
     */
    public function handle(array $input, User $actor): ReadinessCheck
    {
        $record = new ReadinessCheck($this->columns($input));
        $record->checked_by = $actor->id;
        $record->checked_at ??= now();
        $record->save();

        return $record;
    }
}
