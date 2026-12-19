<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\Banners\Queries;

use App\Modules\ContentManagement\Banners\Models\Banner;
use App\Modules\ContentManagement\Banners\Policies\BannerPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The banner records a user may see.
 *
 * @extends RecordQuery<Banner>
 */
final class BannerQuery extends RecordQuery
{
    protected const array FILTERS = [
    ];

    protected const ?string SEARCH = 'title';

    public function __construct(BannerPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return Banner::class;
    }
}
