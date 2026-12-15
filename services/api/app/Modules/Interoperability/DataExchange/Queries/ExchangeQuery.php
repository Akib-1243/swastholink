<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\DataExchange\Queries;

use App\Modules\Interoperability\ConnectionManagement\Policies\IntegrationConnectionPolicy;
use App\Modules\Interoperability\DataExchange\Models\Exchange;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Database\Eloquent\Builder;

final class ExchangeQuery
{
    public function __construct(private IntegrationConnectionPolicy $connections) {}

    /**
     * @return Builder<Exchange>
     */
    public function managedBy(User $user): Builder
    {
        return Exchange::query()->with('connection.system')->whereIn('connection_id', $this->connections->managedBy($user)->select('id'));
    }
}
