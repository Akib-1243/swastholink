import { Button } from "@swastholink/ui/components/button"
import type { StatusAction } from "../types/organization-management"

/** Suspends an active organization or workspace, or restores a suspended one. */
export function StatusChangeButton({
  name,
  status,
  subject,
  disabled,
  onConfirm,
}: {
  readonly name: string
  readonly status: string
  readonly subject: "organization" | "workspace"
  readonly disabled: boolean
  readonly onConfirm: (action: StatusAction) => void
}) {
  if (status !== "active" && status !== "suspended") return null
  const action = status === "active" ? "suspend" : "restore"

  return (
    <Button
      variant="outline"
      disabled={disabled}
      aria-label={`${action === "suspend" ? "Suspend" : "Restore"} ${subject} ${name}`}
      onClick={() => {
        if (window.confirm(`Confirm ${action} for ${name}?`)) onConfirm(action)
      }}
    >
      {action === "suspend" ? "Suspend" : "Restore"}
    </Button>
  )
}
