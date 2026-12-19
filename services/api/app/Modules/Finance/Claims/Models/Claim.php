<?php

declare(strict_types=1);

namespace App\Modules\Finance\Claims\Models;

use App\Modules\Finance\Claims\Enums\ClaimStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * One row of `claims`.
 *
 * @property string $id
 * @property string $coverage_id
 * @property string $invoice_id
 * @property string $claim_number
 * @property string $currency
 * @property int $claimed_minor
 * @property int|null $approved_minor
 * @property \Illuminate\Support\Carbon|null $submitted_at
 * @property \Illuminate\Support\Carbon|null $decided_at
 * @property string|null $decided_by
 * @property ClaimStatus $status
 * @property string|null $rejection_code
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class Claim extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'claims';

    protected $fillable = [
        'coverage_id',
        'invoice_id',
        'claim_number',
        'currency',
        'claimed_minor',
        'approved_minor',
        'submitted_at',
        'decided_at',
        'decided_by',
        'status',
        'rejection_code',
    ];

    protected $attributes = ['version' => 1, 'status' => 'draft'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'claimed_minor' => 'integer',
            'approved_minor' => 'integer',
            'submitted_at' => 'datetime',
            'decided_at' => 'datetime',
            'version' => 'integer',
            'status' => ClaimStatus::class,
        ];
    }

    /**
     * @return HasMany<ClaimItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(ClaimItem::class, 'claim_id');
    }
}
