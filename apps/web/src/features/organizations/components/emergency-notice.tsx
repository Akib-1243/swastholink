import { Card, CardContent } from "@swastholink/ui/components/card"
import { icons } from "@swastholink/ui/icons"

/** Sends anyone in an emergency to 999 before they browse. */
export function EmergencyNotice() {
  const Icon = icons.emergency
  return (
    <Card>
      <CardContent className="flex gap-4">
        <Icon className="size-6 shrink-0 text-destructive" aria-hidden="true" />
        <div className="space-y-1">
          <h2 className="text-base font-medium text-foreground">
            Need emergency care now?
          </h2>
          <p className="text-sm text-muted-foreground">
            Call 999. Don't wait to book online.
          </p>
        </div>
      </CardContent>
    </Card>
  )
}
