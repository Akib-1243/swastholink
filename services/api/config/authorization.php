<?php

return [
    'default_deny' => true,
    'enabled' => true,
    // Emergency access policy is not approved and is outside the MVP. Keep it off.
    'emergency_access' => (bool) env('EMERGENCY_ACCESS_ENABLED', false),
];
