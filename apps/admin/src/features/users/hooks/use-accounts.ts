import type { AccountIdentity } from "@swastholink/contracts"
import { useDirectory } from "@/hooks/use-directory"
import { changeAccountStatus } from "../api/change-account-status"
import { changeRole } from "../api/change-role"
import { getAccounts } from "../api/get-accounts"
import type { AccountStatusAction, RoleChange } from "../types/user-management"

const UPDATED = "Account updated."

/** Pages of accounts, and the changes an administrator can make from the list. */
export function useAccounts() {
  const directory = useDirectory(getAccounts)

  return {
    directory,
    changeStatus: (user: AccountIdentity, action: AccountStatusAction) =>
      directory.update(() => changeAccountStatus(user, action), UPDATED),
    changeRole: (user: AccountIdentity, change: RoleChange) =>
      directory.update(() => changeRole(user, change), UPDATED),
  }
}
