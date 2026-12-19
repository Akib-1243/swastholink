<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\Readiness\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `readiness_checks`.
 *
 * @property string $id
 * @property string $workspace_id
 * @property string|null $vehicle_id
 * @property string $checked_by
 * @property array<string, mixed> $checklist
 * @property string $outcome
 * @property \Illuminate\Support\Carbon $checked_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class ReadinessCheck extends Model
{
    use HasUuids;

    protected $table = 'readiness_checks';

    protected $fillable = [
        'workspace_id',
        'vehicle_id',
        'checked_by',
        'checklist',
        'outcome',
        'checked_at',
    ];

    protected $attributes = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'checklist' => 'array',
            'checked_at' => 'datetime',
        ];
    }
}
