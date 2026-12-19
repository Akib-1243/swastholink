<?php

declare(strict_types=1);

namespace App\Modules\Analytics\Reporting\Policies;

use App\Modules\Analytics\Reporting\Models\AnalyticsReportRun;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a analytics report run.
 *
 * Managers of the workspace change these records; readers may read them.
 *
 * @extends RecordPolicy<AnalyticsReportRun>
 */
final class AnalyticsReportRunPolicy extends RecordPolicy
{

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = ['document_id' => 'documents'];
}
