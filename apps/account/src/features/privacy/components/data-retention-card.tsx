import { Badge } from "@swastholink/ui/components/badge"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import type { DataRetentionRule } from "@swastholink/contracts"

const SCOPE_LABELS: Record<string, string> = {
  clinical_records: "Clinical records",
  account_data: "Account data",
  audit_events: "Audit trail",
  consent_records: "Consent records",
}

/** How long one kind of data is kept. */
export function DataRetentionCard({
  rule,
}: {
  readonly rule: DataRetentionRule
}) {
  const years = Math.round((rule.retentionDays / 365) * 10) / 10

  return (
    <Card>
      <CardHeader className="flex flex-row items-start justify-between gap-2">
        <div>
          <CardTitle className="text-base">
            {SCOPE_LABELS[rule.scope] ?? rule.scope}
          </CardTitle>
          <CardDescription>
            {rule.retentionDays} days
            {years >= 1 ? ` (about ${years} years)` : ""}
          </CardDescription>
        </div>
        {rule.onHold ? (
          <Badge variant="outline">Kept longer by a legal hold</Badge>
        ) : null}
      </CardHeader>
      {rule.legalHolds.length > 0 ? (
        <CardContent className="space-y-1 text-sm text-muted-foreground">
          {rule.legalHolds.map((hold) => (
            <p key={hold.id}>
              {hold.reason} · placed {hold.placedAt?.slice(0, 10) ?? "earlier"}
              {hold.releasedAt ? ` · released ${hold.releasedAt.slice(0, 10)}` : ""}
            </p>
          ))}
        </CardContent>
      ) : null}
    </Card>
  )
}
