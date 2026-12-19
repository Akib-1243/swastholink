<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\FeaturedContent\Queries;

use App\Modules\ContentManagement\FeaturedContent\Models\FeaturedContent;
use App\Modules\ContentManagement\FeaturedContent\Policies\FeaturedContentPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The featured content records a user may see.
 *
 * @extends RecordQuery<FeaturedContent>
 */
final class FeaturedContentQuery extends RecordQuery
{
    protected const array FILTERS = [
        'pageId' => 'page_id',
        'articleId' => 'article_id',
        'providerProfileId' => 'provider_profile_id',
    ];

    protected const ?string SEARCH = null;

    public function __construct(FeaturedContentPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return FeaturedContent::class;
    }
}
