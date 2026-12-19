<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Requisitions\Models;

use App\Modules\SupplyChain\Requisitions\Enums\RequisitionStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `requisitions`.
 *
 * @property string $id
 * @property string|null $case_id
 * @property string $workspace_id
 * @property string $warehouse_id
 * @property string $requisition_number
 * @property string $requested_by
 * @property \Illuminate\Support\Carbon|null $needed_on
 * @property string|null $approved_by
 * @property \Illuminate\Support\Carbon|null $approved_at
 * @property RequisitionStatus $status
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class Requisition extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'requisitions';

    protected $fillable = [
        'case_id',
        'workspace_id',
        'warehouse_id',
        'requisition_number',
        'requested_by',
        'needed_on',
        'approved_by',
        'approved_at',
        'status',
    ];

    protected $attributes = ['version' => 1, 'status' => 'draft'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'needed_on' => 'date',
            'approved_at' => 'datetime',
            'version' => 'integer',
            'status' => RequisitionStatus::class,
        ];
    }
}
