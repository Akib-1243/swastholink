import type { PatientAccessGrant } from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"

/** One access the patient granted to another party. */
export function AccessGrantCard({
  grant,
}: {
  readonly grant: PatientAccessGrant
}) {
  const recipient =
    grant.recipient.name ?? grant.recipient.id ?? "Unknown recipient"

  return (
    <Card className="rounded-3xl transition ui-feedback duration-300 hover:-translate-y-0.5 hover:shadow-lg hover:shadow-primary/10 motion-reduce:transition-none">
      <CardHeader className="flex flex-row items-start justify-between gap-2">
        <div>
          <CardTitle className="text-base">{recipient}</CardTitle>
          <CardDescription className="capitalize">
            {grant.purpose} · {grant.recipient.kind}
          </CardDescription>
        </div>
        <Badge variant="secondary" className="capitalize">
          {grant.status}
        </Badge>
      </CardHeader>
      <CardContent className="space-y-3 text-sm">
        <p className="text-muted-foreground">
          {grant.validUntil
            ? `Valid until ${grant.validUntil.slice(0, 10)}`
            : "No end date recorded"}
        </p>
        {grant.scopes.length === 0 ? (
          <p className="text-muted-foreground">No records were named.</p>
        ) : (
          <ul className="space-y-1">
            {grant.scopes.map((scope) => (
              <li key={scope.recordId ?? scope.recordKind ?? "scope"}>
                <span className="capitalize">{scope.action}</span>
                {scope.recordKind ? ` ${scope.recordKind}` : ""}
                {scope.recordId ? ` (${scope.recordId.slice(0, 8)})` : ""}
              </li>
            ))}
          </ul>
        )}
      </CardContent>
    </Card>
  )
}
