<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\Pages\Queries;

use App\Modules\ContentManagement\Pages\Models\ContentPage;
use App\Modules\ContentManagement\Pages\Policies\ContentPagePolicy;
use App\Shared\Records\RecordQuery;

/**
 * The content page records a user may see.
 *
 * @extends RecordQuery<ContentPage>
 */
final class ContentPageQuery extends RecordQuery
{
    protected const array FILTERS = [
        'publicationStatus' => 'publication_status',
        'pageType' => 'page_type',
        'language' => 'language',
    ];

    protected const ?string SEARCH = 'title';

    public function __construct(ContentPagePolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return ContentPage::class;
    }
}
