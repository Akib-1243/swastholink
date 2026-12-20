import type { RetentionRule } from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"

export function DataRetentionCard({ rule }: { readonly rule: RetentionRule }) {
  return (
    <Card>
      <CardHeader>
        <CardTitle className="capitalize">
          {rule.recordKind.replaceAll("_", " ")}
        </CardTitle>
        <CardDescription>
          {rule.jurisdiction} ? Policy {rule.policyVersion}
        </CardDescription>
      </CardHeader>
      <CardContent className="space-y-2">
        <Badge variant="secondary" className="capitalize">
          {rule.status}
        </Badge>
        <p>
          {rule.retentionDays === null
            ? "No fixed retention period"
            : `${rule.retentionDays} days`}
        </p>
        <p>{rule.legalBasis}</p>
      </CardContent>
    </Card>
  )
}
