<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\ExternalSystems\Models;

use App\Modules\Interoperability\ConnectionManagement\Models\IntegrationConnection;
use App\Modules\Interoperability\DataExchange\Models\ExternalPatientMapping;
use App\Modules\Interoperability\ExternalSystems\Enums\IntegrationStatus;
use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Another health system, such as a laboratory, registered by one workspace.
 *
 * @property string $id
 * @property string $workspace_id
 * @property string $name
 * @property string $system_key
 * @property string $adapter_type
 * @property IntegrationStatus $status
 * @property int $version
 */
final class ExternalSystem extends Model
{
    use HasUuids, HasVersion;

    /** Only adapters that were reviewed and tested here. */
    public const array ADAPTERS = ['fhir_r4'];

    protected $fillable = ['workspace_id', 'name', 'system_key', 'adapter_type', 'status'];

    protected $attributes = ['status' => 'active', 'version' => 1];

    protected $casts = ['status' => IntegrationStatus::class];

    /** The FHIR identifier system under which this system names its patients. */
    public function patientIdentifierSystem(): string
    {
        return "urn:swastholink:{$this->system_key}:patient";
    }

    /**
     * @return HasMany<ExternalPatientMapping, $this>
     */
    public function patientMappings(): HasMany
    {
        return $this->hasMany(ExternalPatientMapping::class, 'external_system_id')->orderBy('external_patient_key');
    }

    /**
     * @return HasMany<IntegrationConnection, $this>
     */
    public function connections(): HasMany
    {
        return $this->hasMany(IntegrationConnection::class, 'external_system_id');
    }
}
