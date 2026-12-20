<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\IntegrationGateway\Queries;

use App\Modules\Interoperability\IntegrationGateway\Models\InboundMessage;
use App\Modules\Interoperability\IntegrationGateway\Policies\InboundMessagePolicy;
use App\Shared\Records\RecordQuery;

/**
 * The inbound messages a user may see.
 *
 * @extends RecordQuery<InboundMessage>
 */
final class InboundMessageQuery extends RecordQuery
{
    protected const array FILTERS = [
        'connectionId' => 'connection_id',
        'channel' => 'channel',
        'status' => 'status',
    ];

    protected const ?string SEARCH = null;

    public function __construct(InboundMessagePolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return InboundMessage::class;
    }
}
