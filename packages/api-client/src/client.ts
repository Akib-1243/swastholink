import {
  parseHealthResponse,
  type DiscoveryQuery,
  type DiscoveryResponse,
  type HealthResponse,
} from "@swastholink/contracts"
import { parseApplicationOrigin, type ApiClientConfig } from "./config"
import { ApiError } from "./errors/api-error"
import { createCsrfHelper } from "./transport/csrf"
import {
  createTransport,
  type Transport,
  type HttpMethod,
  type TransportRequestOptions,
} from "./transport/fetch"
import { createGovernanceEndpoints } from "./endpoints/platform/governance"
import { createPlatformAuthEndpoints } from "./endpoints/platform/auth"
import { createPlatformIdentityEndpoints } from "./endpoints/platform/identity"
import { createPlatformOrganizationsEndpoints } from "./endpoints/platform/organizations"
import { createPlatformMembershipsEndpoints } from "./endpoints/platform/memberships"
import { createPlatformWorkspacesEndpoints } from "./endpoints/platform/workspaces"
import { createPlatformVerificationEndpoints } from "./endpoints/platform/verification"
import { createPlatformAuditEndpoints } from "./endpoints/platform/audit"
import { createNetworkPatientsEndpoints } from "./endpoints/healthcare-network/patients"
import { createNetworkProfessionalsEndpoints } from "./endpoints/healthcare-network/professionals"
import { createNetworkOrganizationsEndpoints } from "./endpoints/healthcare-network/organizations"
import { createNetworkFacilitiesEndpoints } from "./endpoints/healthcare-network/facilities"
import { createNetworkCredentialsEndpoints } from "./endpoints/healthcare-network/credentials"
import { createNetworkSpecialtiesEndpoints } from "./endpoints/healthcare-network/specialties"
import { createNetworkConnectionsEndpoints } from "./endpoints/healthcare-network/connections"
import { createPersonalHealthProfileEndpoints } from "./endpoints/personal-health/profile"
import { createPersonalHealthTimelineEndpoints } from "./endpoints/personal-health/timeline"
import { createPersonalHealthGraphEndpoints } from "./endpoints/personal-health/graph"
import { createPersonalHealthPassportEndpoints } from "./endpoints/personal-health/passport"
import { createPersonalHealthMonitoringEndpoints } from "./endpoints/personal-health/monitoring"
import { createPersonalHealthPreventiveEndpoints } from "./endpoints/personal-health/preventive"
import { createPersonalHealthMaternalEndpoints } from "./endpoints/personal-health/maternal"
import { createPersonalHealthFamilyEndpoints } from "./endpoints/personal-health/family"
import { createClinicalRecordsEndpoints } from "./endpoints/clinical/records"
import { createClinicalEncountersEndpoints } from "./endpoints/clinical/encounters"
import { createClinicalNotesEndpoints } from "./endpoints/clinical/notes"
import { createClinicalDiagnosesEndpoints } from "./endpoints/clinical/diagnoses"
import { createClinicalAllergiesEndpoints } from "./endpoints/clinical/allergies"
import { createClinicalObservationsEndpoints } from "./endpoints/clinical/observations"
import { createClinicalConditionsEndpoints } from "./endpoints/clinical/conditions"
import { createClinicalProceduresEndpoints } from "./endpoints/clinical/procedures"
import { createClinicalImmunizationsEndpoints } from "./endpoints/clinical/immunizations"
import { createClinicalCarePlansEndpoints } from "./endpoints/clinical/care-plans"
import { createClinicalReferralsEndpoints } from "./endpoints/clinical/referrals"
import { createCareAppointmentsEndpoints } from "./endpoints/care-delivery/appointments"
import { createCareSchedulingEndpoints } from "./endpoints/care-delivery/scheduling"
import { createCareSlotsEndpoints } from "./endpoints/care-delivery/slots"
import { createCareOversightEndpoints } from "./endpoints/care-delivery/oversight"
import { createMediaEndpoints } from "./endpoints/content-management/media"
import { createCareConsultationsEndpoints } from "./endpoints/care-delivery/consultations"
import { createCareCoordinationEndpoints } from "./endpoints/care-delivery/care-coordination"
import { createCareProgramsEndpoints } from "./endpoints/care-delivery/care-programs"
import { createCareEnrollmentsEndpoints } from "./endpoints/care-delivery/care-enrollment"
import { createCareEpisodesEndpoints } from "./endpoints/care-delivery/care-episodes"
import { createCareCaregiversEndpoints } from "./endpoints/care-delivery/caregivers"
import { createCareVisitsEndpoints } from "./endpoints/care-delivery/care-visits"
import { createCareTasksEndpoints } from "./endpoints/care-delivery/care-tasks"
import { createCareHomeCareEndpoints } from "./endpoints/care-delivery/home-care"
import { createCareRehabilitationEndpoints } from "./endpoints/care-delivery/rehabilitation"
import { createCareEngagementEndpoints } from "./endpoints/care-delivery/patient-engagement"
import { createCareFollowUpsEndpoints } from "./endpoints/care-delivery/follow-ups"
import { createCareEscalationsEndpoints } from "./endpoints/care-delivery/care-escalations"
import { createCareTransitionsEndpoints } from "./endpoints/care-delivery/care-transitions"
import { createDiagnosticsTestsEndpoints } from "./endpoints/diagnostics/tests"
import { createDiagnosticsTestOfferingsEndpoints } from "./endpoints/diagnostics/test-offerings"
import { createListingModerationEndpoints } from "./endpoints/healthcare-access/listing-moderation"
import { createDiagnosticsOrdersEndpoints } from "./endpoints/diagnostics/orders"
import { createDiagnosticsResultsEndpoints } from "./endpoints/diagnostics/results"
import { createDiagnosticsSpecimensEndpoints } from "./endpoints/diagnostics/specimens"
import { createDiagnosticsLaboratoryEndpoints } from "./endpoints/diagnostics/laboratory"
import { createDiagnosticsImagingEndpoints } from "./endpoints/diagnostics/imaging"
import { createDiagnosticsProcessingEndpoints } from "./endpoints/diagnostics/processing"
import { createDiagnosticsReportsEndpoints } from "./endpoints/diagnostics/reports"
import { createDiagnosticsQualityEndpoints } from "./endpoints/diagnostics/quality"
import { createMedicationPrescriptionsEndpoints } from "./endpoints/medication-management/prescriptions"
import { createMedicationCatalogEndpoints } from "./endpoints/medication-management/catalog"
import { createMedicationDispensingEndpoints } from "./endpoints/medication-management/dispensing"
import { createMedicationAdministrationEndpoints } from "./endpoints/medication-management/administration"
import { createMedicationReconciliationEndpoints } from "./endpoints/medication-management/reconciliation"
import { createMedicationSafetyEndpoints } from "./endpoints/medication-management/safety"
import { createMedicationRefillsEndpoints } from "./endpoints/medication-management/refills"
import { createSupplyProductsEndpoints } from "./endpoints/supply-chain/products"
import { createSupplyWarehousesEndpoints } from "./endpoints/supply-chain/warehouses"
import { createSupplyBatchesEndpoints } from "./endpoints/supply-chain/batches"
import { createSupplyInventoryEndpoints } from "./endpoints/supply-chain/inventory"
import { createCareMedicationSupportEndpoints } from "./endpoints/care-delivery/medication-support"
import { createHealthcareDiscoveryEndpoints } from "./endpoints/healthcare-access/discovery"
import { createHealthcareBookingsEndpoints } from "./endpoints/healthcare-access/bookings"
import { createHealthcareOrdersEndpoints } from "./endpoints/healthcare-access/orders"
import { createHealthcareReservationsEndpoints } from "./endpoints/healthcare-access/reservations"
import { createHealthcareReviewsEndpoints } from "./endpoints/healthcare-access/reviews"
import { createHealthcareOfferingsEndpoints } from "./endpoints/healthcare-access/offerings"
import { createHealthcareServicesEndpoints } from "./endpoints/healthcare-access/services"
import { createHealthcarePackagesEndpoints } from "./endpoints/healthcare-access/packages"
import { createInteropSystemsEndpoints } from "./endpoints/interoperability/systems"
import { createInteropConnectionsEndpoints } from "./endpoints/interoperability/connections"
import { createInteropExchangesEndpoints } from "./endpoints/interoperability/exchanges"
import { createInteroperabilityInboundMessagesEndpoints } from "./endpoints/interoperability/inbound-messages"
import { createInteroperabilityShrEndpoints } from "./endpoints/interoperability/shr"
import { createInteropSynchronizationEndpoints } from "./endpoints/interoperability/synchronization"
import { createIntelligenceAssistantEndpoints } from "./endpoints/intelligence/assistant"
import { createExampleEndpoints } from "./endpoints/intelligence/examples"
import { createAiGovernanceEndpoints } from "./endpoints/intelligence/governance"
import { createIntelligenceReportAnalysisEndpoints } from "./endpoints/intelligence/report-analysis"
import { createIntelligenceClinicalSummaryEndpoints } from "./endpoints/intelligence/clinical-summary"
import { createIntelligenceConversationsEndpoints } from "./endpoints/intelligence/conversations"
import { createIntelligenceAssistedTasksEndpoints } from "./endpoints/intelligence/assisted-tasks"
import { createIntelligenceAssistedWorkflowsEndpoints } from "./endpoints/intelligence/assisted-workflows"
import { createIntelligenceKnowledgeAccessEndpoints } from "./endpoints/intelligence/knowledge-access"
import { createPrivacyDataSubjectRequestEndpoints } from "./endpoints/privacy/data-subject-requests"
import { createPrivacyDataRetentionEndpoints } from "./endpoints/privacy/data-retention"
import { createFinanceEndpoints } from "./endpoints/finance"
import { createPrivacyConsentEndpoints } from "./endpoints/privacy/consent"
import { createPrivacySharingEndpoints } from "./endpoints/privacy/sharing"
import { createAnalyticsDashboardsEndpoints } from "./endpoints/analytics/dashboards"
import { createSharedDocumentsEndpoints } from "./endpoints/shared-services/documents"
import { createSharedNotificationsEndpoints } from "./endpoints/shared-services/notifications"
import { createSharedCommunicationEndpoints } from "./endpoints/shared-services/communication"
import { createSharedMessagingEndpoints } from "./endpoints/shared-services/messaging"
import { createSharedSupportEndpoints } from "./endpoints/shared-services/support"
import { createGovernanceClinicalSafetyEndpoints } from "./endpoints/governance/clinical-safety"
import { createGovernancePoliciesEndpoints } from "./endpoints/governance/policies"
import { createClinicalDecisionSupportEndpoints } from "./endpoints/clinical/decision-support"
import { createCareTelehealthEndpoints } from "./endpoints/care-delivery/telehealth"
import { createGovernanceQualityManagementEndpoints } from "./endpoints/governance/quality-management"
import { createGovernanceRiskManagementEndpoints } from "./endpoints/governance/risk-management"
import { createGovernanceIncidentManagementEndpoints } from "./endpoints/governance/incident-management"
import { createGovernanceComplaintsEndpoints } from "./endpoints/governance/complaints"
import { createGovernanceDisputesEndpoints } from "./endpoints/governance/disputes"
import { createPlatformAccessReviewsEndpoints } from "./endpoints/platform/access-reviews"
import { createPlatformMasterDataEndpoints } from "./endpoints/platform/master-data"
import { createPlatformTerminologyEndpoints } from "./endpoints/platform/terminology"
import { createPlatformConfigurationEndpoints } from "./endpoints/platform/configuration"
import { createPlatformLocationsEndpoints } from "./endpoints/platform/locations"
import { createNetworkProfessionsEndpoints } from "./endpoints/healthcare-network/professions"
import { createNetworkOrganizationTypesEndpoints } from "./endpoints/healthcare-network/organization-types"
import { createNetworkProfessionalScopesEndpoints } from "./endpoints/healthcare-network/professional-scopes"
import { createNetworkProfessionalPracticeEndpoints } from "./endpoints/healthcare-network/professional-practice"
import { createNetworkProvidersEndpoints } from "./endpoints/healthcare-network/providers"
import { createNetworkDirectoryEndpoints } from "./endpoints/healthcare-network/directory"
import { createPrivacyAccessGrantsEndpoints } from "./endpoints/privacy/access-grants"
import { createPrivacyPreferencesEndpoints } from "./endpoints/privacy/preferences"
import { createPrivacyDataRequestsEndpoints } from "./endpoints/privacy/data-requests"
import { createPrivacyRetentionEndpoints } from "./endpoints/privacy/retention"
import { createPrivacyProcessingRecordsEndpoints } from "./endpoints/privacy/processing-records"
import { createOutpatientVisitEndpoints } from "./endpoints/healthcare-operations/outpatient-visits"
import { createInpatientStayEndpoints } from "./endpoints/healthcare-operations/inpatient-stays"
import { createAdmissionRequestEndpoints } from "./endpoints/healthcare-operations/admission-requests"
import { createDischargeSummaryEndpoints } from "./endpoints/healthcare-operations/discharge-summaries"
import { createPatientTransferEndpoints } from "./endpoints/healthcare-operations/patient-transfers"
import { createQueueTicketEndpoints } from "./endpoints/healthcare-operations/queue-tickets"
import { createBedEndpoints } from "./endpoints/healthcare-operations/beds"
import { createWardEndpoints } from "./endpoints/healthcare-operations/wards"
import { createNursingNoteEndpoints } from "./endpoints/healthcare-operations/nursing-notes"
import { createEmergencyVisitEndpoints } from "./endpoints/healthcare-operations/emergency-visits"
import { createCriticalCareStayEndpoints } from "./endpoints/healthcare-operations/critical-care-stays"
import { createOperatingRoomEndpoints } from "./endpoints/healthcare-operations/operating-rooms"
import { createBloodServiceEndpoints } from "./endpoints/healthcare-operations/blood-services"
import { createAnalyticsBusinessAnalyticsEndpoints } from "./endpoints/analytics/business-analytics"
import { createAnalyticsClinicalAnalyticsEndpoints } from "./endpoints/analytics/clinical-analytics"
import { createAnalyticsOperationalAnalyticsEndpoints } from "./endpoints/analytics/operational-analytics"
import { createAnalyticsPopulationHealthEndpoints } from "./endpoints/analytics/population-health"
import { createAnalyticsReportingEndpoints } from "./endpoints/analytics/reporting"
import { createClinicalClinicalDocumentsEndpoints } from "./endpoints/clinical/clinical-documents"
import { createContentManagementAnnouncementsEndpoints } from "./endpoints/content-management/announcements"
import { createContentManagementArticlesEndpoints } from "./endpoints/content-management/articles"
import { createContentManagementBannersEndpoints } from "./endpoints/content-management/banners"
import { createContentManagementFeaturedContentEndpoints } from "./endpoints/content-management/featured-content"
import { createContentManagementMediaEndpoints } from "./endpoints/content-management/media-library"
import { createContentManagementPagesEndpoints } from "./endpoints/content-management/pages"
import { createContentManagementJobOpeningsEndpoints } from "./endpoints/content-management/job-openings"
import { createContentManagementSeoEndpoints } from "./endpoints/content-management/seo"
import { createFinanceAccountingEndpoints } from "./endpoints/finance/accounting"
import { createFinanceChargesEndpoints } from "./endpoints/finance/charges"
import { createFinanceClaimsEndpoints } from "./endpoints/finance/claims"
import { createFinanceCommissionsEndpoints } from "./endpoints/finance/commissions"
import { createFinanceCompensationEndpoints } from "./endpoints/finance/compensation"
import { createFinanceCoverageEndpoints } from "./endpoints/finance/coverage"
import { createFinanceEstimatesEndpoints } from "./endpoints/finance/estimates"
import { createFinanceFinancialReconciliationEndpoints } from "./endpoints/finance/financial-reconciliation"
import { createFinanceFinancialReportingEndpoints } from "./endpoints/finance/financial-reporting"
import { createFinanceInsuranceEndpoints } from "./endpoints/finance/insurance"
import { createFinanceLedgersEndpoints } from "./endpoints/finance/ledgers"
import { createFinancePayablesEndpoints } from "./endpoints/finance/payables"
import { createFinanceRefundsEndpoints } from "./endpoints/finance/refunds"
import { createFinanceReimbursementsEndpoints } from "./endpoints/finance/reimbursements"
import { createFinanceServicePricingEndpoints } from "./endpoints/finance/service-pricing"
import { createFinanceSettlementsEndpoints } from "./endpoints/finance/settlements"
import { createGovernanceAssuranceEndpoints } from "./endpoints/governance/assurance"
import { createGovernanceComplianceEndpoints } from "./endpoints/governance/compliance"
import { createHealthcareAccessAvailabilityEndpoints } from "./endpoints/healthcare-access/availability"
import { createHealthcareAccessFulfillmentEndpoints } from "./endpoints/healthcare-access/fulfillment"
import { createHealthcareAccessListingsEndpoints } from "./endpoints/healthcare-access/listings"
import { createHealthcareAccessPromotionsEndpoints } from "./endpoints/healthcare-access/promotions"
import { createHealthcareOperationsEquipmentManagementEndpoints } from "./endpoints/healthcare-operations/equipment-management"
import { createHealthcareOperationsFacilityManagementEndpoints } from "./endpoints/healthcare-operations/facility-management"
import { createHealthcareOperationsInstitutionalManagementEndpoints } from "./endpoints/healthcare-operations/institutional-management"
import { createHealthcareOperationsWorkforceManagementEndpoints } from "./endpoints/healthcare-operations/workforce-management"
import { createInteroperabilityExternalOrganizationsEndpoints } from "./endpoints/interoperability/external-organizations"
import { createInteroperabilityIntegrationGatewayEndpoints } from "./endpoints/interoperability/integration-gateway"
import { createInteroperabilityPatientMatchingEndpoints } from "./endpoints/interoperability/patient-matching"
import { createInteroperabilityExternalIdentifiersEndpoints } from "./endpoints/interoperability/external-identifiers"
import { createInteroperabilityReconciliationEndpoints } from "./endpoints/interoperability/reconciliation"
import { createMedicalResponseActiveResponsesEndpoints } from "./endpoints/medical-response/active-responses"
import { createMedicalResponseCoverageEndpoints } from "./endpoints/medical-response/coverage"
import { createMedicalResponseDispatchEndpoints } from "./endpoints/medical-response/dispatch"
import { createMedicalResponseFleetManagementEndpoints } from "./endpoints/medical-response/fleet-management"
import { createMedicalResponseMedicalHandoversEndpoints } from "./endpoints/medical-response/medical-handovers"
import { createMedicalResponseMedicalTransfersEndpoints } from "./endpoints/medical-response/medical-transfers"
import { createMedicalResponseMedicalTransportationEndpoints } from "./endpoints/medical-response/medical-transportation"
import { createMedicalResponsePrehospitalCareEndpoints } from "./endpoints/medical-response/prehospital-care"
import { createMedicalResponseReadinessEndpoints } from "./endpoints/medical-response/readiness"
import { createMedicalResponseRespondersEndpoints } from "./endpoints/medical-response/responders"
import { createMedicalResponseResponseAssignmentsEndpoints } from "./endpoints/medical-response/response-assignments"
import { createMedicalResponseResponseIncidentsEndpoints } from "./endpoints/medical-response/response-incidents"
import { createMedicalResponseResponseRequestsEndpoints } from "./endpoints/medical-response/response-requests"
import { createSharedServicesSearchEndpoints } from "./endpoints/shared-services/search"
import { createSharedServicesWebhooksEndpoints } from "./endpoints/shared-services/webhooks"
import { createSharedServicesWorkflowEndpoints } from "./endpoints/shared-services/workflow"
import { createSupplyChainDistributionEndpoints } from "./endpoints/supply-chain/distribution"
import { createSupplyChainProcurementEndpoints } from "./endpoints/supply-chain/procurement"
import { createSupplyChainPurchaseOrdersEndpoints } from "./endpoints/supply-chain/purchase-orders"
import { createSupplyChainRecallsEndpoints } from "./endpoints/supply-chain/recalls"
import { createSupplyChainReceivingEndpoints } from "./endpoints/supply-chain/receiving"
import { createSupplyChainRequisitionsEndpoints } from "./endpoints/supply-chain/requisitions"
import { createSupplyChainReturnsEndpoints } from "./endpoints/supply-chain/returns"
import { createSupplyChainStockTransfersEndpoints } from "./endpoints/supply-chain/stock-transfers"
import { createSupplyChainSuppliersEndpoints } from "./endpoints/supply-chain/suppliers"

export { ApiError, parseApplicationOrigin }

export function createClient(config: ApiClientConfig) {
  const raw = createTransport(config)
  const csrf = createCsrfHelper(raw)

  // Generic endpoints share the same token as platform-specific mutations.
  // Explicitly protected requests already have their token and 419 handling.
  function request<T>(
    method: HttpMethod,
    path: string,
    options: TransportRequestOptions<T> = {}
  ) {
    if (method === "GET" || new Headers(options.headers).has("X-CSRF-TOKEN")) {
      return raw.request<T>(method, path, options)
    }
    return csrf.withCsrf((token) =>
      raw.request<T>(method, path, {
        ...options,
        headers: { ...options.headers, "X-CSRF-TOKEN": token },
      })
    )
  }

  const transport: Transport = config.csrfProtection
    ? {
        request,
        get: raw.get,
        post: (path, options) => request("POST", path, options),
        put: (path, options) => request("PUT", path, options),
        patch: (path, options) => request("PATCH", path, options),
        delete: (path, options) => request("DELETE", path, options),
      }
    : raw
  const healthcareDiscovery = createHealthcareDiscoveryEndpoints(transport)

  return {
    transport,
    health(): Promise<HealthResponse> {
      return transport.get<HealthResponse>("/api/v1/health", {
        validate: parseHealthResponse,
      })
    },
    discovery(query: DiscoveryQuery = {}): Promise<DiscoveryResponse> {
      return healthcareDiscovery.search(query)
    },
    platform: {
      governance: createGovernanceEndpoints(transport, csrf),
      auth: createPlatformAuthEndpoints(transport, csrf),
      identity: createPlatformIdentityEndpoints(transport, csrf),
      organizations: createPlatformOrganizationsEndpoints(transport, csrf),
      memberships: createPlatformMembershipsEndpoints(transport, csrf),
      workspaces: createPlatformWorkspacesEndpoints(transport, csrf),
      verification: createPlatformVerificationEndpoints(transport, csrf),
      audit: createPlatformAuditEndpoints(transport),
      accessReviews: createPlatformAccessReviewsEndpoints(transport),
      masterData: createPlatformMasterDataEndpoints(transport),
      terminology: createPlatformTerminologyEndpoints(transport),
      configuration: createPlatformConfigurationEndpoints(transport),
      locations: createPlatformLocationsEndpoints(transport),
    },
    healthcareNetwork: {
      patients: createNetworkPatientsEndpoints(transport),
      professionals: createNetworkProfessionalsEndpoints(transport),
      organizations: createNetworkOrganizationsEndpoints(transport),
      facilities: createNetworkFacilitiesEndpoints(transport),
      credentials: createNetworkCredentialsEndpoints(transport),
      specialties: createNetworkSpecialtiesEndpoints(transport),
      connections: createNetworkConnectionsEndpoints(transport),
      professions: createNetworkProfessionsEndpoints(transport),
      organizationTypes: createNetworkOrganizationTypesEndpoints(transport),
      professionalScopes: createNetworkProfessionalScopesEndpoints(transport),
      professionalPractice:
        createNetworkProfessionalPracticeEndpoints(transport),
      providers: createNetworkProvidersEndpoints(transport),
      directory: createNetworkDirectoryEndpoints(transport),
    },
    personalHealth: {
      profile: createPersonalHealthProfileEndpoints(transport),
      timeline: createPersonalHealthTimelineEndpoints(transport),
      graph: createPersonalHealthGraphEndpoints(transport),
      passport: createPersonalHealthPassportEndpoints(transport),
      monitoring: createPersonalHealthMonitoringEndpoints(transport),
      preventive: createPersonalHealthPreventiveEndpoints(transport),
      maternal: createPersonalHealthMaternalEndpoints(transport),
      family: createPersonalHealthFamilyEndpoints(transport),
    },
    clinical: {
      records: createClinicalRecordsEndpoints(transport),
      encounters: createClinicalEncountersEndpoints(transport),
      notes: createClinicalNotesEndpoints(transport),
      diagnoses: createClinicalDiagnosesEndpoints(transport),
      allergies: createClinicalAllergiesEndpoints(transport),
      observations: createClinicalObservationsEndpoints(transport),
      conditions: createClinicalConditionsEndpoints(transport),
      procedures: createClinicalProceduresEndpoints(transport),
      immunizations: createClinicalImmunizationsEndpoints(transport),
      carePlans: createClinicalCarePlansEndpoints(transport),
      referrals: createClinicalReferralsEndpoints(transport),
      decisionSupport: createClinicalDecisionSupportEndpoints(transport),
      clinicalDocuments: createClinicalClinicalDocumentsEndpoints(transport),
    },
    media: createMediaEndpoints(transport),
    careDelivery: {
      appointments: createCareAppointmentsEndpoints(transport),
      scheduling: createCareSchedulingEndpoints(transport),
      slots: createCareSlotsEndpoints(transport),
      oversight: createCareOversightEndpoints(transport),
      consultations: createCareConsultationsEndpoints(transport),
      telehealth: createCareTelehealthEndpoints(transport),
      medicationSupport: createCareMedicationSupportEndpoints(transport),
      coordination: createCareCoordinationEndpoints(transport),
      programs: createCareProgramsEndpoints(transport),
      enrollments: createCareEnrollmentsEndpoints(transport),
      episodes: createCareEpisodesEndpoints(transport),
      caregivers: createCareCaregiversEndpoints(transport),
      visits: createCareVisitsEndpoints(transport),
      tasks: createCareTasksEndpoints(transport),
      homeCare: createCareHomeCareEndpoints(transport),
      rehabilitation: createCareRehabilitationEndpoints(transport),
      engagement: createCareEngagementEndpoints(transport),
      followUps: createCareFollowUpsEndpoints(transport),
      escalations: createCareEscalationsEndpoints(transport),
      transitions: createCareTransitionsEndpoints(transport),
    },
    diagnostics: {
      tests: createDiagnosticsTestsEndpoints(transport),
      testOfferings: createDiagnosticsTestOfferingsEndpoints(transport),
      orders: createDiagnosticsOrdersEndpoints(transport),
      results: createDiagnosticsResultsEndpoints(transport),
      specimens: createDiagnosticsSpecimensEndpoints(transport),
      laboratory: createDiagnosticsLaboratoryEndpoints(transport),
      imaging: createDiagnosticsImagingEndpoints(transport),
      processing: createDiagnosticsProcessingEndpoints(transport),
      reports: createDiagnosticsReportsEndpoints(transport),
      quality: createDiagnosticsQualityEndpoints(transport),
    },
    medicationManagement: {
      prescriptions: createMedicationPrescriptionsEndpoints(transport),
      catalog: createMedicationCatalogEndpoints(transport),
      dispensing: createMedicationDispensingEndpoints(transport),
      administration: createMedicationAdministrationEndpoints(transport),
      reconciliation: createMedicationReconciliationEndpoints(transport),
      safety: createMedicationSafetyEndpoints(transport),
      refills: createMedicationRefillsEndpoints(transport),
    },
    supplyChain: {
      products: createSupplyProductsEndpoints(transport),
      warehouses: createSupplyWarehousesEndpoints(transport),
      batches: createSupplyBatchesEndpoints(transport),
      inventory: createSupplyInventoryEndpoints(transport),
      distribution: createSupplyChainDistributionEndpoints(transport),
      procurement: createSupplyChainProcurementEndpoints(transport),
      purchaseOrders: createSupplyChainPurchaseOrdersEndpoints(transport),
      recalls: createSupplyChainRecallsEndpoints(transport),
      receiving: createSupplyChainReceivingEndpoints(transport),
      requisitions: createSupplyChainRequisitionsEndpoints(transport),
      returns: createSupplyChainReturnsEndpoints(transport),
      stockTransfers: createSupplyChainStockTransfersEndpoints(transport),
      suppliers: createSupplyChainSuppliersEndpoints(transport),
    },
    healthcareAccess: {
      bookings: createHealthcareBookingsEndpoints(transport),
      listingModeration: createListingModerationEndpoints(transport),
      orders: createHealthcareOrdersEndpoints(transport),
      reservations: createHealthcareReservationsEndpoints(transport),
      reviews: createHealthcareReviewsEndpoints(transport),
      offerings: createHealthcareOfferingsEndpoints(transport),
      discovery: createHealthcareDiscoveryEndpoints(transport),
      services: createHealthcareServicesEndpoints(transport),
      packages: createHealthcarePackagesEndpoints(transport),
      availability: createHealthcareAccessAvailabilityEndpoints(transport),
      fulfillment: createHealthcareAccessFulfillmentEndpoints(transport),
      listings: createHealthcareAccessListingsEndpoints(transport),
      promotions: createHealthcareAccessPromotionsEndpoints(transport),
    },
    interoperability: {
      systems: createInteropSystemsEndpoints(transport),
      connections: createInteropConnectionsEndpoints(transport),
      exchanges: createInteropExchangesEndpoints(transport),
      inboundMessages:
        createInteroperabilityInboundMessagesEndpoints(transport),
      shr: createInteroperabilityShrEndpoints(transport),
      synchronization: createInteropSynchronizationEndpoints(transport),
      externalOrganizations:
        createInteroperabilityExternalOrganizationsEndpoints(transport),
      integrationGateway:
        createInteroperabilityIntegrationGatewayEndpoints(transport),
      patientMatching:
        createInteroperabilityPatientMatchingEndpoints(transport),
      externalIdentifiers:
        createInteroperabilityExternalIdentifiersEndpoints(transport),
      reconciliation: createInteroperabilityReconciliationEndpoints(transport),
    },
    intelligence: {
      assistant: createIntelligenceAssistantEndpoints(transport),
      examples: createExampleEndpoints(transport),
      governance: createAiGovernanceEndpoints(transport),
      reportAnalysis: createIntelligenceReportAnalysisEndpoints(transport),
      clinicalSummary: createIntelligenceClinicalSummaryEndpoints(transport),
      conversations: createIntelligenceConversationsEndpoints(transport),
      assistedTasks: createIntelligenceAssistedTasksEndpoints(transport),
      assistedWorkflows:
        createIntelligenceAssistedWorkflowsEndpoints(transport),
      knowledgeAccess: createIntelligenceKnowledgeAccessEndpoints(transport),
    },
    privacy: {
      consent: createPrivacyConsentEndpoints(transport),
      sharing: createPrivacySharingEndpoints(transport),
      accessGrants: createPrivacyAccessGrantsEndpoints(transport),
      preferences: createPrivacyPreferencesEndpoints(transport),
      dataRequests: createPrivacyDataRequestsEndpoints(transport),
      retention: createPrivacyRetentionEndpoints(transport),
      dataSubjectRequests: createPrivacyDataSubjectRequestEndpoints(transport),
      processingRecords: createPrivacyProcessingRecordsEndpoints(transport),
      dataRetention: createPrivacyDataRetentionEndpoints(transport),
    },
    finance: {
      ...createFinanceEndpoints(transport),
      accounting: createFinanceAccountingEndpoints(transport),
      charges: createFinanceChargesEndpoints(transport),
      claims: createFinanceClaimsEndpoints(transport),
      commissions: createFinanceCommissionsEndpoints(transport),
      compensation: createFinanceCompensationEndpoints(transport),
      coverage: createFinanceCoverageEndpoints(transport),
      estimates: createFinanceEstimatesEndpoints(transport),
      financialReconciliation:
        createFinanceFinancialReconciliationEndpoints(transport),
      financialReporting: createFinanceFinancialReportingEndpoints(transport),
      insurance: createFinanceInsuranceEndpoints(transport),
      ledgers: createFinanceLedgersEndpoints(transport),
      payables: createFinancePayablesEndpoints(transport),
      refunds: createFinanceRefundsEndpoints(transport),
      reimbursements: createFinanceReimbursementsEndpoints(transport),
      servicePricing: createFinanceServicePricingEndpoints(transport),
      settlements: createFinanceSettlementsEndpoints(transport),
    },
    analytics: {
      dashboards: createAnalyticsDashboardsEndpoints(transport),
      businessAnalytics: createAnalyticsBusinessAnalyticsEndpoints(transport),
      clinicalAnalytics: createAnalyticsClinicalAnalyticsEndpoints(transport),
      operationalAnalytics:
        createAnalyticsOperationalAnalyticsEndpoints(transport),
      populationHealth: createAnalyticsPopulationHealthEndpoints(transport),
      reporting: createAnalyticsReportingEndpoints(transport),
    },
    sharedServices: {
      documents: createSharedDocumentsEndpoints(transport),
      notifications: createSharedNotificationsEndpoints(transport),
      communication: createSharedCommunicationEndpoints(transport),
      messaging: createSharedMessagingEndpoints(transport),
      support: createSharedSupportEndpoints(transport),
      search: createSharedServicesSearchEndpoints(transport),
      webhooks: createSharedServicesWebhooksEndpoints(transport),
      workflow: createSharedServicesWorkflowEndpoints(transport),
    },
    governance: {
      clinicalSafety: createGovernanceClinicalSafetyEndpoints(transport),
      policies: createGovernancePoliciesEndpoints(transport),
      qualityManagement: createGovernanceQualityManagementEndpoints(transport),
      riskManagement: createGovernanceRiskManagementEndpoints(transport),
      incidentManagement:
        createGovernanceIncidentManagementEndpoints(transport),
      complaints: createGovernanceComplaintsEndpoints(transport),
      disputes: createGovernanceDisputesEndpoints(transport),
      assurance: createGovernanceAssuranceEndpoints(transport),
      compliance: createGovernanceComplianceEndpoints(transport),
    },
    contentManagement: {
      announcements: createContentManagementAnnouncementsEndpoints(transport),
      articles: createContentManagementArticlesEndpoints(transport),
      banners: createContentManagementBannersEndpoints(transport),
      featuredContent:
        createContentManagementFeaturedContentEndpoints(transport),
      media: createContentManagementMediaEndpoints(transport),
      pages: createContentManagementPagesEndpoints(transport),
      jobOpenings: createContentManagementJobOpeningsEndpoints(transport),
      seo: createContentManagementSeoEndpoints(transport),
    },
    medicalResponse: {
      activeResponses: createMedicalResponseActiveResponsesEndpoints(transport),
      coverage: createMedicalResponseCoverageEndpoints(transport),
      dispatch: createMedicalResponseDispatchEndpoints(transport),
      fleetManagement: createMedicalResponseFleetManagementEndpoints(transport),
      medicalHandovers:
        createMedicalResponseMedicalHandoversEndpoints(transport),
      medicalTransfers:
        createMedicalResponseMedicalTransfersEndpoints(transport),
      medicalTransportation:
        createMedicalResponseMedicalTransportationEndpoints(transport),
      prehospitalCare: createMedicalResponsePrehospitalCareEndpoints(transport),
      readiness: createMedicalResponseReadinessEndpoints(transport),
      responders: createMedicalResponseRespondersEndpoints(transport),
      responseAssignments:
        createMedicalResponseResponseAssignmentsEndpoints(transport),
      responseIncidents:
        createMedicalResponseResponseIncidentsEndpoints(transport),
      responseRequests:
        createMedicalResponseResponseRequestsEndpoints(transport),
    },
    healthcareOperations: {
      outpatientVisits: createOutpatientVisitEndpoints(transport),
      inpatientStays: createInpatientStayEndpoints(transport),
      admissionRequests: createAdmissionRequestEndpoints(transport),
      dischargeSummaries: createDischargeSummaryEndpoints(transport),
      patientTransfers: createPatientTransferEndpoints(transport),
      queueTickets: createQueueTicketEndpoints(transport),
      beds: createBedEndpoints(transport),
      wards: createWardEndpoints(transport),
      nursingNotes: createNursingNoteEndpoints(transport),
      emergencyVisits: createEmergencyVisitEndpoints(transport),
      criticalCareStays: createCriticalCareStayEndpoints(transport),
      operatingRooms: createOperatingRoomEndpoints(transport),
      bloodServices: createBloodServiceEndpoints(transport),
      equipmentManagement:
        createHealthcareOperationsEquipmentManagementEndpoints(transport),
      facilityManagement:
        createHealthcareOperationsFacilityManagementEndpoints(transport),
      institutionalManagement:
        createHealthcareOperationsInstitutionalManagementEndpoints(transport),
      workforceManagement:
        createHealthcareOperationsWorkforceManagementEndpoints(transport),
    },
  }
}

export type ApiClient = ReturnType<typeof createClient>
