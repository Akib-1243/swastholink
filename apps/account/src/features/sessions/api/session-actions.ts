import { apiClient } from "@/lib/api/client"

export function confirmPassword(password: string) {
  return apiClient.platform.auth.confirmPassword(password)
}

export function revokeSession(handle: string) {
  return apiClient.platform.auth.revokeSession(handle)
}

export async function revokeOtherSessions() {
  return (await apiClient.platform.auth.revokeOtherSessions()).revokedCount
}
