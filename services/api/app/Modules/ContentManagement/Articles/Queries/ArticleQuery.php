<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\Articles\Queries;

use App\Modules\ContentManagement\Articles\Models\Article;
use App\Modules\ContentManagement\Articles\Policies\ArticlePolicy;
use App\Shared\Records\RecordQuery;

/**
 * The article records a user may see.
 *
 * @extends RecordQuery<Article>
 */
final class ArticleQuery extends RecordQuery
{
    protected const array FILTERS = [
        'publicationStatus' => 'publication_status',
        'medicalReviewerId' => 'medical_reviewer_id',
        'specialtyId' => 'specialty_id',
        'category' => 'category',
        'language' => 'language',
    ];

    protected const ?string SEARCH = 'title';

    public function __construct(ArticlePolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return Article::class;
    }
}
