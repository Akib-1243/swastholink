<?php

declare(strict_types=1);

return [
    'enabled' => false,

    /*
     | Outbound Shared Health Record connector (gap G-20).
     |
     | Stays off until DGHS approves an endpoint and onboarding (R-02, R-08). The mapping is built and
     | tested; nothing is sent while `enabled` is false or the endpoint is empty, and the connector answers 503.
     */
    'shr' => [
        'enabled' => env('SHR_CONNECTOR_ENABLED', false),
        'endpoint' => env('SHR_CONNECTOR_ENDPOINT'),
        /** Bangladesh Core FHIR IG version the bundle is written for (Trial Use, 15 Oct 2026). */
        'ig_version' => env('BD_FHIR_IG_VERSION', '0.5.0'),
        'timeout' => (int) env('SHR_CONNECTOR_TIMEOUT', 15),
    ],
];
