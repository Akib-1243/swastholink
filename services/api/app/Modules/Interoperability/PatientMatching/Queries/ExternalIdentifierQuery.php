<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\PatientMatching\Queries;

use App\Modules\Interoperability\PatientMatching\Models\ExternalIdentifier;
use App\Modules\Interoperability\PatientMatching\Policies\ExternalIdentifierPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The external identifier records a user may see.
 *
 * @extends RecordQuery<ExternalIdentifier>
 */
final class ExternalIdentifierQuery extends RecordQuery
{
    protected const array FILTERS = [
        'connectionId' => 'connection_id',
        'entityType' => 'entity_type',
        'entityId' => 'entity_id',
    ];

    protected const ?string SEARCH = null;

    public function __construct(ExternalIdentifierPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return ExternalIdentifier::class;
    }
}
