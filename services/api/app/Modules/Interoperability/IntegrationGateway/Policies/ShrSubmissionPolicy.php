<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\IntegrationGateway\Policies;

use App\Modules\Interoperability\IntegrationGateway\Models\ShrSubmission;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and send an SHR submission (gap G-20).
 *
 * Managers of the workspace send and retry; readers may read. The row carries its workspace id.
 *
 * @extends RecordPolicy<ShrSubmission>
 */
final class ShrSubmissionPolicy extends RecordPolicy {}
