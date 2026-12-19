<?php

declare(strict_types=1);

namespace App\Modules\Finance\Estimates\Models;

use App\Modules\Finance\Estimates\Enums\EstimateStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `estimates`.
 *
 * @property string $id
 * @property string $patient_id
 * @property string $workspace_id
 * @property string $estimate_number
 * @property string $currency
 * @property int $total_minor
 * @property \Illuminate\Support\Carbon|null $expires_at
 * @property EstimateStatus $status
 * @property string $created_by
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class Estimate extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'estimates';

    protected $fillable = [
        'patient_id',
        'workspace_id',
        'estimate_number',
        'currency',
        'total_minor',
        'expires_at',
        'status',
        'created_by',
    ];

    protected $attributes = ['version' => 1, 'status' => 'draft'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'total_minor' => 'integer',
            'expires_at' => 'datetime',
            'version' => 'integer',
            'status' => EstimateStatus::class,
        ];
    }
}
