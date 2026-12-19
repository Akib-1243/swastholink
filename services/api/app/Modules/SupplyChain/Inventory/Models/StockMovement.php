<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Inventory\Models;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\SupplyChain\Inventory\Enums\StockMovementType;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * Stock that came in or went out. Never changed: a mistake is corrected with another movement.
 *
 * @property string $id
 * @property string $warehouse_id
 * @property string $batch_id
 * @property string $quantity_delta
 * @property StockMovementType $movement_type
 * @property string|null $reason_code
 * @property string|null $source_type
 * @property string|null $source_id
 * @property string $moved_by
 * @property Carbon $occurred_at
 * @property string $idempotency_key
 * @property-read User|null $mover
 */
final class StockMovement extends Model
{
    use HasUuids;

    public const UPDATED_AT = null;

    protected $fillable = ['warehouse_id', 'batch_id', 'quantity_delta', 'movement_type', 'reason_code', 'source_type', 'source_id', 'moved_by', 'occurred_at', 'idempotency_key'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['movement_type' => StockMovementType::class, 'occurred_at' => 'datetime'];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function mover(): BelongsTo
    {
        return $this->belongsTo(User::class, 'moved_by');
    }
}
