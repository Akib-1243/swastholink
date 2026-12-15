<?php

declare(strict_types=1);

namespace App\Integrations\Healthcare\Protocols\FHIR;

use App\Modules\Interoperability\DataExchange\Enums\ExchangeErrorCode;
use RuntimeException;

/** A bundle that cannot be imported. It names the resource and a fixed code, never medical content. */
final class FhirException extends RuntimeException
{
    public function __construct(
        public readonly ExchangeErrorCode $error,
        public readonly string $resourceType = 'Bundle',
        public readonly ?string $externalId = null,
    ) {
        parent::__construct($error->value);
    }
}
