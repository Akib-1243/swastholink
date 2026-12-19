<?php

declare(strict_types=1);

namespace App\Modules\Privacy\ConsentManagement\Models;

use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Workspaces\Models\Workspace;
use App\Modules\Privacy\ConsentManagement\Enums\ConsentPurpose;
use App\Modules\Privacy\ConsentManagement\Enums\ConsentStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * A patient's permission for one provider: which records, what for, and until when.
 *
 * @property string $id
 * @property string $patient_id
 * @property string $requested_by
 * @property string|null $grantor_user_id
 * @property string|null $recipient_user_id
 * @property string|null $recipient_workspace_id
 * @property ConsentPurpose $purpose
 * @property ConsentStatus $status
 * @property Carbon $valid_from
 * @property Carbon $valid_until
 * @property Carbon|null $revoked_at
 * @property int $version
 * @property Carbon|null $created_at
 */
final class Consent extends Model
{
    use HasUuids;

    protected $table = 'consent_grants';

    protected $fillable = ['patient_id', 'requested_by', 'grantor_user_id', 'recipient_user_id', 'recipient_workspace_id', 'purpose', 'status', 'valid_from', 'valid_until', 'revoked_at', 'consent_version_id', 'capture_method', 'relationship_id', 'signer_name'];

    protected $attributes = ['version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'purpose' => ConsentPurpose::class,
            'status' => ConsentStatus::class,
            'valid_from' => 'datetime',
            'valid_until' => 'datetime',
            'revoked_at' => 'datetime',
        ];
    }

    /**
     * Agreed by the patient and not past its end date.
     *
     * @param  Builder<Consent>  $query
     */
    public function scopeUnexpired(Builder $query): void
    {
        $query->where('consent_grants.status', ConsentStatus::Active)->where('consent_grants.valid_until', '>', now());
    }

    /** Checked on every read, so expiry never waits for a job. */
    public function currentStatus(): ConsentStatus
    {
        return $this->status === ConsentStatus::Active && ! $this->valid_until->isFuture() ? ConsentStatus::Expired : $this->status;
    }

    /**
     * Locks the row, checks it is still in the expected state and changes it.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function changeFrom(ConsentStatus $expected, array $attributes): void
    {
        $this->newQuery()->lockForUpdate()->findOrFail($this->getKey());
        $this->refresh();
        abort_unless($this->status === $expected, 409, "This consent is already {$this->currentStatus()->value}.");
        $this->fill($attributes);
        $this->version++;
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
     * @return BelongsTo<User, $this>
     */
    public function recipientUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recipient_user_id');
    }

    /**
     * @return BelongsTo<Workspace, $this>
     */
    public function recipientWorkspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class, 'recipient_workspace_id');
    }

    /**
     * @return HasMany<ConsentScope, $this>
     */
    public function scopes(): HasMany
    {
        return $this->hasMany(ConsentScope::class, 'consent_id')->orderBy('id');
    }

    /**
     * @return HasMany<ConsentEvent, $this>
     */
    public function events(): HasMany
    {
        return $this->hasMany(ConsentEvent::class, 'consent_id')->orderBy('occurred_at')->orderBy('id');
    }
}
