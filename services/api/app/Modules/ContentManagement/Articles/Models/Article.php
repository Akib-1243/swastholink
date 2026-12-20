<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\Articles\Models;

use App\Modules\ContentManagement\Articles\Enums\ArticlePublicationStatus;
use App\Modules\HealthcareNetwork\Specialties\Models\Specialty;
use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * One row of `articles`.
 *
 * @property string $id
 * @property string $category
 * @property string $slug
 * @property string $language
 * @property string $title
 * @property string|null $summary
 * @property string $body
 * @property string $author_id
 * @property string|null $medical_reviewer_id
 * @property Carbon|null $reviewed_on
 * @property ArticlePublicationStatus $publication_status
 * @property Carbon|null $published_at
 * @property string|null $specialty_id
 * @property string|null $cover_media_id
 * @property int $version
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
final class Article extends Model
{
    use HasUuids, HasVersion;

    protected $table = 'articles';

    protected $fillable = [
        'category',
        'slug',
        'language',
        'title',
        'summary',
        'body',
        'author_id',
        'medical_reviewer_id',
        'reviewed_on',
        'publication_status',
        'published_at',
        'specialty_id',
        'cover_media_id',
    ];

    protected $attributes = ['version' => 1, 'publication_status' => 'draft'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'reviewed_on' => 'date',
            'published_at' => 'datetime',
            'version' => 'integer',
            'publication_status' => ArticlePublicationStatus::class,
        ];
    }

    /**
     * The specialty the article is filed under, if any.
     *
     * @return BelongsTo<Specialty, $this>
     */
    public function specialty(): BelongsTo
    {
        return $this->belongsTo(Specialty::class);
    }
}
