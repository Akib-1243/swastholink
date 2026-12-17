<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Offerings\Models;

use App\Modules\HealthcareAccess\ServiceCatalog\Models\HealthcareService;
use App\Modules\Platform\Workspaces\Models\Workspace;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A service from the catalogue, offered by one workspace.
 *
 * @property string $id
 * @property string $service_id
 * @property string $workspace_id
 * @property string $status
 * @property int $version
 */
final class ServiceOffering extends Model
{
    use HasUuids;

    protected $fillable = ['service_id', 'workspace_id', 'status'];

    protected $table = 'service_offerings';

    protected $attributes = ['status' => 'active', 'version' => 1];

    protected $casts = ['version' => 'integer'];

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
