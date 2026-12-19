<?php

declare(strict_types=1);

namespace App\Modules\Finance\Claims\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One line of a claim, a row of `claim_items`.
 *
 * @property string $id
 * @property string $claim_id
 * @property string $invoice_item_id
 * @property int $claimed_minor
 * @property int|null $approved_minor
 * @property string|null $rejection_code
 */
final class ClaimItem extends Model
{
    use HasUuids;

    protected $table = 'claim_items';

    protected $fillable = [
        'claim_id',
        'invoice_item_id',
        'claimed_minor',
        'approved_minor',
        'rejection_code',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'claimed_minor' => 'integer',
            'approved_minor' => 'integer',
        ];
    }
}
