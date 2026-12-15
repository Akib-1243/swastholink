import { apiClient } from "./client"

/** Renews the recent password confirmation that privileged actions need. */
export function confirmPassword(password: string) {
  return apiClient.platform.auth.confirmPassword(password)
}
