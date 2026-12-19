import { apiClient } from "@/lib/api/client"

/** Re-confirms the signed-in admin's password for sensitive catalog writes. */
export function confirmPassword(password: string) {
  return apiClient.platform.auth.confirmPassword(password)
}
