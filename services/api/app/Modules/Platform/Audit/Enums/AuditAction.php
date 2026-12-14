<?php

declare(strict_types=1);

namespace App\Modules\Platform\Audit\Enums;

/**
 * The stable set of auditable action identifiers.
 *
 * Every value here is emitted by `AuditService::record()`. Adding an action
 * outside this enum is a contract change and requires a matching entry.
 */
enum AuditAction: string
{
    case AccountProfileUpdate = 'account.profile.update';
    case AccountSuspend = 'account.suspend';
    case AuthEmailResend = 'auth.email.resend';
    case AuthEmailVerify = 'auth.email.verify';
    case AuthLogin = 'auth.login';
    case AuthLogout = 'auth.logout';
    case AuthPasswordChange = 'auth.password.change';
    case AuthPasswordForgot = 'auth.password.forgot';
    case AuthPasswordReset = 'auth.password.reset';
    case AuthRegister = 'auth.register';
    case AuthSessionRevoke = 'auth.session.revoke';
    case AuthSessionsRevokeOthers = 'auth.sessions.revoke_others';
    case MembershipCreate = 'membership.create';
    case MembershipRevoke = 'membership.revoke';
    case OnboardingOrganization = 'onboarding.organization';
    case OnboardingPatient = 'onboarding.patient';
    case OnboardingProfessional = 'onboarding.professional';
    case OrganizationUpdate = 'organization.update';
    case VerificationApproved = 'verification.approved';
    case VerificationRejected = 'verification.rejected';
    case VerificationSubmit = 'verification.submit';
    case WorkspaceUpdate = 'workspace.update';

    /**
     * Whether a denial is the expected outcome of this action.
     */
    public function expectsDenial(): bool
    {
        return in_array($this, [
            self::AuthLogin,
            self::AuthPasswordReset,
            self::AuthEmailVerify,
        ], true);
    }
}
