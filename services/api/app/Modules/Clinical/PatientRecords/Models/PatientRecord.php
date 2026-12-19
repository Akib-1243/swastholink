<?php

declare(strict_types=1);

namespace App\Modules\Clinical\PatientRecords\Models;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordStatus;
use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\Interoperability\DataExchange\Models\SourceRecord;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Workspaces\Models\Workspace;
use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

/**
 * The envelope of one clinical entry: whose it is, who wrote it, where and when.
 * The medical content is kept by the module of its kind.
 *
 * @property string $id
 * @property string $patient_id
 * @property string $workspace_id
 * @property ClinicalRecordKind $record_kind
 * @property string|null $authored_by
 * @property string $source_kind
 * @property Carbon $event_at
 * @property Carbon $recorded_at
 * @property ClinicalRecordStatus $status
 * @property int $version
 * @property bool $has_content
 */
final class PatientRecord extends Model
{
    use HasUuids, HasVersion;

    /** What PatientRecordResource shows. */
    public const array SHOWN_WITH = ['patient', 'workspace', 'author.professional', 'source.system'];

    protected $fillable = ['patient_id', 'workspace_id', 'record_kind', 'authored_by', 'source_kind', 'event_at', 'recorded_at', 'status'];

    /** @var array<string, mixed>|null The medical content, when ClinicalRecordContents has loaded it. */
    public ?array $content = null;

    protected $attributes = ['status' => 'final', 'version' => 1, 'has_content' => false];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'record_kind' => ClinicalRecordKind::class,
            'status' => ClinicalRecordStatus::class,
            'has_content' => 'boolean',
            'event_at' => 'datetime',
            'recorded_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Patient, $this>
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }

    /**
     * @return BelongsTo<Workspace, $this>
     */
    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class, 'workspace_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'authored_by');
    }

    /**
     * Where an imported record came from.
     *
     * @return HasOne<SourceRecord, $this>
     */
    public function source(): HasOne
    {
        return $this->hasOne(SourceRecord::class, 'record_id');
    }

    /**
     * @return HasMany<ClinicalRecordAmendment, $this>
     */
    public function amendments(): HasMany
    {
        return $this->hasMany(ClinicalRecordAmendment::class, 'record_id')->orderBy('amended_at')->orderBy('id');
    }

    /**
     * Written, and not marked as entered in error.
     *
     * @param  Builder<PatientRecord>  $query
     */
    public function scopeCurrent(Builder $query): void
    {
        $query->where('patient_records.has_content', true)->where('patient_records.status', '!=', ClinicalRecordStatus::EnteredInError);
    }
}
