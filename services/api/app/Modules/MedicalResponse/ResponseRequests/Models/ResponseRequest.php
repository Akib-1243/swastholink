<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\ResponseRequests\Models;

use App\Modules\MedicalResponse\ResponseRequests\Enums\ResponseRequestStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `response_requests`.
 *
 * @property string $id
 * @property string|null $patient_id
 * @property string|null $requester_id
 * @property string $request_number
 * @property string $callback_phone_encrypted
 * @property string $location_text_encrypted
 * @property string|null $area_id
 * @property string|null $latitude
 * @property string|null $longitude
 * @property int|null $accuracy_m
 * @property string|null $situation_text_encrypted
 * @property \Illuminate\Support\Carbon $requested_at
 * @property string $idempotency_key
 * @property \Illuminate\Support\Carbon|null $cancelled_at
 * @property ResponseRequestStatus $status
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class ResponseRequest extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'response_requests';

    protected $fillable = [
        'patient_id',
        'requester_id',
        'request_number',
        'callback_phone_encrypted',
        'location_text_encrypted',
        'area_id',
        'latitude',
        'longitude',
        'accuracy_m',
        'situation_text_encrypted',
        'requested_at',
        'idempotency_key',
        'cancelled_at',
        'status',
    ];

    protected $attributes = ['version' => 1, 'status' => 'submitted'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'callback_phone_encrypted' => 'encrypted',
            'location_text_encrypted' => 'encrypted',
            'accuracy_m' => 'integer',
            'situation_text_encrypted' => 'encrypted',
            'requested_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'version' => 'integer',
            'status' => ResponseRequestStatus::class,
        ];
    }
}
