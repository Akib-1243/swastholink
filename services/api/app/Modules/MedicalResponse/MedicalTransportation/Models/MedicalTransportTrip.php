<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\MedicalTransportation\Models;

use App\Modules\MedicalResponse\MedicalTransportation\Enums\MedicalTransportTripStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `medical_transport_trips`.
 *
 * @property string $id
 * @property string|null $transfer_id
 * @property string|null $response_id
 * @property string $vehicle_id
 * @property \Illuminate\Support\Carbon|null $departure_at
 * @property \Illuminate\Support\Carbon|null $arrival_at
 * @property string|null $distance_km
 * @property int|null $fare_minor
 * @property string|null $currency
 * @property MedicalTransportTripStatus $status
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class MedicalTransportTrip extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'medical_transport_trips';

    protected $fillable = [
        'transfer_id',
        'response_id',
        'vehicle_id',
        'departure_at',
        'arrival_at',
        'distance_km',
        'fare_minor',
        'currency',
        'status',
    ];

    protected $attributes = ['version' => 1, 'status' => 'planned'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'departure_at' => 'datetime',
            'arrival_at' => 'datetime',
            'fare_minor' => 'integer',
            'version' => 'integer',
            'status' => MedicalTransportTripStatus::class,
        ];
    }
}
