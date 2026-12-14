<?php

// Proposed product registry; not authorization.
return [
    'core' => ['id' => '00', 'name' => 'Core', 'features' => ['Identity', 'AccessControl', 'Organization', 'Consent', 'Audit', 'Documents']],
    'health' => ['id' => '01', 'name' => 'Health', 'features' => ['Health', 'Medication']],
    'professional' => ['id' => '02', 'name' => 'Professional', 'features' => ['Professional', 'Workforce']],
    'provider' => ['id' => '03', 'name' => 'Provider', 'features' => ['Provider', 'Hospital', 'Resources']],
    'connect' => ['id' => '04', 'name' => 'Connect', 'features' => ['Connect', 'Communication', 'Network', 'Integration']],
    'access' => ['id' => '05', 'name' => 'Access', 'features' => ['Access', 'Scheduling']],
    'ai' => ['id' => '06', 'name' => 'AI', 'features' => ['Intelligence']],
    'care' => ['id' => '07', 'name' => 'Care', 'features' => ['Care', 'Clinical', 'Diagnostics']],
    'response' => ['id' => '08', 'name' => 'Response', 'features' => ['Response', 'BloodBank']],
    'finance' => ['id' => '09', 'name' => 'Finance', 'features' => ['Finance', 'Coverage', 'Commercial']],
    'supply' => ['id' => '10', 'name' => 'Supply', 'features' => ['Supply']],
    'admin' => ['id' => '11', 'name' => 'Admin', 'features' => ['Administration', 'Analytics', 'Governance', 'Structure', 'Support']],
];
