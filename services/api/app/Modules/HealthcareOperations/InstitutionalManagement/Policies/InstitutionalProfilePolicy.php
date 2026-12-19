<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\InstitutionalManagement\Policies;

use App\Modules\HealthcareOperations\InstitutionalManagement\Models\InstitutionalProfile;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a institutional profile.
 *
 * The verified professionals and managers of the workspace act on these records; readers may read them. A row reaches its workspace through `organization_id organizations`.
 *
 * @extends RecordPolicy<InstitutionalProfile>
 */
final class InstitutionalProfilePolicy extends RecordPolicy
{
    protected const string ACCESS = 'clinical';

    protected const array PATH = [['organization_id', 'organizations']];

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = [];
}
