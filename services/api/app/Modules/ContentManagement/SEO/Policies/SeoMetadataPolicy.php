<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\SEO\Policies;

use App\Modules\ContentManagement\SEO\Models\SeoMetadata;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a seo metadata.
 *
 * Platform staff with `catalog.manage` keep these records; they belong to no workspace.
 *
 * @extends RecordPolicy<SeoMetadata>
 */
final class SeoMetadataPolicy extends RecordPolicy
{
    protected const string ACCESS = 'platform';

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = [];
}
