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
    case AuditExport = 'audit.export';
    case AuthDeviceRemove = 'auth.device.remove';
    case AuthLoginSuspicious = 'auth.login.suspicious';
    case CareRead = 'clinical.care.read';
    case CareWrite = 'clinical.care.write';
    case ClinicalRecordAccess = 'clinical.record.access';
    case DepartmentCreate = 'department.create';
    case DepartmentUpdate = 'department.update';
    case EmergencyAccessGrant = 'emergency_access.grant';
    case EmergencyAccessEnd = 'emergency_access.end';
    case FinanceTransactionRecord = 'finance.transaction.record';
    case IdentityReconcile = 'identity.reconcile';
    case OrganizationTransfer = 'organization.transfer';
    case PermissionGrant = 'permission.grant';
    case PermissionRevoke = 'permission.revoke';
    case TemporaryAccessGrant = 'temporary_access.grant';
    case TemporaryAccessRevoke = 'temporary_access.revoke';
    case OrganizationCreate = 'organization.create';
    case SpecialtyCreate = 'specialty.create';
    case SpecialtyUpdate = 'specialty.update';
    case ProfessionalCreate = 'professional.create';
    case ProfessionalUpdate = 'professional.update';
    case CredentialCreate = 'credential.create';
    case HealthcareOrganizationCreate = 'healthcare_organization.create';
    case HealthcareOrganizationUpdate = 'healthcare_organization.update';
    case FacilityCreate = 'facility.create';
    case FacilityUpdate = 'facility.update';
    case ServiceCreate = 'service.create';
    case ServiceUpdate = 'service.update';
    case DiagnosticTestCreate = 'diagnostic_test.create';
    case DiagnosticTestUpdate = 'diagnostic_test.update';
    case PackageCreate = 'package.create';
    case PackageUpdate = 'package.update';
    case PatientCreate = 'patient.create';
    case PatientUpdate = 'patient.update';
    case PatientPhotoRead = 'patient.photo.read';
    case PatientPhotoUpdate = 'patient.photo.update';
    case PatientPhotoRemove = 'patient.photo.remove';
    case ConnectionRequest = 'connection.request';
    case ConnectionAccept = 'connection.accept';
    case ConnectionReject = 'connection.reject';
    case ConnectionEnd = 'connection.end';
    case ConsentRequest = 'consent.request';
    case ConsentGrant = 'consent.grant';
    case ConsentDeny = 'consent.deny';
    case ConsentRevoke = 'consent.revoke';
    case PrivacyPreferenceUpdate = 'privacy.preference.update';
    case DataSubjectRequestCreate = 'privacy.data_subject_request.create';
    case ClinicalRecordCreate = 'clinical.record.create';
    case ClinicalRecordAmend = 'clinical.record.amend';
    case ClinicalEncounterComplete = 'clinical.encounter.complete';
    case ClinicalCarePlanActivate = 'clinical.care_plan.activate';
    case ClinicalCarePlanHold = 'clinical.care_plan.hold';
    case ClinicalCarePlanComplete = 'clinical.care_plan.complete';
    case ClinicalCarePlanCancel = 'clinical.care_plan.cancel';
    case ClinicalReferralAccept = 'clinical.referral.accept';
    case ClinicalReferralDecline = 'clinical.referral.decline';
    case ClinicalReferralComplete = 'clinical.referral.complete';
    case ClinicalReferralCancel = 'clinical.referral.cancel';
    case HealthPassportGenerate = 'health.passport.generate';
    case AiFeedback = 'ai.feedback.create';
    case AiWorkflow = 'ai.workflow.run';
    case AiReview = 'ai.governance.review';
    case AiSettings = 'ai.settings.change';
    case DocumentUpload = 'document.upload';
    case DocumentExtractionCreate = 'document.extraction.create';
    case DocumentExtractionReview = 'document.extraction.review';
    case DocumentArchive = 'document.archive';
    case DocumentDownload = 'document.download';
    case RecordShareCreate = 'record.share.create';
    case RecordShareRevoke = 'record.share.revoke';
    case RecordShareOpen = 'record.share.open';
    case IntegrationSystemCreate = 'integration.system.create';
    case IntegrationSystemUpdate = 'integration.system.update';
    case IntegrationSystemDisable = 'integration.system.disable';
    case IntegrationConnectionCreate = 'integration.connection.create';
    case IntegrationConnectionActivate = 'integration.connection.activate';
    case IntegrationConnectionRevoke = 'integration.connection.revoke';
    case ExchangeImport = 'exchange.import';
    case ExchangeRetry = 'exchange.retry';
    case SynchronizationRetry = 'synchronization.retry';
    case FamilyMemberCreate = 'family_member.create';
    case FamilyMemberRevoke = 'family_member.revoke';
    case PatientDelegateCreate = 'patient_delegate.create';
    case PatientDelegateRevoke = 'patient_delegate.revoke';
    case NotificationRead = 'notification.read';
    case SupportTicketCreate = 'support_ticket.create';
    case SupportMessageCreate = 'support_message.create';
    case BillingAccountCreate = 'billing_account.create';
    case PaymentIntentCreate = 'payment_intent.create';
    case MessageThreadCreate = 'message_thread.create';
    case MessageCreate = 'message.create';
    case AccessReviewCreate = 'access_review.create';
    case AccessReviewUpdate = 'access_review.update';
    case WorkspaceSettingCreate = 'workspace_setting.create';
    case WorkspaceSettingUpdate = 'workspace_setting.update';
    case ProfessionCreate = 'profession.create';
    case ProfessionUpdate = 'profession.update';
    case OrganizationTypeCreate = 'organization_type.create';
    case OrganizationTypeUpdate = 'organization_type.update';
    case ProfessionalScopeRequest = 'professional_scope.request';
    case ProfessionalScopeApprove = 'professional_scope.approve';
    case ProfessionalScopeRevoke = 'professional_scope.revoke';
    case AffiliationRequest = 'professional_affiliation.request';
    case AffiliationUpdate = 'professional_affiliation.update';
    case AffiliationActivate = 'professional_affiliation.activate';
    case AffiliationEnd = 'professional_affiliation.end';
    case ProviderProfileCreate = 'provider_profile.create';
    case ProviderProfileUpdate = 'provider_profile.update';
    case PrivacyPreferenceCreate = 'privacy_preference.create';
    case PrivacyPreferenceChanged = 'privacy_preference.update';
    case DataSubjectRequestSubmitted = 'data_subject_request.create';
    case MedicationCreate = 'medication.create';
    case MedicationUpdate = 'medication.update';
    case MedicationReconciliationComplete = 'clinical.medication_reconciliation.complete';
    case CareProgramCreate = 'care_program.create';
    case CareProgramActivate = 'care_program.activate';
    case CareProgramClose = 'care_program.close';
    case ProductCreate = 'product.create';
    case ProductUpdate = 'product.update';
    case WarehouseCreate = 'warehouse.create';
    case WarehouseUpdate = 'warehouse.update';
    case ProductBatchCreate = 'product_batch.create';
    case ProductBatchQuarantine = 'product_batch.quarantine';
    case ProductBatchRelease = 'product_batch.release';
    case StockMovementCreate = 'stock_movement.create';
    case StockCountCreate = 'stock_count.create';
    case StockCountSubmit = 'stock_count.submit';
    case StockCountApprove = 'stock_count.approve';
    case StockCountCancel = 'stock_count.cancel';
    case CommunicationPreferenceUpdate = 'communication_preference.update';
    case MessageThreadMessage = 'message_thread.message';
    case MessageThreadClose = 'message_thread.close';
    case MessageThreadLeave = 'message_thread.leave';
    case SupportTicketMessage = 'support_ticket.message';
    case SupportTicketEscalate = 'support_ticket.escalate';
    case SupportTicketResolve = 'support_ticket.resolve';
    case SupportTicketClose = 'support_ticket.close';
    case ContactMessageHandle = 'contact_message.handle';
    case ClinicalSafetyCaseCreate = 'clinical_safety_case.create';
    case ClinicalSafetyCaseSubmit = 'clinical_safety_case.submit';
    case ClinicalSafetyCaseApprove = 'clinical_safety_case.approve';
    case ClinicalSafetyCaseClose = 'clinical_safety_case.close';
    case RetentionRuleActivate = 'retention_rule.activate';
    case RetentionRuleRetire = 'retention_rule.retire';
    case LocationCreate = 'location.create';
    case LocationUpdate = 'location.update';
    case MasterDataCreate = 'master_data.create';
    case MasterDataUpdate = 'master_data.update';
    case DataSubjectRequestComplete = 'data_subject_request.complete';
    case DataSubjectRequestRefuse = 'data_subject_request.refuse';
    case RetentionRuleCreate = 'retention_rule.create';

    public function target(): string
    {
        return match ($this) {
            self::AccessDenied => 'request',
            self::AuditRead, self::AuditExport, self::AuditCorrection => 'audit_event',
            self::InvitationIssue, self::InvitationAccept, self::InvitationRevoke => 'invitation',
            self::MembershipCreate, self::MembershipSuspend, self::MembershipReactivate, self::MembershipLeave, self::MembershipRevoke => 'membership',
            self::OrganizationSuspend, self::OrganizationRestore, self::OrganizationUpdate, self::OrganizationTransfer, self::OrganizationCreate, self::OnboardingOrganization => 'organization',
            self::WorkspaceCreate, self::WorkspaceSuspend, self::WorkspaceRestore, self::WorkspaceUpdate => 'workspace',
            self::VerificationSubmit, self::VerificationApproved, self::VerificationRejected => 'verification_request',
            self::OnboardingPatient, self::PatientCreate, self::PatientUpdate, self::PatientPhotoRead, self::PatientPhotoUpdate, self::PatientPhotoRemove, self::HealthPassportGenerate => 'patient',
            self::ConnectionRequest, self::ConnectionAccept, self::ConnectionReject, self::ConnectionEnd => 'patient_connection',
            self::ConsentRequest, self::ConsentGrant, self::ConsentDeny, self::ConsentRevoke => 'consent',
            self::PrivacyPreferenceUpdate => 'privacy_preference',
            self::DataSubjectRequestCreate, self::DataSubjectRequestSubmitted, self::DataSubjectRequestComplete, self::DataSubjectRequestRefuse => 'data_subject_request',
            self::AiFeedback, self::AiWorkflow => 'ai_workflow',
            self::AiReview => 'ai_governance_review',
            self::AiSettings => 'ai_setting',
            self::DocumentUpload, self::DocumentArchive, self::DocumentDownload, self::DocumentExtractionCreate, self::DocumentExtractionReview => 'document',
            self::RecordShareCreate, self::RecordShareRevoke, self::RecordShareOpen => 'record_share',
            self::FamilyMemberCreate, self::FamilyMemberRevoke => 'family_member',
            self::PatientDelegateCreate, self::PatientDelegateRevoke => 'patient_delegate',
            self::NotificationRead => 'notification',
            self::SupportMessageCreate => 'support_message',
            self::BillingAccountCreate => 'billing_account',
            self::PaymentIntentCreate => 'payment_intent',
            self::MessageCreate => 'message',
            self::IntegrationSystemCreate, self::IntegrationSystemUpdate, self::IntegrationSystemDisable => 'external_system',
            self::IntegrationConnectionCreate, self::IntegrationConnectionActivate, self::IntegrationConnectionRevoke, self::SynchronizationRetry => 'system_connection',
            self::ExchangeImport, self::ExchangeRetry => 'exchange',
            self::OnboardingProfessional, self::ProfessionalCreate, self::ProfessionalUpdate => 'professional',
            self::SpecialtyCreate, self::SpecialtyUpdate => 'specialty',
            self::CredentialCreate => 'professional_credential',
            self::HealthcareOrganizationCreate, self::HealthcareOrganizationUpdate => 'healthcare_organization',
            self::FacilityCreate, self::FacilityUpdate => 'healthcare_facility',
            self::ServiceCreate, self::ServiceUpdate => 'healthcare_service',
            self::DiagnosticTestCreate, self::DiagnosticTestUpdate => 'diagnostic_test',
            self::PackageCreate, self::PackageUpdate => 'healthcare_package',
            self::AuthSessionRevoke => 'session',
            self::AuthDeviceRemove => 'device',
            self::CareRead, self::CareWrite => 'care_operation',
            self::ClinicalRecordAccess, self::ClinicalRecordCreate, self::ClinicalRecordAmend, self::ClinicalEncounterComplete,
            self::ClinicalCarePlanActivate, self::ClinicalCarePlanHold, self::ClinicalCarePlanComplete, self::ClinicalCarePlanCancel,
            self::ClinicalReferralAccept, self::ClinicalReferralDecline, self::ClinicalReferralComplete, self::ClinicalReferralCancel,
            self::MedicationReconciliationComplete => 'clinical_record',
            self::DepartmentCreate, self::DepartmentUpdate => 'department',
            self::EmergencyAccessGrant, self::EmergencyAccessEnd => 'emergency_access',
            self::FinanceTransactionRecord => 'financial_transaction',
            self::PermissionGrant, self::PermissionRevoke => 'capability',
            self::TemporaryAccessGrant, self::TemporaryAccessRevoke => 'temporary_access',
            self::AccessReviewCreate, self::AccessReviewUpdate => 'access_review',
            self::WorkspaceSettingCreate, self::WorkspaceSettingUpdate => 'workspace_setting',
            self::ProfessionCreate, self::ProfessionUpdate => 'profession',
            self::OrganizationTypeCreate, self::OrganizationTypeUpdate => 'organization_type',
            self::ProfessionalScopeRequest, self::ProfessionalScopeApprove, self::ProfessionalScopeRevoke => 'professional_scope',
            self::AffiliationRequest, self::AffiliationUpdate, self::AffiliationActivate, self::AffiliationEnd => 'professional_affiliation',
            self::ProviderProfileCreate, self::ProviderProfileUpdate => 'provider_profile',
            self::PrivacyPreferenceCreate, self::PrivacyPreferenceChanged => 'privacy_preference',
            self::MedicationCreate, self::MedicationUpdate => 'medication',
            self::CareProgramCreate, self::CareProgramActivate, self::CareProgramClose => 'care_program',
            self::ProductCreate, self::ProductUpdate => 'product',
            self::WarehouseCreate, self::WarehouseUpdate => 'warehouse',
            self::ProductBatchCreate, self::ProductBatchQuarantine, self::ProductBatchRelease => 'product_batch',
            self::StockMovementCreate => 'stock_movement',
            self::StockCountCreate, self::StockCountSubmit, self::StockCountApprove, self::StockCountCancel => 'stock_count',
            self::CommunicationPreferenceUpdate => 'communication_preference',
            self::MessageThreadCreate, self::MessageThreadMessage, self::MessageThreadClose, self::MessageThreadLeave => 'message_thread',
            self::SupportTicketCreate, self::SupportTicketMessage, self::SupportTicketEscalate, self::SupportTicketResolve, self::SupportTicketClose => 'support_ticket',
            self::ContactMessageHandle => 'contact_message',
            self::ClinicalSafetyCaseCreate, self::ClinicalSafetyCaseSubmit, self::ClinicalSafetyCaseApprove, self::ClinicalSafetyCaseClose => 'clinical_safety_case',
            self::RetentionRuleActivate, self::RetentionRuleRetire, self::RetentionRuleCreate => 'retention_rule',
            self::LocationCreate, self::LocationUpdate => 'location',
            self::MasterDataCreate, self::MasterDataUpdate => 'master_data_entry',
            default => 'user',
        };
    }

    public function category(): string
    {
        return match (explode('.', $this->value)[0]) {
            'auth', 'access', 'clinical' => 'security',
            'audit' => 'oversight',
            default => 'business',
        };
    }
}
