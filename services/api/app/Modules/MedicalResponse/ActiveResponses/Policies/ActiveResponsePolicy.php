<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\ActiveResponses\Policies;

use App\Modules\MedicalResponse\ActiveResponses\Models\ActiveResponse;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a active response.
 *
 * The verified professionals and managers of the workspace act on these records; readers may read them.
 *
 * @extends RecordPolicy<ActiveResponse>
 */
final class ActiveResponsePolicy extends RecordPolicy
{
    protected const string ACCESS = 'clinical';

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = [];
}
