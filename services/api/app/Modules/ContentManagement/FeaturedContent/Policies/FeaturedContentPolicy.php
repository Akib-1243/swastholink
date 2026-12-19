<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\FeaturedContent\Policies;

use App\Modules\ContentManagement\FeaturedContent\Models\FeaturedContent;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a featured content.
 *
 * Platform staff with `catalog.manage` keep these records; they belong to no workspace.
 *
 * @extends RecordPolicy<FeaturedContent>
 */
final class FeaturedContentPolicy extends RecordPolicy
{
    protected const string ACCESS = 'platform';

    protected const array PATH = [['provider_profile_id', 'provider_profiles']];

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = ['provider_profile_id' => 'provider_profiles'];
}
