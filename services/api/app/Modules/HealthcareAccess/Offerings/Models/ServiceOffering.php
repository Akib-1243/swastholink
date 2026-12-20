<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Offerings\Models;

use App\Modules\HealthcareAccess\ServiceCatalog\Models\HealthcareService;
use App\Modules\Platform\Workspaces\Models\Workspace;
use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * A service from the catalogue, offered by one workspace.
 *
 * @property string $id
 * @property string $service_id
 * @property string $workspace_id
 * @property string $status
 * @property int|null $price_minor
 * @property string|null $currency
 * @property string|null $facility_id
 * @property string|null $professional_id
 * @property string|null $description
 * @property int|null $duration_minutes
 * @property string|null $delivery
 * @property string|null $publication_status
 * @property int $version
 * @property Carbon|null $platform_suspended_at
 * @property string|null $platform_suspension_reason
 */
final class ServiceOffering extends Model
{
    use HasUuids;
    use HasVersion;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['platform_suspended_at' => 'datetime'];
    }

    protected $fillable = ['service_id', 'workspace_id', 'status', 'price_minor', 'currency', 'facility_id', 'professional_id',
        'description', 'duration_minutes', 'delivery', 'publication_status', 'platform_suspended_at', 'platform_suspension_reason'];

    protected $table = 'service_offerings';

    protected $attributes = ['status' => 'active', 'version' => 1];

    protected $casts = ['version' => 'integer', 'price_minor' => 'integer', 'duration_minutes' => 'integer'];

    /**
     * @return BelongsTo<HealthcareService, $this>
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(HealthcareService::class, 'service_id');
    }

    /**
     * @return BelongsTo<Workspace, $this>
     */
    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class, 'workspace_id');
    }
}
