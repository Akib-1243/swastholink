<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Bookings\Models;

use App\Modules\HealthcareAccess\Bookings\Enums\BookingStatus;
use App\Modules\HealthcareAccess\Offerings\Models\ServiceOffering;
use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\Platform\Workspaces\Models\Workspace;
use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A request by a patient for a service from a provider.
 *
 * @property string $id
 * @property string $patient_id
 * @property string $workspace_id
 * @property string|null $service_offering_id
 * @property string|null $appointment_id
 * @property string $status
 * @property string|null $patient_note
 * @property int $version
 */
final class Booking extends Model
{
    use HasUuids;
    use HasVersion;

    protected $fillable = ['patient_id', 'workspace_id', 'service_offering_id', 'appointment_id',
        'status', 'patient_note',
        'availability_id',
        'order_item_id',
    ];

    protected $table = 'bookings';

    protected $attributes = ['status' => 'requested', 'version' => 1];

    protected $casts = ['version' => 'integer'];

    /** The state the booking is in, as an enum. */
    public function state(): ?BookingStatus
    {
        return BookingStatus::tryFrom((string) $this->status);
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
     * @return BelongsTo<ServiceOffering, $this>
     */
    public function offering(): BelongsTo
    {
        return $this->belongsTo(ServiceOffering::class, 'service_offering_id');
    }
}
