import { apiClient } from "@/lib/api/client"

export async function getPatientConnections() {
  return apiClient.healthcareNetwork.connections.list({
    page: 1,
    perPage: 50,
  })
}
