<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Procurement\Models;

use App\Modules\SupplyChain\Procurement\Enums\ProcurementCaseStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `procurement_cases`.
 *
 * @property string $id
 * @property string $workspace_id
 * @property string $case_number
 * @property string $title
 * @property string $requested_by
 * @property ProcurementCaseStatus $status
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class ProcurementCase extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'procurement_cases';

    protected $fillable = [
        'workspace_id',
        'case_number',
        'title',
        'requested_by',
        'status',
    ];

    protected $attributes = ['version' => 1, 'status' => 'open'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'version' => 'integer',
            'status' => ProcurementCaseStatus::class,
        ];
    }
}
