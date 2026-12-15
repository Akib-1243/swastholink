<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\DataExchange\Models;

use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\Interoperability\ExternalSystems\Models\ExternalSystem;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * Where an imported record came from.
 *
 * @property string $id
 * @property string $external_system_id
 * @property string $exchange_id
 * @property string $resource_type
 * @property string $external_id
 * @property string $external_version
 * @property string $record_id
 * @property string $payload_digest
 * @property string $mapping_version
 * @property Carbon $imported_at
 */
final class SourceRecord extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = ['external_system_id', 'exchange_id', 'resource_type', 'external_id', 'external_version', 'record_id', 'payload_digest', 'mapping_version', 'imported_at'];

    protected $casts = ['imported_at' => 'datetime'];

    /**
     * @return BelongsTo<ExternalSystem, $this>
     */
    public function system(): BelongsTo
    {
        return $this->belongsTo(ExternalSystem::class, 'external_system_id');
    }

    /**
     * @return BelongsTo<PatientRecord, $this>
     */
    public function record(): BelongsTo
    {
        return $this->belongsTo(PatientRecord::class, 'record_id');
    }
}
