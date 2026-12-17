<?php

return ['verified_model' => env('AI_VERIFIED_OPENROUTER_MODEL', ''), 'enabled' => env('AI_ENABLED', false), 'url' => env('AI_SERVICE_URL', 'http://127.0.0.1:8001'), 'token' => env('AI_SERVICE_TOKEN'), 'probe_token' => env('AI_HEALTH_PROBE_TOKEN'), 'synthetic_fixture_hashes' => env('AI_OCR_SYNTHETIC_SHA256', ''), 'timeout' => 3, 'connect_timeout' => 2];
