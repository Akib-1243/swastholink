<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\ExternalOrganizations\Policies;

use App\Modules\Interoperability\ExternalOrganizations\Models\ExternalOrganization;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a external organization.
 *
 * Managers of the workspace change these records; readers may read them. A row reaches its workspace through `external_system_id external_systems`.
 *
 * @extends RecordPolicy<ExternalOrganization>
 */
final class ExternalOrganizationPolicy extends RecordPolicy
{

    protected const array PATH = [['external_system_id', 'external_systems']];

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = ['external_system_id' => 'external_systems'];
}
