<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\Responders\Models;

use App\Modules\MedicalResponse\Responders\Enums\ResponderStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `responders`.
 *
 * @property string $id
 * @property string $membership_id
 * @property string|null $professional_id
 * @property string $responder_type
 * @property \Illuminate\Support\Carbon|null $certification_expires_on
 * @property ResponderStatus $status
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class Responder extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'responders';

    protected $fillable = [
        'membership_id',
        'professional_id',
        'responder_type',
        'certification_expires_on',
        'status',
    ];

    protected $attributes = ['version' => 1, 'status' => 'available'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'certification_expires_on' => 'date',
            'version' => 'integer',
            'status' => ResponderStatus::class,
        ];
    }
}
