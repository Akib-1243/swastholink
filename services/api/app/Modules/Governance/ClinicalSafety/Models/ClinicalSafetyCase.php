<?php

declare(strict_types=1);

namespace App\Modules\Governance\ClinicalSafety\Models;

use App\Modules\Governance\ClinicalSafety\Enums\ClinicalSafetyCaseStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * Something in the care of a workspace that could harm a patient, and what is done against it.
 *
 * @property string $id
 * @property string $workspace_id
 * @property string|null $record_id
 * @property string $title
 * @property string $hazard
 * @property string|null $mitigation
 * @property string $written_by
 * @property string|null $approved_by
 * @property Carbon|null $approved_at
 * @property ClinicalSafetyCaseStatus $status
 * @property int $version
 * @property Carbon|null $created_at
 */
final class ClinicalSafetyCase extends Model
{
    use HasSteps;
    use HasUuids;

    protected $fillable = ['workspace_id', 'record_id', 'title', 'hazard', 'mitigation', 'written_by', 'approved_by', 'approved_at', 'status'];

    protected $attributes = ['status' => 'draft', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['approved_at' => 'datetime', 'status' => ClinicalSafetyCaseStatus::class];
    }
}
