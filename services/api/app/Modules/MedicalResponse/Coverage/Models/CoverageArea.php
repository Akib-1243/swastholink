<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\Coverage\Models;

use App\Modules\MedicalResponse\Coverage\Enums\CoverageAreaStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `coverage_areas`.
 *
 * @property string $id
 * @property string $workspace_id
 * @property string $area_id
 * @property string|null $hours_text
 * @property CoverageAreaStatus $status
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class CoverageArea extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'coverage_areas';

    protected $fillable = [
        'workspace_id',
        'area_id',
        'hours_text',
        'status',
    ];

    protected $attributes = ['version' => 1, 'status' => 'active'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'version' => 'integer',
            'status' => CoverageAreaStatus::class,
        ];
    }
}
