<?php

use App\Modules\HealthcareNetwork\HealthcareOrganizations\Controllers\OrganizationEnrollmentController;
use App\Modules\HealthcareNetwork\Patients\Controllers\PatientEnrollmentController;
use App\Modules\HealthcareNetwork\Professionals\Controllers\ProfessionalEnrollmentController;
use App\Modules\HealthcareOperations\DepartmentManagement\Controllers\DepartmentController as DepartmentReadController;
use App\Modules\Platform\AccessManagement\Controllers\AccessReviewController;
use App\Modules\Platform\Audit\Controllers\AuditController;
use App\Modules\Platform\Audit\Controllers\AuditLogController;
use App\Modules\Platform\Audit\Controllers\SecurityEventController;
use App\Modules\Platform\Authentication\Controllers\AuthController;
use App\Modules\Platform\Authentication\Controllers\DeviceController;
use App\Modules\Platform\Authentication\Controllers\EmailChangeController;
use App\Modules\Platform\Authentication\Controllers\EmailVerificationController;
use App\Modules\Platform\Authentication\Controllers\MfaController;
use App\Modules\Platform\Authentication\Controllers\RecoveryController;
use App\Modules\Platform\Authentication\Controllers\SessionController;
use App\Modules\Platform\Authorization\Controllers\BreakGlassAccessController;
use App\Modules\Platform\Authorization\Controllers\CapabilityController;
use App\Modules\Platform\Authorization\Controllers\PermissionController;
use App\Modules\Platform\Authorization\Controllers\RoleAssignmentController;
use App\Modules\Platform\Authorization\Controllers\RoleController;
use App\Modules\Platform\Authorization\Controllers\TemporaryAccessController;
use App\Modules\Platform\Configuration\Controllers\WorkspaceSettingController;
use App\Modules\Platform\Identity\Controllers\AccountAdministrationController;
use App\Modules\Platform\Identity\Controllers\AccountController;
use App\Modules\Platform\Identity\Controllers\PersonController;
use App\Modules\Platform\Identity\Controllers\ProfileController;
use App\Modules\Platform\Locations\Controllers\LocationController;
use App\Modules\Platform\MasterData\Controllers\MasterDataEntryController;
use App\Modules\Platform\MasterData\Controllers\TerminologyController;
use App\Modules\Platform\Memberships\Controllers\InvitationController;
use App\Modules\Platform\Memberships\Controllers\MembershipController;
use App\Modules\Platform\Organizations\Controllers\DepartmentController;
use App\Modules\Platform\Organizations\Controllers\OrganizationController;
use App\Modules\Platform\Organizations\Controllers\OrganizationDirectoryController;
use App\Modules\Platform\Verification\Controllers\VerificationController;
use App\Modules\Platform\Workspaces\Controllers\OperatingStructureController;
use App\Modules\Platform\Workspaces\Controllers\WorkspaceController;
use Illuminate\Support\Facades\Route;

// Public / guest auth & recovery endpoints (session + CSRF via web middleware)
Route::get('/auth/csrf', [AuthController::class, 'csrf'])->middleware('throttle:60,1,csrf:');
Route::post('/auth/register', [AuthController::class, 'register'])->middleware(['throttle:credentials', 'transactional']);
Route::post('/auth/login', [AuthController::class, 'login'])->middleware(['throttle:credentials', 'transactional:audit-denials']);
// Second step of a sign-in with an authenticator app (gap G-22)
Route::post('/auth/mfa/verify', [AuthController::class, 'verifyMfa'])->middleware(['throttle:credentials', 'transactional:audit-denials']);
Route::post('/auth/password/forgot', [RecoveryController::class, 'forgot'])->middleware(['throttle:credentials', 'transactional']);
Route::post('/auth/password/reset', [RecoveryController::class, 'reset'])->middleware(['throttle:credentials', 'transactional:audit-denials']);

// Authenticated browser-session endpoints
Route::middleware(['auth:web', 'account.active', 'throttle:api'])->group(function (): void {
    Route::get('/auth/session', [AuthController::class, 'session']);
    Route::patch('/identity/me', [ProfileController::class, 'update'])->middleware('transactional');
    Route::put('/auth/password', [AuthController::class, 'updatePassword'])->middleware(['throttle:10,1,password:', 'transactional']);
    Route::post('/auth/confirm-password', [AuthController::class, 'confirmPassword'])->middleware(['throttle:10,1', 'transactional']);
    Route::post('/auth/logout', [AuthController::class, 'logout'])->middleware('transactional');

    Route::post('/auth/email/resend', [EmailVerificationController::class, 'resend'])->middleware(['throttle:6,1', 'transactional']);
    Route::post('/auth/email/verify', [EmailVerificationController::class, 'verify'])->middleware(['throttle:15,1,verify:', 'transactional:audit-denials']);

    Route::get('/auth/login-history', [SessionController::class, 'history']);
    Route::get('/auth/devices', [DeviceController::class, 'index']);
    Route::delete('/auth/devices/{id}', [DeviceController::class, 'destroy'])->middleware(['fresh', 'transactional']);
    Route::get('/auth/sessions', [SessionController::class, 'index']);
    Route::delete('/auth/sessions/{id}', [SessionController::class, 'destroy'])->middleware('transactional');
    Route::post('/auth/sessions/revoke-others', [SessionController::class, 'revokeOthers'])->middleware('transactional');
    Route::get('/account/security-activity', [SecurityEventController::class, 'index']);
    Route::get('/auth/mfa', [MfaController::class, 'status']);
    Route::middleware('fresh')->group(function (): void {
        Route::post('/auth/mfa/totp/setup', [MfaController::class, 'setup'])->middleware('transactional');
        Route::post('/auth/mfa/totp/confirm', [MfaController::class, 'confirm'])->middleware('transactional');
        Route::post('/auth/mfa/totp/disable', [MfaController::class, 'disable'])->middleware('transactional');
        Route::post('/auth/mfa/recovery-codes', [MfaController::class, 'regenerateRecoveryCodes'])->middleware('transactional');
    });

    Route::middleware('fresh')->group(function (): void {
        Route::get('/authorization/permissions', [PermissionController::class, 'index']);
        Route::get('/authorization/temporary-access', [TemporaryAccessController::class, 'index']);
        Route::post('/authorization/temporary-access', [TemporaryAccessController::class, 'store'])->middleware('transactional');
        Route::post('/authorization/temporary-access/{id}/revoke', [TemporaryAccessController::class, 'revoke'])->middleware('transactional');
        Route::get('/authorization/emergency-access', [BreakGlassAccessController::class, 'index']);
        Route::post('/authorization/emergency-access', [BreakGlassAccessController::class, 'store'])->middleware('transactional');
        Route::post('/authorization/emergency-access/{id}/end', [BreakGlassAccessController::class, 'end'])->middleware('transactional');
        Route::get('/authorization/accounts/{id}/roles', [RoleAssignmentController::class, 'index']);
        Route::post('/authorization/accounts/{id}/roles/grant', [RoleController::class, 'change'])->middleware('transactional')->name('roles.grant');
        Route::post('/authorization/accounts/{id}/roles/revoke', [RoleController::class, 'change'])->middleware('transactional')->name('roles.revoke');
        Route::get('/platform/organization-directory', [OrganizationDirectoryController::class, 'index']);
        Route::get('/platform/organization-directory/{id}', [OrganizationDirectoryController::class, 'show']);
        Route::get('/identity/accounts', [AccountAdministrationController::class, 'index']);
        Route::get('/identity/accounts/{id}', [AccountAdministrationController::class, 'show']);
        Route::get('/identity/accounts/{id}/security-activity', [SecurityEventController::class, 'forAccount'])->middleware('transactional');
        Route::get('/identity/people/{id}', [PersonController::class, 'show']);
        Route::post('/identity/people/{id}/reconcile', [PersonController::class, 'reconcile'])->middleware('transactional');
        Route::post('/identity/accounts/{id}/suspend', [AccountAdministrationController::class, 'transition'])->middleware('transactional')->name('accounts.suspend');
        Route::post('/identity/accounts/{id}/restore', [AccountAdministrationController::class, 'transition'])->middleware('transactional')->name('accounts.restore');
        Route::post('/auth/email/change', [EmailChangeController::class, 'start'])->middleware(['throttle:5,15', 'transactional']);
        Route::post('/auth/email/change/confirm', [EmailChangeController::class, 'confirm'])->middleware(['throttle:5,15', 'transactional']);
    });

    Route::get('/identity/me', [ProfileController::class, 'show']);
    Route::get('/identity/participations', [AccountController::class, 'participations']);

    Route::post('/onboarding/patient', [PatientEnrollmentController::class, 'store'])->middleware('idempotent');
    Route::post('/onboarding/professional', [ProfessionalEnrollmentController::class, 'store'])->middleware('idempotent');
    Route::post('/onboarding/organization', [OrganizationEnrollmentController::class, 'store'])->middleware('idempotent');

    Route::get('/authorization/capabilities', [CapabilityController::class, 'index']);
    Route::get('/authorization/workspaces/{workspaceId}/capabilities', [CapabilityController::class, 'forWorkspace']);

    Route::get('/platform/organizations', [OrganizationController::class, 'index']);
    Route::post('/platform/organizations', [OrganizationController::class, 'store'])->middleware('transactional');
    Route::get('/platform/organizations/{id}', [OrganizationController::class, 'show']);
    Route::patch('/platform/organizations/{id}', [OrganizationController::class, 'update'])->middleware(['fresh', 'transactional']);

    Route::get('/platform/organizations/{id}/departments', [DepartmentController::class, 'index']);
    Route::get('/platform/organizations/{id}/departments/{departmentId}', [DepartmentReadController::class, 'show']);
    Route::post('/platform/organizations/{id}/departments', [DepartmentController::class, 'store'])->middleware(['fresh', 'transactional']);
    Route::patch('/platform/organizations/{id}/departments/{departmentId}', [DepartmentController::class, 'update'])->middleware(['fresh', 'transactional']);
    Route::post('/platform/organizations/{id}/transfer', [OrganizationController::class, 'transfer'])->middleware(['fresh', 'transactional']);
    Route::get('/workspaces/{id}/operating-structure', [OperatingStructureController::class, 'show']);
    Route::get('/workspaces', [WorkspaceController::class, 'index']);
    Route::get('/workspaces/{id}', [WorkspaceController::class, 'show']);
    Route::patch('/workspaces/{id}', [WorkspaceController::class, 'update'])->middleware(['fresh', 'transactional']);

    Route::get('/memberships', [MembershipController::class, 'index']);
    Route::get('/memberships/invitations', [InvitationController::class, 'index']);
    // Registered before the {id} route so that "received" is not read as an id.
    Route::get('/memberships/invitations/received', [InvitationController::class, 'received']);
    Route::get('/memberships/invitations/{id}', [InvitationController::class, 'show'])->whereUuid('id');
    Route::get('/memberships/{id}', [MembershipController::class, 'show']);
    Route::post('/memberships', [MembershipController::class, 'store'])->middleware(['fresh', 'idempotent']);
    Route::post('/memberships/{id}/revoke', [MembershipController::class, 'transition'])->middleware(['fresh', 'idempotent'])->name('memberships.revoke');
    Route::post('/memberships/invitations/accept', [InvitationController::class, 'accept'])->middleware(['throttle:5,15,accept:', 'transactional']);
    Route::middleware('fresh')->group(function (): void {
        Route::post('/memberships/invitations', [InvitationController::class, 'issue'])->middleware(['throttle:5,15,issue:', 'transactional']);
        Route::post('/memberships/invitations/{id}/revoke', [InvitationController::class, 'revoke'])->middleware('transactional');
        Route::post('/platform/organizations/{id}/workspaces', [WorkspaceController::class, 'create'])->middleware('idempotent');
        Route::post('/memberships/{id}/suspend', [MembershipController::class, 'transition'])->middleware('transactional')->name('memberships.suspend');
        Route::post('/memberships/{id}/reactivate', [MembershipController::class, 'transition'])->middleware('transactional')->name('memberships.reactivate');
        Route::post('/memberships/{id}/leave', [MembershipController::class, 'transition'])->middleware('transactional')->name('memberships.leave');
        Route::post('/platform/organizations/{id}/suspend', [OrganizationController::class, 'transition'])->middleware('transactional')->name('organizations.suspend');
        Route::post('/platform/organizations/{id}/restore', [OrganizationController::class, 'transition'])->middleware('transactional')->name('organizations.restore');
        Route::post('/workspaces/{id}/suspend', [WorkspaceController::class, 'transition'])->middleware('transactional')->name('workspaces.suspend');
        Route::post('/workspaces/{id}/restore', [WorkspaceController::class, 'transition'])->middleware('transactional')->name('workspaces.restore');
    });

    Route::get('/verification-requests', [VerificationController::class, 'index']);
    Route::get('/verification-requests/{id}', [VerificationController::class, 'show']);
    Route::post('/verification-requests', [VerificationController::class, 'store'])->middleware('idempotent');
    Route::post('/verification-requests/{id}/approve', [VerificationController::class, 'approve'])->middleware(['fresh', 'idempotent']);
    Route::post('/verification-requests/{id}/reject', [VerificationController::class, 'reject'])->middleware(['fresh', 'idempotent']);

    Route::get('/audit-events', [AuditController::class, 'index'])->middleware(['fresh', 'transactional']);
    Route::get('/audit-events/export', [AuditLogController::class, 'export'])->middleware(['fresh', 'transactional']);
    Route::get('/audit-events/history', [AuditLogController::class, 'history'])->middleware(['fresh', 'transactional']);
    Route::get('/audit-events/{id}', [AuditController::class, 'show'])->middleware(['fresh', 'transactional']);
});

Route::middleware(['auth:web', 'account.active', 'throttle:api'])->whereUuid('id')->group(function (): void {
    Route::get('/authorization/access-reviews', [AccessReviewController::class, 'index']);
    Route::get('/authorization/access-reviews/{id}', [AccessReviewController::class, 'show']);
    Route::post('/authorization/access-reviews', [AccessReviewController::class, 'store'])->middleware(['fresh', 'transactional']);
    Route::patch('/authorization/access-reviews/{id}', [AccessReviewController::class, 'update'])->middleware(['fresh', 'transactional']);

    Route::get('/platform/configuration', [WorkspaceSettingController::class, 'index']);
    Route::get('/platform/configuration/{id}', [WorkspaceSettingController::class, 'show']);
    Route::post('/platform/configuration', [WorkspaceSettingController::class, 'store'])->middleware(['fresh', 'transactional']);
    Route::patch('/platform/configuration/{id}', [WorkspaceSettingController::class, 'update'])->middleware(['fresh', 'transactional']);

    Route::get('/platform/locations', [LocationController::class, 'index']);
    Route::get('/platform/locations/{id}', [LocationController::class, 'show']);
    Route::post('/platform/locations', [LocationController::class, 'store'])->middleware(['fresh', 'transactional']);
    Route::patch('/platform/locations/{id}', [LocationController::class, 'update'])->middleware(['fresh', 'transactional']);

    Route::get('/platform/master-data', [MasterDataEntryController::class, 'index']);
    Route::get('/terminology/concepts', [TerminologyController::class, 'index']);
    Route::get('/platform/master-data/{id}', [MasterDataEntryController::class, 'show']);
    Route::post('/platform/master-data', [MasterDataEntryController::class, 'store'])->middleware(['fresh', 'transactional']);
    Route::patch('/platform/master-data/{id}', [MasterDataEntryController::class, 'update'])->middleware(['fresh', 'transactional']);
});
