<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\Pages\Models;

use App\Modules\ContentManagement\Pages\Enums\ContentPagePublicationStatus;
use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `content_pages`.
 *
 * @property string $id
 * @property string $page_type
 * @property string $slug
 * @property string $language
 * @property string $title
 * @property string $body
 * @property string $author_id
 * @property ContentPagePublicationStatus $publication_status
 * @property \Illuminate\Support\Carbon|null $published_at
 * @property int|null $position
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class ContentPage extends Model
{
    use HasUuids, HasVersion;

    protected $table = 'content_pages';

    protected $fillable = [
        'page_type',
        'slug',
        'language',
        'title',
        'body',
        'author_id',
        'publication_status',
        'published_at',
        'position',
    ];

    protected $attributes = ['version' => 1, 'publication_status' => 'draft'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'position' => 'integer',
            'version' => 'integer',
            'publication_status' => ContentPagePublicationStatus::class,
        ];
    }
}
