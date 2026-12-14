import {
  parseHealthResponse,
  type DiscoveryQuery,
  type DiscoveryResponse,
  type HealthResponse,
} from "@swastholink/contracts"
import { parseApplicationOrigin, type ApiClientConfig } from "./config"
import { ApiError } from "./errors/api-error"
import { createCsrfHelper } from "./transport/csrf"
import { createTransport } from "./transport/fetch"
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
import { createNetworkSpecialtiesEndpoints } from "./endpoints/healthcare-network/specialties"
import { createNetworkConnectionsEndpoints } from "./endpoints/healthcare-network/connections"
import { createPersonalHealthProfileEndpoints } from "./endpoints/personal-health/profile"
import { createPersonalHealthTimelineEndpoints } from "./endpoints/personal-health/timeline"
import { createPersonalHealthGraphEndpoints } from "./endpoints/personal-health/graph"
import { createPersonalHealthPassportEndpoints } from "./endpoints/personal-health/passport"
import { createPersonalHealthFamilyEndpoints } from "./endpoints/personal-health/family"
import { createClinicalRecordsEndpoints } from "./endpoints/clinical/records"
import { createClinicalEncountersEndpoints } from "./endpoints/clinical/encounters"
import { createClinicalNotesEndpoints } from "./endpoints/clinical/notes"
import { createClinicalDiagnosesEndpoints } from "./endpoints/clinical/diagnoses"
import { createClinicalAllergiesEndpoints } from "./endpoints/clinical/allergies"
import { createClinicalObservationsEndpoints } from "./endpoints/clinical/observations"
import { createCareAppointmentsEndpoints } from "./endpoints/care-delivery/appointments"
import { createCareSchedulingEndpoints } from "./endpoints/care-delivery/scheduling"
import { createCareConsultationsEndpoints } from "./endpoints/care-delivery/consultations"
import { createDiagnosticsTestsEndpoints } from "./endpoints/diagnostics/tests"
import { createDiagnosticsOrdersEndpoints } from "./endpoints/diagnostics/orders"
import { createDiagnosticsResultsEndpoints } from "./endpoints/diagnostics/results"
import { createMedicationPrescriptionsEndpoints } from "./endpoints/medication-management/prescriptions"
import { createHealthcareDiscoveryEndpoints } from "./endpoints/healthcare-access/discovery"
import { createHealthcareServicesEndpoints } from "./endpoints/healthcare-access/services"
import { createHealthcarePackagesEndpoints } from "./endpoints/healthcare-access/packages"
import { createInteropSystemsEndpoints } from "./endpoints/interoperability/systems"
import { createInteropConnectionsEndpoints } from "./endpoints/interoperability/connections"
import { createInteropExchangesEndpoints } from "./endpoints/interoperability/exchanges"
import { createInteropSynchronizationEndpoints } from "./endpoints/interoperability/synchronization"
import { createIntelligenceAssistantEndpoints } from "./endpoints/intelligence/assistant"
import { createIntelligenceReportAnalysisEndpoints } from "./endpoints/intelligence/report-analysis"
import { createIntelligenceClinicalSummaryEndpoints } from "./endpoints/intelligence/clinical-summary"
import { createPrivacyConsentEndpoints } from "./endpoints/privacy/consent"
import { createPrivacySharingEndpoints } from "./endpoints/privacy/sharing"
import { createAnalyticsDashboardsEndpoints } from "./endpoints/analytics/dashboards"
import { createSharedDocumentsEndpoints } from "./endpoints/shared-services/documents"

export { ApiError, parseApplicationOrigin }

export function createClient(config: ApiClientConfig) {
  const transport = createTransport(config)
  const csrf = createCsrfHelper(transport)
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
      auth: createPlatformAuthEndpoints(transport, csrf),
      identity: createPlatformIdentityEndpoints(transport, csrf),
      organizations: createPlatformOrganizationsEndpoints(transport, csrf),
      memberships: createPlatformMembershipsEndpoints(transport, csrf),
      workspaces: createPlatformWorkspacesEndpoints(transport, csrf),
      verification: createPlatformVerificationEndpoints(transport, csrf),
      audit: createPlatformAuditEndpoints(transport),
    },
    healthcareNetwork: {
      patients: createNetworkPatientsEndpoints(transport),
      professionals: createNetworkProfessionalsEndpoints(transport),
      organizations: createNetworkOrganizationsEndpoints(transport),
      specialties: createNetworkSpecialtiesEndpoints(transport),
      connections: createNetworkConnectionsEndpoints(transport),
    },
    personalHealth: {
      profile: createPersonalHealthProfileEndpoints(transport),
      timeline: createPersonalHealthTimelineEndpoints(transport),
      graph: createPersonalHealthGraphEndpoints(transport),
      passport: createPersonalHealthPassportEndpoints(transport),
      family: createPersonalHealthFamilyEndpoints(transport),
    },
    clinical: {
      records: createClinicalRecordsEndpoints(transport),
      encounters: createClinicalEncountersEndpoints(transport),
      notes: createClinicalNotesEndpoints(transport),
      diagnoses: createClinicalDiagnosesEndpoints(transport),
      allergies: createClinicalAllergiesEndpoints(transport),
      observations: createClinicalObservationsEndpoints(transport),
    },
    careDelivery: {
      appointments: createCareAppointmentsEndpoints(transport),
      scheduling: createCareSchedulingEndpoints(transport),
      consultations: createCareConsultationsEndpoints(transport),
    },
    diagnostics: {
      tests: createDiagnosticsTestsEndpoints(transport),
      orders: createDiagnosticsOrdersEndpoints(transport),
      results: createDiagnosticsResultsEndpoints(transport),
    },
    medicationManagement: {
      prescriptions: createMedicationPrescriptionsEndpoints(transport),
    },
    healthcareAccess: {
      discovery: createHealthcareDiscoveryEndpoints(transport),
      services: createHealthcareServicesEndpoints(transport),
      packages: createHealthcarePackagesEndpoints(transport),
    },
    interoperability: {
      systems: createInteropSystemsEndpoints(transport),
      connections: createInteropConnectionsEndpoints(transport),
      exchanges: createInteropExchangesEndpoints(transport),
      synchronization: createInteropSynchronizationEndpoints(transport),
    },
    intelligence: {
      assistant: createIntelligenceAssistantEndpoints(transport),
      reportAnalysis: createIntelligenceReportAnalysisEndpoints(transport),
      clinicalSummary: createIntelligenceClinicalSummaryEndpoints(transport),
    },
    privacy: {
      consent: createPrivacyConsentEndpoints(transport),
      sharing: createPrivacySharingEndpoints(transport),
    },
    analytics: {
      dashboards: createAnalyticsDashboardsEndpoints(transport),
    },
    sharedServices: {
      documents: createSharedDocumentsEndpoints(transport),
    },
  }
}

export type ApiClient = ReturnType<typeof createClient>
