import type { AccountParticipation } from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import {
  Card,
  CardContent,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"

export function ParticipationCard({
  participation,
}: {
  readonly participation: AccountParticipation
}) {
  return (
    <Card className="rounded-3xl transition ui-feedback duration-300 hover:-translate-y-0.5 hover:shadow-lg hover:shadow-primary/10 motion-reduce:transition-none">
      <CardHeader className="flex flex-row items-center justify-between">
        <CardTitle className="text-base capitalize">
          {participation.kind}
        </CardTitle>
        <Badge variant="secondary" className="capitalize">
          {participation.status}
        </Badge>
      </CardHeader>
      <CardContent className="space-y-1 text-xs">
        <p>Context ID: {participation.id}</p>
        {participation.workspaceId ? (
          <p>Workspace ID: {participation.workspaceId}</p>
        ) : null}
      </CardContent>
    </Card>
  )
}
