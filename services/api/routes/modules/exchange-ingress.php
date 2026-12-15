<?php

use App\Modules\Interoperability\DataExchange\Controllers\FhirIngressController;
use Illuminate\Support\Facades\Route;

// For other systems, not browsers: no session and no cookie. The credential of a connection is the only way in.
Route::post('/exchanges/fhir/bundles', [FhirIngressController::class, 'store'])->middleware('throttle:exchange');
