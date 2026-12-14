<?php

use App\Modules\HealthcareAccess\Discovery\Services\SyntheticCatalogue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

if (app()->environment('local', 'testing') && config('app.demo_enabled', false)) {
    Route::get('/demo/discovery', function (Request $request) {
        abort_unless(app()->environment('local', 'testing') && config('app.demo_enabled', false), 404);
        $input = $request->validate(['q' => 'nullable|string|max:100', 'category' => 'nullable|in:professionals,organizations,specialties,services,tests,packages']);
        $items = (new SyntheticCatalogue)->search($input['q'] ?? '', $input['category'] ?? null);

        return response()->json(['mode' => 'synthetic', 'items' => $items]);
    })->middleware('throttle:30,1');
}
