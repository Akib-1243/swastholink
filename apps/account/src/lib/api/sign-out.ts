import { apiClient } from "./client"

export function signOut() {
  return apiClient.platform.auth.logout()
}
