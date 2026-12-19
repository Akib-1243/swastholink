<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\ResponseAssignments\Models;

use App\Modules\MedicalResponse\ResponseAssignments\Enums\ResponseAssignmentStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `response_assignments`.
 *
 * @property string $id
 * @property string $response_id
 * @property string $responder_id
 * @property string|null $vehicle_id
 * @property string $assigned_by
 * @property \Illuminate\Support\Carbon $assigned_at
 * @property \Illuminate\Support\Carbon|null $accepted_at
 * @property \Illuminate\Support\Carbon|null $released_at
 * @property ResponseAssignmentStatus $status
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class ResponseAssignment extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'response_assignments';

    protected $fillable = [
        'response_id',
        'responder_id',
        'vehicle_id',
        'assigned_by',
        'assigned_at',
        'accepted_at',
        'released_at',
        'status',
    ];

    protected $attributes = ['version' => 1, 'status' => 'assigned'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'assigned_at' => 'datetime',
            'accepted_at' => 'datetime',
            'released_at' => 'datetime',
            'version' => 'integer',
            'status' => ResponseAssignmentStatus::class,
        ];
    }
}
