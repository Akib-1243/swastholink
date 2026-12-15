import type { AccountIdentity } from "@swastholink/contracts"
import { apiClient } from "@/lib/api/client"
import type { RoleChange } from "../types/user-management"

export function changeRole(
  user: AccountIdentity,
  { operation, role }: RoleChange
) {
  return apiClient.platform.governance.changeRole(user.id, operation, role)
}
