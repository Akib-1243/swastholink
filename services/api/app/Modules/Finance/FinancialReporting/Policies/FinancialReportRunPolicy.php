<?php

declare(strict_types=1);

namespace App\Modules\Finance\FinancialReporting\Policies;

use App\Modules\Finance\FinancialReporting\Models\FinancialReportRun;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a financial report run.
 *
 * Managers of the workspace change these records; readers may read them.
 *
 * @extends RecordPolicy<FinancialReportRun>
 */
final class FinancialReportRunPolicy extends RecordPolicy
{

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = ['document_id' => 'documents'];
}
