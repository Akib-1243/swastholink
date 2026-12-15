import { apiClient } from "@/lib/api/client"

/** The API only accepts an invitation shortly after the password is confirmed. */
export async function inviteMember(
  workspaceId: string,
  email: string,
  password: string
) {
  await apiClient.platform.auth.confirmPassword(password)
  await apiClient.platform.governance.invite(workspaceId, email)
}
