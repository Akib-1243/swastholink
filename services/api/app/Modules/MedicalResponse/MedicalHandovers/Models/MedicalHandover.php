<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\MedicalHandovers\Models;

use App\Modules\MedicalResponse\MedicalHandovers\Enums\MedicalHandoverStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `medical_handovers`.
 *
 * @property string $id
 * @property string|null $transfer_id
 * @property string|null $response_id
 * @property string $handed_by
 * @property string|null $receiving_user_id
 * @property string|null $summary_record_id
 * @property string|null $document_id
 * @property \Illuminate\Support\Carbon $offered_at
 * @property \Illuminate\Support\Carbon|null $accepted_at
 * @property MedicalHandoverStatus $status
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class MedicalHandover extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'medical_handovers';

    protected $fillable = [
        'transfer_id',
        'response_id',
        'handed_by',
        'receiving_user_id',
        'summary_record_id',
        'document_id',
        'offered_at',
        'accepted_at',
        'status',
    ];

    protected $attributes = ['version' => 1, 'status' => 'offered'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'offered_at' => 'datetime',
            'accepted_at' => 'datetime',
            'version' => 'integer',
            'status' => MedicalHandoverStatus::class,
        ];
    }
}
