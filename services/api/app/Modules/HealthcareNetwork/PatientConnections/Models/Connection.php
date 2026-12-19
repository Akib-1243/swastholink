<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\PatientConnections\Models;

use App\Modules\HealthcareNetwork\PatientConnections\Enums\ConnectionStatus;
use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\HealthcareNetwork\Professionals\Models\Professional;
use App\Modules\Platform\Workspaces\Models\Workspace;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * A patient and one provider who agreed to know each other. It gives no access to records.
 *
 * @property string $id
 * @property string $patient_id
 * @property string|null $professional_id
 * @property string|null $workspace_id
 * @property string $requested_by
 * @property ConnectionStatus $status
 * @property Carbon|null $responded_at
 * @property Carbon|null $ended_at
 * @property Carbon|null $created_at
 */
final class Connection extends Model
{
    use HasUuids;

    protected $table = 'patient_connections';

    protected $fillable = ['patient_id', 'professional_id', 'workspace_id', 'requested_by'];

    protected $attributes = ['status' => 'requested'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['status' => ConnectionStatus::class, 'responded_at' => 'datetime', 'ended_at' => 'datetime'];
    }

    public function requestedByPatient(): bool
    {
        return $this->requested_by === $this->patient?->user_id;
    }

    /** Locks the row first, so two answers at the same moment cannot both succeed. */
    public function changeStatus(ConnectionStatus $next): void
    {
        $this->newQuery()->lockForUpdate()->findOrFail($this->getKey());
        $this->refresh();
        abort_unless($this->status->canBecome($next), 409, "This connection is already {$this->status->value}.");
        $this->status = $next;
        if ($next === ConnectionStatus::Ended) {
            $this->ended_at = now();
        } else {
            $this->responded_at = now();
        }
        $this->save();
    }

    /**
     * @return BelongsTo<Patient, $this>
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class, 'patient_id');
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
}
