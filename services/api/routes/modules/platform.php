<?php

use App\Modules\Platform\Audit\Controllers\AuditController;
use App\Modules\Platform\Authentication\Controllers\AuthController;
use App\Modules\Platform\Authentication\Controllers\EmailVerificationController;
use App\Modules\Platform\Authentication\Controllers\RecoveryController;
use App\Modules\Platform\Authentication\Controllers\SessionController;
use App\Modules\Platform\Authorization\Controllers\CapabilityController;
use App\Modules\Platform\Identity\Controllers\AccountController;
use App\Modules\Platform\Memberships\Controllers\MembershipController;
use App\Modules\Platform\Organizations\Controllers\OrganizationController;
use App\Modules\Platform\Verification\Controllers\VerificationController;
use App\Modules\Platform\Workspaces\Controllers\WorkspaceController;
use Illuminate\Support\Facades\Route;

// Public / guest auth & recovery endpoints (session + CSRF via web middleware)
Route::get('/auth/csrf', [AuthController::class, 'csrf'])->middleware('throttle:60,1,csrf:');
Route::post('/auth/register', [AuthController::class, 'register'])->middleware(['throttle:10,1,register:', 'transactional']);
Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:5,1,login:');
Route::post('/auth/password/forgot', [RecoveryController::class, 'forgot'])->middleware('throttle:10,1,forgot:');
Route::post('/auth/password/reset', [RecoveryController::class, 'reset'])->middleware(['throttle:10,1,reset:', 'transactional:audit-denials']);

// Authenticated browser-session endpoints
Route::middleware(['auth:web', 'account.active', 'throttle:api'])->group(function (): void {
    Route::get('/auth/session', [AuthController::class, 'session']);
    Route::patch('/auth/profile', [AccountController::class, 'updateProfile'])->middleware('transactional');
    Route::put('/auth/password', [AuthController::class, 'updatePassword'])->middleware(['throttle:10,1,password:', 'transactional']);
    Route::post('/auth/confirm-password', [AuthController::class, 'confirmPassword'])->middleware('throttle:10,1');
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    Route::post('/auth/email/resend', [EmailVerificationController::class, 'resend'])->middleware('throttle:6,1');
    Route::post('/auth/email/verify', [EmailVerificationController::class, 'verify'])->middleware(['throttle:15,1,verify:', 'transactional:audit-denials']);

    Route::get('/auth/sessions', [SessionController::class, 'index']);
    Route::delete('/auth/sessions/{id}', [SessionController::class, 'destroy'])->middleware('transactional');
    Route::post('/auth/sessions/revoke-others', [SessionController::class, 'revokeOthers'])->middleware('transactional');
    Route::get('/account/security-activity', [SessionController::class, 'securityActivity']);

    Route::get('/identity/me', [AccountController::class, 'me']);
    Route::get('/identity/participations', [AccountController::class, 'participations']);

    Route::post('/onboarding/patient', [AccountController::class, 'enrollPatient'])->middleware('idempotent');
    Route::post('/onboarding/professional', [AccountController::class, 'enrollProfessional'])->middleware('idempotent');
    Route::post('/onboarding/organization', [AccountController::class, 'enrollOrganization'])->middleware('idempotent');

    Route::get('/authorization/capabilities', [CapabilityController::class, 'index']);
    Route::get('/authorization/workspaces/{workspaceId}/capabilities', [CapabilityController::class, 'forWorkspace']);

    Route::get('/platform/organizations', [OrganizationController::class, 'index']);
    Route::get('/platform/organizations/{id}', [OrganizationController::class, 'show']);
    Route::patch('/platform/organizations/{id}', [OrganizationController::class, 'update'])->middleware('transactional');

    Route::get('/workspaces', [WorkspaceController::class, 'index']);
    Route::get('/workspaces/{id}', [WorkspaceController::class, 'show']);
    Route::patch('/workspaces/{id}', [WorkspaceController::class, 'update'])->middleware('transactional');

    Route::get('/memberships', [MembershipController::class, 'index']);
    Route::get('/memberships/{id}', [MembershipController::class, 'show']);
    Route::post('/memberships', [MembershipController::class, 'store'])->middleware('idempotent');
    Route::post('/memberships/{id}/revoke', [MembershipController::class, 'revoke'])->middleware('idempotent');

    Route::get('/verification-requests', [VerificationController::class, 'index']);
    Route::get('/verification-requests/{id}', [VerificationController::class, 'show']);
    Route::post('/verification-requests', [VerificationController::class, 'store'])->middleware('idempotent');
    Route::post('/verification-requests/{id}/approve', [VerificationController::class, 'approve'])->middleware('idempotent');
    Route::post('/verification-requests/{id}/reject', [VerificationController::class, 'reject'])->middleware('idempotent');

    Route::get('/audit-events', [AuditController::class, 'index']);
});
