<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\IntegrationGateway\Queries;

use App\Modules\Interoperability\IntegrationGateway\Models\IntegrationIngressEvent;
use App\Modules\Interoperability\IntegrationGateway\Policies\IntegrationIngressEventPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The integration ingress event records a user may see.
 *
 * @extends RecordQuery<IntegrationIngressEvent>
 */
final class IntegrationIngressEventQuery extends RecordQuery
{
    protected const array FILTERS = [
        'connectionId' => 'connection_id',
        'outcome' => 'outcome',
    ];

    protected const ?string SEARCH = null;

    public function __construct(IntegrationIngressEventPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return IntegrationIngressEvent::class;
    }
}
