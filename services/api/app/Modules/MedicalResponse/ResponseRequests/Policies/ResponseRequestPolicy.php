<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\ResponseRequests\Policies;

use App\Modules\MedicalResponse\ResponseRequests\Models\ResponseRequest;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a response request.
 *
 * Platform staff with `catalog.manage` keep these records; they belong to no workspace.
 *
 * @extends RecordPolicy<ResponseRequest>
 */
final class ResponseRequestPolicy extends RecordPolicy
{
    protected const string ACCESS = 'platform';

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = [];
}
