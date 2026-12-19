<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Listings\Models;

use App\Modules\HealthcareAccess\Listings\Enums\ListingPublicationStatus;
use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `listings`.
 *
 * @property string $id
 * @property string $workspace_id
 * @property string|null $service_offering_id
 * @property string|null $test_offering_id
 * @property string|null $package_id
 * @property string $title
 * @property string $slug
 * @property string|null $summary
 * @property ListingPublicationStatus $publication_status
 * @property \Illuminate\Support\Carbon|null $published_at
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class Listing extends Model
{
    use HasUuids, HasVersion;

    protected $table = 'listings';

    protected $fillable = [
        'workspace_id',
        'service_offering_id',
        'test_offering_id',
        'package_id',
        'title',
        'slug',
        'summary',
        'publication_status',
        'published_at',
    ];

    protected $attributes = ['version' => 1, 'publication_status' => 'draft'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'version' => 'integer',
            'publication_status' => ListingPublicationStatus::class,
        ];
    }
}
