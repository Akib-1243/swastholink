import type {
  EnrollOrganizationPayload,
  EnrollPatientPayload,
  EnrollProfessionalPayload,
} from "@swastholink/api-client"
import { apiClient } from "@/lib/api/client"

export function enrollPatient(input: EnrollPatientPayload) {
  return apiClient.platform.identity.enrollPatient(input)
}

export function enrollProfessional(input: EnrollProfessionalPayload) {
  return apiClient.platform.identity.enrollProfessional(input)
}

export function enrollOrganization(input: EnrollOrganizationPayload) {
  return apiClient.platform.identity.enrollOrganization(input)
}
