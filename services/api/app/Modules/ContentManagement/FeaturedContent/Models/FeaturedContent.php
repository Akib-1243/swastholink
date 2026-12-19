<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\FeaturedContent\Models;

use App\Modules\ContentManagement\FeaturedContent\Enums\FeaturedContentStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `featured_content`.
 *
 * @property string $id
 * @property string|null $page_id
 * @property string|null $article_id
 * @property string|null $provider_profile_id
 * @property int $position
 * @property bool $sponsored
 * @property \Illuminate\Support\Carbon $starts_at
 * @property \Illuminate\Support\Carbon|null $ends_at
 * @property FeaturedContentStatus $status
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class FeaturedContent extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'featured_content';

    protected $fillable = [
        'page_id',
        'article_id',
        'provider_profile_id',
        'position',
        'sponsored',
        'starts_at',
        'ends_at',
        'status',
    ];

    protected $attributes = ['version' => 1, 'status' => 'active', 'sponsored' => false];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'position' => 'integer',
            'sponsored' => 'boolean',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'version' => 'integer',
            'status' => FeaturedContentStatus::class,
        ];
    }
}
