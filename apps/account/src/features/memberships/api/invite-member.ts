import { apiClient } from "@/lib/api/client"

interface InviteMemberInput {
  readonly workspaceId: string
  readonly email: string
  readonly password: string
}

/** The API only accepts an invitation shortly after the password is confirmed. */
export async function inviteMember({
  workspaceId,
  email,
  password,
}: InviteMemberInput) {
  await apiClient.platform.auth.confirmPassword(password)
  await apiClient.platform.governance.invite(workspaceId, email)
}
