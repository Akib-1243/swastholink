<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CarePrograms\Models;

use App\Modules\CareDelivery\CarePrograms\Enums\CareProgramStatus;
use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * A program a workspace offers, for example diabetes care. It holds nothing about a patient.
 *
 * @property string $id
 * @property string $workspace_id
 * @property string $name
 * @property string|null $description
 * @property string|null $condition_code
 * @property CareProgramStatus $status
 * @property int $version
 * @property Carbon|null $created_at
 */
final class CareProgram extends Model
{
    use HasUuids;
    use HasVersion;

    protected $fillable = ['workspace_id', 'name', 'description', 'condition_code', 'status'];

    protected $attributes = ['status' => 'draft', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['status' => CareProgramStatus::class];
    }
}
