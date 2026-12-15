import { apiClient } from "@/lib/api/client"

/** The API only accepts an email change shortly after the password is confirmed. */
export async function changeEmail(email: string, password: string) {
  await apiClient.platform.auth.confirmPassword(password)
  await apiClient.platform.governance.changeEmail(email)
}
