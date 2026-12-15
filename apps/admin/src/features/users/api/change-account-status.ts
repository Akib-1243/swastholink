import type { AccountIdentity } from "@swastholink/contracts"
import { apiClient } from "@/lib/api/client"
import type { AccountStatusAction } from "../types/user-management"

export function changeAccountStatus(
  user: AccountIdentity,
  action: AccountStatusAction
) {
  return apiClient.platform.governance.changeAccount(
    user.id,
    action,
    action === "suspend" ? "security_review" : "resolved"
  )
}
