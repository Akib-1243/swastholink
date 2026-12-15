import { Label } from "@swastholink/ui/components/label"
import type { ReactNode } from "react"

/** A label, its control, and an optional hint and server error. */
export function FormField({
  id,
  label,
  hint,
  error,
  labelAction,
  children,
}: {
  readonly id: string
  readonly label: string
  readonly hint?: string
  readonly error?: string
  readonly labelAction?: ReactNode
  readonly children: ReactNode
}) {
  return (
    <div className="space-y-2">
      {labelAction ? (
        <div className="flex items-center justify-between">
          <Label htmlFor={id}>{label}</Label>
          {labelAction}
        </div>
      ) : (
        <Label htmlFor={id}>{label}</Label>
      )}
      {children}
      {hint ? <p className="text-xs text-muted-foreground">{hint}</p> : null}
      {error ? <p className="text-xs text-destructive">{error}</p> : null}
    </div>
  )
}
