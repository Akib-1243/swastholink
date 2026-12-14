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
    case AccountRestore = 'account.restore';
    case AccountClose = 'account.close';
    case AuthEmailChange = 'auth.email.change';
    case AuthEmailChanged = 'auth.email.changed';
    case RoleGrant = 'role.grant';
    case RoleRevoke = 'role.revoke';
    case AccessDenied = 'access.denied';
    case AuditRead = 'audit.read';
    case AuditCorrection = 'audit.correction';
    case MembershipSuspend = 'membership.suspend';
    case MembershipReactivate = 'membership.reactivate';
    case MembershipLeave = 'membership.leave';
    case InvitationIssue = 'invitation.issue';
    case InvitationAccept = 'invitation.accept';
    case InvitationRevoke = 'invitation.revoke';
    case OrganizationSuspend = 'organization.suspend';
    case OrganizationRestore = 'organization.restore';
    case WorkspaceCreate = 'workspace.create';
    case WorkspaceSuspend = 'workspace.suspend';
    case WorkspaceRestore = 'workspace.restore';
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

    public function target(): string
    {
        return match ($this) {
            self::AccessDenied => 'request',
            self::AuditRead, self::AuditCorrection => 'audit_event',
            self::InvitationIssue, self::InvitationAccept, self::InvitationRevoke => 'invitation',
            self::MembershipCreate, self::MembershipSuspend, self::MembershipReactivate, self::MembershipLeave, self::MembershipRevoke => 'membership',
            self::OrganizationSuspend, self::OrganizationRestore, self::OrganizationUpdate, self::OnboardingOrganization => 'organization',
            self::WorkspaceCreate, self::WorkspaceSuspend, self::WorkspaceRestore, self::WorkspaceUpdate => 'workspace',
            self::VerificationSubmit, self::VerificationApproved, self::VerificationRejected => 'verification_request',
            self::OnboardingPatient => 'patient',
            self::OnboardingProfessional => 'professional',
            self::AuthSessionRevoke => 'session',
            default => 'user',
        };
    }

    public function category(): string
    {
        return match (explode('.', $this->value)[0]) {
            'auth', 'access' => 'security',
            'audit' => 'oversight',
            default => 'business',
        };
    }
}
