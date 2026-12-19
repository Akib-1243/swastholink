<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\SEO\Queries;

use App\Modules\ContentManagement\SEO\Models\SeoMetadata;
use App\Modules\ContentManagement\SEO\Policies\SeoMetadataPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The seo metadata records a user may see.
 *
 * @extends RecordQuery<SeoMetadata>
 */
final class SeoMetadataQuery extends RecordQuery
{
    protected const array FILTERS = [
        'pageId' => 'page_id',
        'articleId' => 'article_id',
    ];

    protected const ?string SEARCH = 'title';

    public function __construct(SeoMetadataPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return SeoMetadata::class;
    }
}
