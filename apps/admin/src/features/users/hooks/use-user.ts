import type { AccountIdentity } from "@swastholink/contracts"
import { useCallback } from "react"
import { useRecord } from "@/hooks/use-record"
import { changeAccountStatus } from "../api/change-account-status"
import { closeDuplicate } from "../api/close-duplicate"
import { getUser } from "../api/get-user"
import type { AccountStatusAction } from "../types/user-management"

export function useUser(id: string) {
  const load = useCallback(() => getUser(id), [id])
  const record = useRecord(load)

  return {
    record,
    changeStatus: (user: AccountIdentity, action: AccountStatusAction) =>
      record.update(
        () => changeAccountStatus(user, action),
        "Account updated."
      ),
    closeDuplicate: (duplicateId: string) =>
      record.update(
        () => closeDuplicate(id, duplicateId),
        "Duplicate account closed."
      ),
  }
}
