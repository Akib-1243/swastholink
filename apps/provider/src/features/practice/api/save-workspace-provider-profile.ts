import type { WorkspaceProviderProfile } from "@swastholink/contracts"
import { apiClient } from "@/lib/api/client"

export type WorkspaceProviderProfileInput = {
  readonly workspaceId: string
  readonly profile: WorkspaceProviderProfile | null
  readonly publicName: string
  readonly summary: string
}

export async function saveWorkspaceProviderProfile(
  input: WorkspaceProviderProfileInput
) {
  const { workspaceId, profile, publicName, summary } = input
  if (profile) {
    return apiClient.healthcareNetwork.providers.update(profile.id, {
      publicName,
      summary: summary || null,
      version: profile.version,
    })
  }
  return apiClient.healthcareNetwork.providers.create({
    workspaceId,
    publicName,
    summary: summary || null,
  })
}
