<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\Articles\Actions;

use App\Modules\ContentManagement\Articles\Models\Article;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Support\Carbon;

/**
 * Creates a article. The server sets who did it, the reference number and any
 * hash; the form never does.
 */
final class CreateArticle
{
    /** Field of the body => column. */
    private const array FIELDS = [
        'category' => 'category',
        'slug' => 'slug',
        'language' => 'language',
        'title' => 'title',
        'summary' => 'summary',
        'body' => 'body',
        'medicalReviewerId' => 'medical_reviewer_id',
        'reviewedOn' => 'reviewed_on',
        'specialtyId' => 'specialty_id',
        'coverMediaId' => 'cover_media_id',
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
    public function handle(array $input, User $actor): Article
    {
        $record = new Article($this->columns($input));
        $record->author_id = $actor->id;
        $record->save();

        return $record;
    }
}
