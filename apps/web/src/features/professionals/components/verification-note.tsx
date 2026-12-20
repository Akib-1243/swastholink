import { Card, CardContent } from "@swastholink/ui/components/card"
import { icons } from "@swastholink/ui/icons"
import { verificationNote } from "../utils/profession-copy"

/** Says how listings are checked, so the verified badge means something. */
export function VerificationNote() {
  const Icon = icons["shield-check"]
  return (
    <Card>
      <CardContent className="flex gap-4">
        <Icon className="size-6 shrink-0 text-primary" aria-hidden="true" />
        <div className="space-y-1">
          <h2 className="text-base font-medium text-foreground">
            {verificationNote.title}
          </h2>
          <p className="text-sm text-muted-foreground">
            {verificationNote.description}
          </p>
        </div>
      </CardContent>
    </Card>
  )
}
