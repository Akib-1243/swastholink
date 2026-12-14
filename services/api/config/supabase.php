<?php

return ['url' => env('SUPABASE_URL'), 'issuer' => env('SUPABASE_JWT_ISSUER'), 'audience' => env('SUPABASE_JWT_AUDIENCE', 'authenticated'), 'enabled' => false];
