<?php

namespace App\Modules\Intelligence\Assistance\Contracts;

interface IntelligenceGateway
{
    public function health(?string $requestId = null): bool;
}
