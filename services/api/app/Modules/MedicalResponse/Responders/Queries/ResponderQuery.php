<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\Responders\Queries;

use App\Modules\MedicalResponse\Responders\Models\Responder;
use App\Modules\MedicalResponse\Responders\Policies\ResponderPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The responder records a user may see.
 *
 * @extends RecordQuery<Responder>
 */
final class ResponderQuery extends RecordQuery
{
    protected const array FILTERS = [
        'membershipId' => 'membership_id',
        'professionalId' => 'professional_id',
        'responderType' => 'responder_type',
    ];

    protected const ?string SEARCH = null;

    public function __construct(ResponderPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return Responder::class;
    }
}
