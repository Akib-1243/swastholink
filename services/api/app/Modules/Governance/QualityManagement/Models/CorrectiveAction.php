<?php

declare(strict_types=1);

namespace App\Modules\Governance\QualityManagement\Models;

use App\Modules\Governance\IncidentManagement\Models\Incident;
use App\Modules\Governance\QualityManagement\Enums\CorrectiveActionStatus;
use App\Modules\Governance\RiskManagement\Models\RiskRegister;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * The work that answers a quality event, a risk or an incident.
 *
 * @property string $id
 * @property string|null $incident_id
 * @property string|null $quality_event_id
 * @property string|null $risk_id
 * @property string $title
 * @property string $owner_id
 * @property \Illuminate\Support\Carbon $due_on
 * @property \Illuminate\Support\Carbon|null $completed_at
 * @property string|null $verified_by
 * @property CorrectiveActionStatus $status
 * @property int $version
 */
final class CorrectiveAction extends Model
{
    use HasSteps;
    use HasUuids;

    protected $fillable = ['incident_id', 'quality_event_id', 'risk_id', 'title', 'owner_id',
        'due_on', 'completed_at', 'verified_by', 'status'];

    protected $table = 'corrective_actions';

    protected $attributes = ['status' => 'open', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'due_on' => 'date',
            'completed_at' => 'immutable_datetime',
            'status' => CorrectiveActionStatus::class,
        ];
    }

    /**
     * @return BelongsTo<QualityEvent, $this>
     */
    public function qualityEvent(): BelongsTo
    {
        return $this->belongsTo(QualityEvent::class, 'quality_event_id');
    }

    /**
     * @return BelongsTo<Incident, $this>
     */
    public function incident(): BelongsTo
    {
        return $this->belongsTo(Incident::class, 'incident_id');
    }

    /**
     * @return BelongsTo<RiskRegister, $this>
     */
    public function risk(): BelongsTo
    {
        return $this->belongsTo(RiskRegister::class, 'risk_id');
    }
}
