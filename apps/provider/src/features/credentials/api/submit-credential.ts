import { apiClient } from "@/lib/api/client"

export function submitCredential(id: string) {
  return apiClient.healthcareNetwork.credentials.submit(id)
}
