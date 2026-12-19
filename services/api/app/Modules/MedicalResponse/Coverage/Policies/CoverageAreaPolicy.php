<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\Coverage\Policies;

use App\Modules\MedicalResponse\Coverage\Models\CoverageArea;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a coverage area.
 *
 * The verified professionals and managers of the workspace act on these records; readers may read them.
 *
 * @extends RecordPolicy<CoverageArea>
 */
final class CoverageAreaPolicy extends RecordPolicy
{
    protected const string ACCESS = 'clinical';

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = [];
}
