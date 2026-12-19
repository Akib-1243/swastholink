import { apiClient } from "@/lib/api/client"

export async function getMyCredentials() {
  return apiClient.healthcareNetwork.credentials.list({
    page: 1,
    perPage: 50,
  })
}
