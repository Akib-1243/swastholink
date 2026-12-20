<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\HealthcarePackages\Models;

use App\Modules\Platform\Workspaces\Models\Workspace;
use App\Shared\Concerns\HasVersion;
use App\Shared\ValueObjects\Money;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * Services and tests that one provider sells together.
 *
 * @property string $id
 * @property string $workspace_id
 * @property string $name
 * @property string $slug
 * @property string $publication_status
 * @property int|null $price_minor
 * @property string|null $currency
 * @property int $version
 * @property Carbon|null $platform_suspended_at
 * @property string|null $platform_suspension_reason
 * @property Carbon|null $first_published_at
 */
final class HealthcarePackage extends Model
{
    use HasUuids, HasVersion;

    protected $fillable = ['workspace_id', 'name', 'slug', 'publication_status', 'price_minor', 'currency', 'summary', 'description', 'cover_media_id', 'compare_at_minor', 'gender_rule', 'age_min_years', 'age_max_years', 'validity_days', 'home_collection', 'first_published_at', 'platform_suspended_at', 'platform_suspension_reason'];

    protected $attributes = ['publication_status' => 'draft', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['platform_suspended_at' => 'datetime', 'price_minor' => 'integer', 'compare_at_minor' => 'integer', 'age_min_years' => 'integer', 'age_max_years' => 'integer', 'validity_days' => 'integer', 'home_collection' => 'boolean', 'first_published_at' => 'datetime'];
    }

    public function price(): ?Money
    {
        return $this->price_minor === null || $this->currency === null ? null : Money::fromMinor($this->price_minor, $this->currency);
    }

    /**
     * @return BelongsTo<Workspace, $this>
     */
    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class, 'workspace_id');
    }

    /**
     * @return HasMany<PackageItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(PackageItem::class, 'package_id')->orderBy('id');
    }
}
