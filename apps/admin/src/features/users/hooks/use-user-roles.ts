import type { AccountIdentity } from "@swastholink/contracts"
import { useCallback } from "react"
import { useRecord } from "@/hooks/use-record"
import { changeRole } from "../api/change-role"
import { getUserRoles } from "../api/get-user-roles"
import type { RoleChange } from "../types/user-management"

export function useUserRoles(user: AccountIdentity) {
  const load = useCallback(() => getUserRoles(user.id), [user.id])
  const record = useRecord(load)

  return {
    record,
    changeRole: (change: RoleChange) =>
      record.update(() => changeRole(user, change), "Roles updated."),
  }
}
