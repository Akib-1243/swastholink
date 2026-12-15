import { apiClient } from "@/lib/api/client"

export function getPermissions() {
  return apiClient.platform.governance.permissions()
}
