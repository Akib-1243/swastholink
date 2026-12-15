import { apiClient } from "@/lib/api/client"
import type { ConfirmLink } from "../types/confirm-link"

/** Changing the login email needs the current password; an invitation does not. */
export async function confirmLink(link: ConfirmLink, password: string) {
  if (link.kind === "invitation") {
    await apiClient.platform.governance.acceptInvitation(link.token)
    return
  }
  await apiClient.platform.auth.confirmPassword(password)
  await apiClient.platform.governance.confirmEmail(link.token)
}
