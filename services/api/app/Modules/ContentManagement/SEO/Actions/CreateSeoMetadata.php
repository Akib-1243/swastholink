<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\SEO\Actions;

use App\Modules\ContentManagement\SEO\Models\SeoMetadata;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Support\Carbon;

/**
 * Creates a seo metadata. The server sets who did it, the reference number and any
 * hash; the form never does.
 */
final class CreateSeoMetadata
{
    /** Field of the body => column. */
    private const array FIELDS = [
        'pageId' => 'page_id',
        'articleId' => 'article_id',
        'routePath' => 'route_path',
        'title' => 'title',
        'description' => 'description',
        'canonicalPath' => 'canonical_path',
        'noindex' => 'noindex',
    ];

    /** Fields that hold a moment, stored in UTC. */
    private const array MOMENTS = [];

    /**
     * The columns behind the fields the body holds. A field left out is left
     * alone, so this also serves a partial change.
     *
     * @param  array<string, mixed>  $input  the validated body
     * @return array<string, mixed>
     */
    public function columns(array $input): array
    {
        $columns = [];
        foreach (self::FIELDS as $field => $column) {
            if (! array_key_exists($field, $input)) {
                continue;
            }
            $value = $input[$field];
            $columns[$column] = $value !== null && in_array($field, self::MOMENTS, true) ? Carbon::parse($value)->utc() : $value;
        }

        return $columns;
    }

    /**
     * Call inside the request's transaction.
     *
     * @param  array<string, mixed>  $input  the validated body
     */
    public function handle(array $input, User $actor): SeoMetadata
    {
        $record = new SeoMetadata($this->columns($input));

        $record->save();

        return $record;
    }
}
