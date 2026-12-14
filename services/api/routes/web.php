<?php

use App\Modules\Platform\Audit\Controllers\AuditController;
use App\Modules\Platform\Authentication\Controllers\AccountSessionController;
use App\Modules\Platform\Authentication\Controllers\AuthController;
use App\Modules\Platform\Authentication\Controllers\EmailVerificationController;
use App\Modules\Platform\Authentication\Controllers\RecoveryController;
use App\Modules\Platform\Authorization\Controllers\CapabilityController;
use App\Modules\Platform\Identity\Controllers\AccountController;
use App\Modules\Platform\Memberships\Controllers\MembershipController;
use App\Modules\Platform\Organizations\Controllers\OrganizationController;
use App\Modules\Platform\Verification\Controllers\VerificationController;
use App\Modules\Platform\Workspaces\Controllers\WorkspaceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'service' => 'swastholink-api',
        'status' => 'ok',
    ]);
});

Route::prefix('api/v1')->group(function (): void {
    // Public / guest auth & recovery endpoints
    Route::get('/auth/csrf', [AuthController::class, 'csrf'])->middleware('throttle:60,1');
    Route::post('/auth/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
    Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:15,1');
    Route::post('/auth/password/forgot', [RecoveryController::class, 'forgot'])->middleware('throttle:10,1');
    Route::post('/auth/password/reset', [RecoveryController::class, 'reset'])->middleware('throttle:10,1');

    // Authenticated browser session endpoints
    Route::middleware(['auth:web', 'account.active'])->group(function (): void {
        Route::get('/auth/session', [AuthController::class, 'session']);
        Route::patch('/auth/profile', [AuthController::class, 'updateProfile']);
        Route::put('/auth/password', [AuthController::class, 'updatePassword'])->middleware('throttle:10,1');
        Route::post('/auth/confirm-password', [AuthController::class, 'confirmPassword'])->middleware('throttle:10,1');
        Route::post('/auth/logout', [AuthController::class, 'logout']);

        Route::post('/auth/email/resend', [EmailVerificationController::class, 'resend'])->middleware('throttle:6,1');
        Route::post('/auth/email/verify', [EmailVerificationController::class, 'verify'])->middleware('throttle:15,1');

        Route::get('/auth/sessions', [AccountSessionController::class, 'index']);
        Route::delete('/auth/sessions/{handle}', [AccountSessionController::class, 'destroy']);
        Route::post('/auth/sessions/revoke-others', [AccountSessionController::class, 'revokeOthers']);
        Route::get('/account/security-activity', [AccountSessionController::class, 'securityActivity']);

        Route::get('/identity/me', [AccountController::class, 'me']);
        Route::get('/identity/participations', [AccountController::class, 'participations']);

        Route::post('/onboarding/patient', [AccountController::class, 'enrollPatient']);
        Route::post('/onboarding/professional', [AccountController::class, 'enrollProfessional']);
        Route::post('/onboarding/organization', [AccountController::class, 'enrollOrganization']);

        Route::get('/authorization/capabilities', [CapabilityController::class, 'index']);
        Route::get('/authorization/workspaces/{workspaceId}/capabilities', [CapabilityController::class, 'forWorkspace']);

        Route::get('/platform/organizations', [OrganizationController::class, 'index']);
        Route::get('/workspaces', [WorkspaceController::class, 'index']);
        Route::get('/memberships', [MembershipController::class, 'index']);
        Route::post('/memberships/{id}/revoke', [MembershipController::class, 'revoke']);

        Route::get('/verification-requests', [VerificationController::class, 'index']);
        Route::get('/verification-requests/{id}', [VerificationController::class, 'show']);
        Route::post('/verification-requests', [VerificationController::class, 'store']);
        Route::post('/verification-requests/{id}/approve', [VerificationController::class, 'approve']);
        Route::post('/verification-requests/{id}/reject', [VerificationController::class, 'reject']);

        Route::get('/audit-events', [AuditController::class, 'index']);
    });
});
