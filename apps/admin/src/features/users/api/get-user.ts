import { apiClient } from "@/lib/api/client"

export function getUser(id: string) {
  return apiClient.platform.governance.person(id)
}
