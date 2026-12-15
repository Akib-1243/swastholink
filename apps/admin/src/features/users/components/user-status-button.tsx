import type { AccountIdentity } from "@swastholink/contracts"
import { Button } from "@swastholink/ui/components/button"
import type { AccountStatusAction } from "../types/user-management"

export function UserStatusButton({
  user,
  disabled,
  onConfirm,
}: {
  readonly user: AccountIdentity
  readonly disabled: boolean
  readonly onConfirm: (action: AccountStatusAction) => void
}) {
  const action = user.status === "active" ? "suspend" : "restore"

  return (
    <Button
      variant="outline"
      disabled={disabled}
      onClick={() => {
        if (window.confirm(`Confirm ${action} for ${user.email}?`))
          onConfirm(action)
      }}
    >
      {action === "suspend" ? "Suspend for review" : "Restore account"}
    </Button>
  )
}
