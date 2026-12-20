import type {
  HealthcareOrganization,
  Professional,
  ProfessionalDetailsInput,
} from "@swastholink/contracts"
import { apiClient } from "@/lib/api/client"

/** The signed-in user's own professional profile, or null when they have none. */
export async function getMyProfessional() {
  const page = await apiClient.healthcareNetwork.professionals.list({
    mine: true,
    perPage: 1,
  })
  return page.data[0] ?? null
}

export function saveProfessionalDetails(
  professional: Professional,
  details: ProfessionalDetailsInput
) {
  return apiClient.healthcareNetwork.professionals.update(professional.id, {
    ...details,
    version: professional.version,
  })
}

/** The healthcare organization this workspace belongs to, or null. */
export async function getWorkspaceOrganization(workspaceId: string) {
  const page = await apiClient.healthcareNetwork.organizations.list({
    mine: true,
    perPage: 50,
  })
  return (
    page.data.find((organization) =>
      organization.workspaces.some((workspace) => workspace.id === workspaceId)
    ) ?? null
  )
}

export function saveOrganizationDetails(
  organization: HealthcareOrganization,
  details: { summary: string | null; ambulanceAvailable: boolean }
) {
  return apiClient.healthcareNetwork.organizations.update(organization.id, {
    ...details,
    version: organization.version,
  })
}
