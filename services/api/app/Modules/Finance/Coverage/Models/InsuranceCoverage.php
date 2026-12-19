<?php

declare(strict_types=1);

namespace App\Modules\Finance\Coverage\Models;

use App\Modules\Finance\Coverage\Enums\InsuranceCoverageStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `insurance_coverages`.
 *
 * @property string $id
 * @property string $patient_id
 * @property string $insurer_id
 * @property string|null $plan_name
 * @property string $member_reference_encrypted
 * @property string $member_reference_digest
 * @property \Illuminate\Support\Carbon $valid_from
 * @property \Illuminate\Support\Carbon|null $valid_until
 * @property InsuranceCoverageStatus $status
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class InsuranceCoverage extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'insurance_coverages';

    protected $fillable = [
        'patient_id',
        'insurer_id',
        'plan_name',
        'member_reference_encrypted',
        'member_reference_digest',
        'valid_from',
        'valid_until',
        'status',
    ];

    protected $attributes = ['version' => 1, 'status' => 'unverified'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'member_reference_encrypted' => 'encrypted',
            'valid_from' => 'date',
            'valid_until' => 'date',
            'version' => 'integer',
            'status' => InsuranceCoverageStatus::class,
        ];
    }
}
