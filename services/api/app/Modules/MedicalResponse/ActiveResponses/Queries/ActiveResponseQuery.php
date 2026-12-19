<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\ActiveResponses\Queries;

use App\Modules\MedicalResponse\ActiveResponses\Models\ActiveResponse;
use App\Modules\MedicalResponse\ActiveResponses\Policies\ActiveResponsePolicy;
use App\Shared\Records\RecordQuery;

/**
 * The active response records a user may see.
 *
 * @extends RecordQuery<ActiveResponse>
 */
final class ActiveResponseQuery extends RecordQuery
{
    protected const array FILTERS = [
        'requestId' => 'request_id',
        'workspaceId' => 'workspace_id',
    ];

    protected const ?string SEARCH = null;

    public function __construct(ActiveResponsePolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return ActiveResponse::class;
    }
}
