<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\ProfessionalPractice\Models;

use App\Modules\HealthcareNetwork\HealthcareFacilities\Models\HealthcareFacility;
use App\Modules\HealthcareNetwork\ProfessionalPractice\Enums\AffiliationStatus;
use App\Modules\HealthcareNetwork\ProfessionalPractice\Enums\AffiliationType;
use App\Modules\HealthcareNetwork\Professionals\Models\Professional;
use App\Modules\Platform\Organizations\Models\Department;
use App\Modules\Platform\Workspaces\Models\Workspace;
use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * Where a professional works. It describes the work and gives no access; access comes from membership and consent.
 *
 * @property string $id
 * @property string $professional_id
 * @property string $workspace_id
 * @property string|null $facility_id
 * @property string|null $department_id
 * @property AffiliationType $affiliation_type
 * @property AffiliationStatus $status
 * @property Carbon|null $starts_on
 * @property Carbon|null $ends_on
 * @property int $version
 */
final class ProfessionalAffiliation extends Model
{
    use HasUuids, HasVersion;

    protected $fillable = ['professional_id', 'workspace_id', 'facility_id', 'department_id', 'affiliation_type', 'status', 'starts_on', 'ends_on'];

    protected $attributes = ['status' => 'requested', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['affiliation_type' => AffiliationType::class, 'status' => AffiliationStatus::class, 'starts_on' => 'date', 'ends_on' => 'date'];
    }

    /**
     * @return BelongsTo<Professional, $this>
     */
    public function professional(): BelongsTo
    {
        return $this->belongsTo(Professional::class, 'professional_id');
    }

    /**
     * @return BelongsTo<Workspace, $this>
     */
    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class, 'workspace_id');
    }

    /**
     * @return BelongsTo<HealthcareFacility, $this>
     */
    public function facility(): BelongsTo
    {
        return $this->belongsTo(HealthcareFacility::class, 'facility_id');
    }

    /**
     * @return BelongsTo<Department, $this>
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }
}
