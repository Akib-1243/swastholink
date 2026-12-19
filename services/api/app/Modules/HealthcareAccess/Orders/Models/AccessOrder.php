<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Orders\Models;

use App\Modules\HealthcareAccess\Orders\Enums\AccessOrderStatus;
use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\Platform\Workspaces\Models\Workspace;
use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * What a patient ordered from a provider.
 *
 * @property string $id
 * @property string $patient_id
 * @property string $workspace_id
 * @property Carbon $ordered_at
 * @property string $currency
 * @property int $total_minor
 * @property string $status
 * @property int $version
 */
final class AccessOrder extends Model
{
    use HasUuids;
    use HasVersion;

    protected $fillable = ['patient_id', 'workspace_id', 'ordered_at', 'currency', 'total_minor', 'status', 'fulfilment_mode', 'delivery_address_id', 'window_starts_at', 'window_ends_at', 'contact_phone_e164'];

    protected $table = 'access_orders';

    protected $attributes = ['currency' => 'BDT', 'total_minor' => 0, 'status' => 'placed', 'version' => 1];

    protected $casts = [
        'ordered_at' => 'immutable_datetime',
        'total_minor' => 'integer',
        'version' => 'integer',
        'window_starts_at' => 'datetime',
        'window_ends_at' => 'datetime',
    ];

    /** The state the order is in, as an enum. */
    public function state(): ?AccessOrderStatus
    {
        return AccessOrderStatus::tryFrom((string) $this->status);
    }

    /**
     * @return BelongsTo<Patient, $this>
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }

    /**
     * @return BelongsTo<Workspace, $this>
     */
    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class, 'workspace_id');
    }

    /**
     * @return HasMany<AccessOrderItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(AccessOrderItem::class, 'order_id');
    }
}
