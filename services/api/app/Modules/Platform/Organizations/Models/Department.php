<?php

declare(strict_types=1);

namespace App\Modules\Platform\Organizations\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * A department of an organization.
 *
 * @property string $id
 * @property string $organization_id
 * @property string $name
 * @property string $code
 * @property string $status
 * @property Carbon|null $created_at
 */
final class Department extends Model
{
    use HasUuids;

    protected $fillable = ['organization_id', 'name', 'code', 'status', 'facility_id', 'specialty_id', 'description', 'phone_e164', 'location_label'];

    /**
     * @return BelongsTo<Organization, $this>
     */
    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'organization_id');
    }
}
