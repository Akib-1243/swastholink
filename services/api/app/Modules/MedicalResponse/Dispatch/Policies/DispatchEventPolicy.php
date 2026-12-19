<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\Dispatch\Policies;

use App\Modules\MedicalResponse\Dispatch\Models\DispatchEvent;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a dispatch event.
 *
 * The verified professionals and managers of the workspace act on these records; readers may read them. A row reaches its workspace through `response_id active_responses`.
 *
 * @extends RecordPolicy<DispatchEvent>
 */
final class DispatchEventPolicy extends RecordPolicy
{
    protected const string ACCESS = 'clinical';

    protected const array PATH = [['response_id', 'active_responses']];

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = ['response_id' => 'active_responses'];
}
