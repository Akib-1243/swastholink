<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\BloodServices\Models;

use App\Modules\HealthcareOperations\BloodServices\Enums\BloodCrossmatchStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * The test of one blood unit against one patient's request.
 *
 * The crossmatch belongs to the request it serves, and through it to the
 * workspace that raised the request.
 *
 * @property string $id
 * @property string $request_id
 * @property string $unit_id
 * @property string $tested_by
 * @property string $result
 * @property \Illuminate\Support\Carbon $tested_at
 * @property \Illuminate\Support\Carbon|null $reserved_until
 * @property \Illuminate\Support\Carbon|null $issued_at
 * @property string|null $issued_by
 * @property string|null $emergency_release_reason
 * @property BloodCrossmatchStatus $status
 * @property int $version
 */
final class BloodCrossmatch extends Model
{
    use HasSteps;
    use HasUuids;

    protected $fillable = ['request_id', 'unit_id', 'tested_by', 'result', 'tested_at',
        'reserved_until', 'issued_at', 'issued_by', 'emergency_release_reason', 'status'];

    protected $attributes = ['status' => 'tested', 'result' => 'not_done', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tested_at' => 'immutable_datetime',
            'reserved_until' => 'immutable_datetime',
            'issued_at' => 'immutable_datetime',
            'status' => BloodCrossmatchStatus::class,
        ];
    }

    /**
     * @return BelongsTo<BloodRequest, $this>
     */
    public function request(): BelongsTo
    {
        return $this->belongsTo(BloodRequest::class, 'request_id');
    }

    /**
     * @return BelongsTo<BloodUnit, $this>
     */
    public function unit(): BelongsTo
    {
        return $this->belongsTo(BloodUnit::class, 'unit_id');
    }
}
