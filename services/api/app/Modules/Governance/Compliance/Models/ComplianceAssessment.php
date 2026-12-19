<?php

declare(strict_types=1);

namespace App\Modules\Governance\Compliance\Models;

use App\Modules\Governance\Compliance\Enums\ComplianceAssessmentStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `compliance_assessments`.
 *
 * @property string $id
 * @property string|null $workspace_id
 * @property string $framework
 * @property string $assessor_id
 * @property \Illuminate\Support\Carbon|null $assessed_at
 * @property string|null $result
 * @property string|null $document_id
 * @property ComplianceAssessmentStatus $status
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class ComplianceAssessment extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'compliance_assessments';

    protected $fillable = [
        'workspace_id',
        'framework',
        'assessor_id',
        'assessed_at',
        'result',
        'document_id',
        'status',
    ];

    protected $attributes = ['version' => 1, 'status' => 'planned'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'assessed_at' => 'datetime',
            'version' => 'integer',
            'status' => ComplianceAssessmentStatus::class,
        ];
    }
}
