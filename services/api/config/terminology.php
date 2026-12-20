<?php

declare(strict_types=1);

/*
 | National terminology — Bangladesh Core FHIR IG v0.5.0.
 |
 | Conditions use ICD-11 MMS, laboratory tests use LOINC, units use UCUM and
 | medicines use the DGDA drug registry. The national OCL server is the only
 | permitted source of terms; upstream terminology servers are never called.
 | Concepts are cached in `master_data_entries` under the namespaces below.
 */
return [
    'namespaces' => ['icd11', 'loinc', 'ucum', 'dgda_drug'],

    /** Release label stored with concepts imported without an explicit release. */
    'default_release' => env('TERMINOLOGY_RELEASE', 'local'),

    'ocl' => [
        'enabled' => env('TERMINOLOGY_SYNC_ENABLED', false),
        'base_url' => env('OCL_BASE_URL', 'https://tr.ocl.dghs.gov.bd'),
        'token' => env('OCL_TOKEN'),
        'timeout' => (int) env('OCL_TIMEOUT', 15),

        /**
         * The collection path on the OCL server for each namespace, without
         * slashes at either end. Left empty until verified against the real
         * server: the client refuses to guess an endpoint.
         */
        'paths' => [
            'icd11' => env('OCL_PATH_ICD11', ''),
            'loinc' => env('OCL_PATH_LOINC', ''),
            'ucum' => env('OCL_PATH_UCUM', ''),
            'dgda_drug' => env('OCL_PATH_DGDA', ''),
        ],
    ],
];
