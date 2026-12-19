<?php

declare(strict_types=1);

namespace App\Modules\Privacy\DataRetention\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * A reason why data is kept longer than its retention rule allows.
 *
 * @property string $id
 * @property string $scope_id
 * @property string $reason
 * @property Carbon $placed_at
 * @property Carbon|null $released_at
 */
final class LegalHold extends Model
{
    use HasUuids;

    protected $table = 'legal_holds';

    protected $fillable = ['scope_id', 'reason', 'placed_at', 'released_at', 'patient_id', 'workspace_id', 'reason_code', 'reference', 'starts_at'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'placed_at' => 'datetime',
            'released_at' => 'datetime',
            'starts_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<RetentionRule, $this>
     */
    public function scope(): BelongsTo
    {
        return $this->belongsTo(RetentionRule::class, 'scope_id');
    }
}
