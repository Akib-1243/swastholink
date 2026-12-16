<?php

declare(strict_types=1);

use App\Modules\Analytics\Dashboards\Controllers\WorkspaceDashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:web', 'account.active', 'throttle:api', 'transactional'])->whereUuid('id')->group(function (): void {
    Route::get('/dashboards/workspace', WorkspaceDashboardController::class);
});
