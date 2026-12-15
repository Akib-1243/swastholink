import type { AccountIdentity } from "@swastholink/contracts"
import type { RoleChange } from "../types/user-management"

export function confirmRoleChange(user: AccountIdentity, change: RoleChange) {
  return window.confirm(
    `Confirm ${change.operation} ${change.role} for ${user.email}?`
  )
}
