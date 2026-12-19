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
    case MediaAssetCreate = 'media_asset.create';
    case MediaAssetPublish = 'media_asset.publish';
    case MediaAssetArchive = 'media_asset.archive';
    case MediaAssetAttach = 'media_asset.attach';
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
    case ClinicalDecisionReviewAccept = 'clinical.decision_review.accept';
    case ClinicalDecisionReviewReject = 'clinical.decision_review.reject';
    case TelehealthSessionCreate = 'telehealth.session.create';
    case TelehealthSessionEnd = 'telehealth.session.end';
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
    case PatientDelegateInvite = 'patient_delegate.invite';
    case PatientDelegateAccept = 'patient_delegate.accept';
    case PatientDelegateDecline = 'patient_delegate.decline';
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
    case BookingRequested = 'booking.requested';
    case BookingConfirmed = 'booking.confirmed';
    case BookingCompleted = 'booking.completed';
    case BookingCancelled = 'booking.cancelled';
    case BookingNoShow = 'booking.no_show';
    case AccessOrderPlaced = 'access_order.placed';
    case AccessOrderAccepted = 'access_order.accepted';
    case AccessOrderCompleted = 'access_order.completed';
    case AccessOrderCancelled = 'access_order.cancelled';
    case ReservationUsed = 'reservation.used';
    case ReservationReleased = 'reservation.released';
    case ReviewReportUpheld = 'review_report.upheld';
    case ReviewReportDismissed = 'review_report.dismissed';
    case GovernancePolicyCreate = 'governance_policy.create';
    case GovernancePolicyUpdate = 'governance_policy.update';
    case GovernancePolicyApprove = 'governance_policy.approve';
    case GovernancePolicyRetire = 'governance_policy.retire';
    case QualityEventCreate = 'quality_event.create';
    case QualityEventReview = 'quality_event.review';
    case QualityEventClose = 'quality_event.close';
    case CorrectiveActionCreate = 'corrective_action.create';
    case CorrectiveActionComplete = 'corrective_action.complete';
    case CorrectiveActionVerify = 'corrective_action.verify';
    case CorrectiveActionCancel = 'corrective_action.cancel';
    case RiskRegisterCreate = 'risk_register.create';
    case RiskRegisterAccept = 'risk_register.accept';
    case RiskRegisterReduce = 'risk_register.reduce';
    case RiskRegisterClose = 'risk_register.close';
    case IncidentCreate = 'incident.create';
    case IncidentContain = 'incident.contain';
    case IncidentClose = 'incident.close';
    case ComplaintCreate = 'complaint.create';
    case ComplaintReview = 'complaint.review';
    case ComplaintAnswer = 'complaint.answer';
    case ComplaintClose = 'complaint.close';
    case DisputeCreate = 'dispute.create';
    case DisputeReview = 'dispute.review';
    case DisputeResolve = 'dispute.resolve';
    case DisputeReject = 'dispute.reject';
    case AiConversationArchive = 'ai.conversation.archive';
    case AiTaskAccept = 'ai.task.accept';
    case AiTaskReject = 'ai.task.reject';
    case AiTaskComplete = 'ai.task.complete';
    case AiWorkflowApprove = 'ai.workflow.approve';
    case AiWorkflowRetire = 'ai.workflow.retire';
    case AiKnowledgeApprove = 'ai.knowledge.approve';
    case AiKnowledgeRetire = 'ai.knowledge.retire';
    case OutpatientVisitStart = 'outpatient_visit.start';
    case OutpatientVisitComplete = 'outpatient_visit.complete';
    case OutpatientVisitCancel = 'outpatient_visit.cancel';
    case InpatientStayDischarge = 'inpatient_stay.discharge';
    case InpatientStayCancel = 'inpatient_stay.cancel';
    case AdmissionRequestApprove = 'admission_request.approve';
    case AdmissionRequestDecline = 'admission_request.decline';
    case AdmissionRequestAdmit = 'admission_request.admit';
    case AdmissionRequestCancel = 'admission_request.cancel';
    case DischargeSummaryUpdate = 'discharge_summary.update';
    case DischargeSummaryApprove = 'discharge_summary.approve';
    case PatientTransferAccept = 'patient_transfer.accept';
    case PatientTransferDecline = 'patient_transfer.decline';
    case PatientTransferComplete = 'patient_transfer.complete';
    case PatientTransferCancel = 'patient_transfer.cancel';
    case QueueTicketCall = 'queue_ticket.call';
    case QueueTicketStart = 'queue_ticket.start';
    case QueueTicketComplete = 'queue_ticket.complete';
    case QueueTicketSkip = 'queue_ticket.skip';
    case QueueTicketCancel = 'queue_ticket.cancel';
    case BedUpdate = 'bed.update';
    case BedAssign = 'bed.assign';
    case BedRelease = 'bed.release';
    case WardUpdate = 'ward.update';
    case NursingNoteAmend = 'nursing_note.amend';
    case EmergencyVisitStart = 'emergency_visit.start';
    case EmergencyVisitComplete = 'emergency_visit.complete';
    case CriticalCareStayEnd = 'critical_care_stay.end';
    case OperatingRoomCreate = 'operating_room.create';
    case OperatingRoomUpdate = 'operating_room.update';
    case OperationBookingConfirm = 'operation_booking.confirm';
    case OperationBookingStart = 'operation_booking.start';
    case OperationBookingComplete = 'operation_booking.complete';
    case OperationBookingCancel = 'operation_booking.cancel';
    case BloodUnitCreate = 'blood_unit.create';
    case BloodUnitRelease = 'blood_unit.release';
    case BloodUnitDiscard = 'blood_unit.discard';
    case BloodRequestMatch = 'blood_request.match';
    case BloodRequestIssue = 'blood_request.issue';
    case BloodRequestComplete = 'blood_request.complete';
    case BloodRequestCancel = 'blood_request.cancel';
    case BloodCrossmatchTransfuse = 'blood_crossmatch.transfuse';
    case BloodCrossmatchReturn = 'blood_crossmatch.return';
    case RequisitionSubmit = 'requisition.submit';
    case RequisitionApprove = 'requisition.approve';
    case RequisitionDecline = 'requisition.decline';
    case RequisitionCancel = 'requisition.cancel';
    case PurchaseOrderApprove = 'purchase_order.approve';
    case PurchaseOrderSend = 'purchase_order.send';
    case PurchaseOrderCancel = 'purchase_order.cancel';
    case SupplierApprove = 'supplier.approve';
    case SupplierSuspend = 'supplier.suspend';
    case ProcurementCaseComplete = 'procurement_case.complete';
    case ProcurementCaseCancel = 'procurement_case.cancel';
    case PayableApprove = 'payable.approve';
    case PayablePay = 'payable.pay';
    case PayableCancel = 'payable.cancel';
    case EstimateSend = 'estimate.send';
    case EstimateAccept = 'estimate.accept';
    case EstimateDecline = 'estimate.decline';
    case ChargeVoid = 'charge.void';
    case SettlementReceive = 'settlement.receive';
    case SettlementReconcile = 'settlement.reconcile';
    case LedgerAccountClose = 'ledger_account.close';
    case JournalEntryPost = 'journal_entry.post';
    case FinancialReconciliationClose = 'financial_reconciliation.close';
    case ActiveResponseDispatch = 'active_response.dispatch';
    case ActiveResponseArrive = 'active_response.arrive';
    case ActiveResponseTransport = 'active_response.transport';
    case ActiveResponseHandOver = 'active_response.hand_over';
    case ActiveResponseEnd = 'active_response.end';
    case ActiveResponseCancel = 'active_response.cancel';

    /**
     * Identifiers that can still appear in audit records from older releases.
     *
     * These stay readable but are no longer emitted by the platform.
     */
    public function isHistorical(): bool
    {
        return match ($this) {
            self::PrivacyPreferenceUpdate,
            self::DataSubjectRequestCreate,
            self::SupportMessageCreate,
            self::MessageCreate => true,
            default => false,
        };
    }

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
            self::ClinicalDecisionReviewAccept, self::ClinicalDecisionReviewReject => 'clinical_decision_review',
            self::TelehealthSessionCreate, self::TelehealthSessionEnd => 'telehealth_session',
            self::DataSubjectRequestCreate, self::DataSubjectRequestSubmitted, self::DataSubjectRequestComplete, self::DataSubjectRequestRefuse => 'data_subject_request',
            self::AiFeedback, self::AiWorkflow => 'ai_workflow',
            self::AiReview => 'ai_governance_review',
            self::AiSettings => 'ai_setting',
            self::MediaAssetCreate, self::MediaAssetPublish, self::MediaAssetArchive, self::MediaAssetAttach => 'media_asset',
            self::DocumentUpload, self::DocumentArchive, self::DocumentDownload, self::DocumentExtractionCreate, self::DocumentExtractionReview => 'document',
            self::RecordShareCreate, self::RecordShareRevoke, self::RecordShareOpen => 'record_share',
            self::FamilyMemberCreate, self::FamilyMemberRevoke => 'family_member',
            self::PatientDelegateCreate, self::PatientDelegateRevoke, self::PatientDelegateInvite, self::PatientDelegateAccept, self::PatientDelegateDecline => 'patient_delegate',
            self::NotificationRead => 'notification',
            self::SupportMessageCreate => 'support_message',
            self::BillingAccountCreate => 'billing_account',
            self::PaymentIntentCreate => 'payment_intent',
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
            self::MessageCreate => 'message',
            self::SupportTicketCreate, self::SupportTicketMessage, self::SupportTicketEscalate, self::SupportTicketResolve, self::SupportTicketClose => 'support_ticket',
            self::ContactMessageHandle => 'contact_message',
            self::ClinicalSafetyCaseCreate, self::ClinicalSafetyCaseSubmit, self::ClinicalSafetyCaseApprove, self::ClinicalSafetyCaseClose => 'clinical_safety_case',
            self::RetentionRuleActivate, self::RetentionRuleRetire, self::RetentionRuleCreate => 'retention_rule',
            self::LocationCreate, self::LocationUpdate => 'location',
            self::MasterDataCreate, self::MasterDataUpdate => 'master_data_entry',
            self::BookingRequested, self::BookingConfirmed, self::BookingCompleted, self::BookingCancelled, self::BookingNoShow => 'booking',
            self::AccessOrderPlaced, self::AccessOrderAccepted, self::AccessOrderCompleted, self::AccessOrderCancelled => 'access_order',
            self::ReservationUsed, self::ReservationReleased => 'reservation',
            self::ReviewReportUpheld, self::ReviewReportDismissed => 'review_report',
            self::GovernancePolicyCreate, self::GovernancePolicyUpdate,
            self::GovernancePolicyApprove, self::GovernancePolicyRetire => 'governance_policy',
            self::QualityEventCreate, self::QualityEventReview, self::QualityEventClose => 'quality_event',
            self::CorrectiveActionCreate, self::CorrectiveActionComplete,
            self::CorrectiveActionVerify, self::CorrectiveActionCancel => 'corrective_action',
            self::RiskRegisterCreate, self::RiskRegisterAccept,
            self::RiskRegisterReduce, self::RiskRegisterClose => 'risk_register',
            self::IncidentCreate, self::IncidentContain, self::IncidentClose => 'incident',
            self::ComplaintCreate, self::ComplaintReview,
            self::ComplaintAnswer, self::ComplaintClose => 'complaint',
            self::DisputeCreate, self::DisputeReview,
            self::DisputeResolve, self::DisputeReject => 'dispute',
            self::AiConversationArchive => 'ai_conversation',
            self::AiTaskAccept, self::AiTaskReject, self::AiTaskComplete => 'ai_task',
            self::AiWorkflowApprove, self::AiWorkflowRetire => 'ai_workflow_definition',
            self::AiKnowledgeApprove, self::AiKnowledgeRetire => 'knowledge_source',
            self::OutpatientVisitStart, self::OutpatientVisitComplete, self::OutpatientVisitCancel => 'outpatient_visit',
            self::InpatientStayDischarge, self::InpatientStayCancel => 'inpatient_stay',
            self::AdmissionRequestApprove, self::AdmissionRequestDecline,
            self::AdmissionRequestAdmit, self::AdmissionRequestCancel => 'admission_request',
            self::DischargeSummaryUpdate, self::DischargeSummaryApprove => 'discharge_summary',
            self::PatientTransferAccept, self::PatientTransferDecline,
            self::PatientTransferComplete, self::PatientTransferCancel => 'patient_transfer',
            self::QueueTicketCall, self::QueueTicketStart, self::QueueTicketComplete,
            self::QueueTicketSkip, self::QueueTicketCancel => 'queue_ticket',
            self::BedUpdate, self::BedAssign, self::BedRelease => 'bed',
            self::WardUpdate => 'ward',
            self::NursingNoteAmend => 'nursing_note',
            self::EmergencyVisitStart, self::EmergencyVisitComplete => 'emergency_visit',
            self::CriticalCareStayEnd => 'critical_care_stay',
            self::OperatingRoomCreate, self::OperatingRoomUpdate => 'operating_room',
            self::OperationBookingConfirm, self::OperationBookingStart,
            self::OperationBookingComplete, self::OperationBookingCancel => 'operation_booking',
            self::BloodUnitCreate, self::BloodUnitRelease, self::BloodUnitDiscard => 'blood_unit',
            self::BloodRequestMatch, self::BloodRequestIssue,
            self::BloodRequestComplete, self::BloodRequestCancel => 'blood_request',
            self::BloodCrossmatchTransfuse, self::BloodCrossmatchReturn => 'blood_crossmatch',
            self::RequisitionSubmit, self::RequisitionApprove,
            self::RequisitionDecline, self::RequisitionCancel => 'requisition',
            self::PurchaseOrderApprove, self::PurchaseOrderSend,
            self::PurchaseOrderCancel => 'purchase_order',
            self::SupplierApprove, self::SupplierSuspend => 'supplier',
            self::ProcurementCaseComplete, self::ProcurementCaseCancel => 'procurement_case',
            self::PayableApprove, self::PayablePay, self::PayableCancel => 'payable',
            self::EstimateSend, self::EstimateAccept, self::EstimateDecline => 'estimate',
            self::ChargeVoid => 'charge',
            self::SettlementReceive, self::SettlementReconcile => 'settlement',
            self::LedgerAccountClose => 'ledger_account',
            self::JournalEntryPost => 'journal_entry',
            self::FinancialReconciliationClose => 'financial_reconciliation',
            self::ActiveResponseDispatch, self::ActiveResponseArrive, self::ActiveResponseTransport,
            self::ActiveResponseHandOver, self::ActiveResponseEnd,
            self::ActiveResponseCancel => 'active_response',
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
