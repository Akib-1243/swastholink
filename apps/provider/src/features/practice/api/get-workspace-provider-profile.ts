import { apiClient } from "@/lib/api/client"

export async function getWorkspaceProviderProfile(workspaceId: string) {
  const result = await apiClient.healthcareNetwork.providers.list({
    workspaceId,
    page: 1,
    perPage: 1,
  })
  return result.data[0] ?? null
}
