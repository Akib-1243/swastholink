<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\Dispatch\Queries;

use App\Modules\MedicalResponse\Dispatch\Models\DispatchEvent;
use App\Modules\MedicalResponse\Dispatch\Policies\DispatchEventPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The dispatch event records a user may see.
 *
 * @extends RecordQuery<DispatchEvent>
 */
final class DispatchEventQuery extends RecordQuery
{
    protected const array FILTERS = [
        'requestId' => 'request_id',
        'responseId' => 'response_id',
    ];

    protected const ?string SEARCH = null;

    public function __construct(DispatchEventPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return DispatchEvent::class;
    }
}
