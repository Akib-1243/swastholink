<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\SEO\Models;

use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `seo_metadata`.
 *
 * @property string $id
 * @property string|null $page_id
 * @property string|null $article_id
 * @property string|null $route_path
 * @property string $title
 * @property string|null $description
 * @property string|null $canonical_path
 * @property bool $noindex
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class SeoMetadata extends Model
{
    use HasUuids, HasVersion;

    protected $table = 'seo_metadata';

    protected $fillable = [
        'page_id',
        'article_id',
        'route_path',
        'title',
        'description',
        'canonical_path',
        'noindex',
    ];

    protected $attributes = ['version' => 1, 'noindex' => false];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'noindex' => 'boolean',
            'version' => 'integer',
        ];
    }
}
