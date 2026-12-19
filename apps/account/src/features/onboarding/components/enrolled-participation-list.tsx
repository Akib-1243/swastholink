import type { AccountParticipation } from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"

export function EnrolledParticipationList({
  participations,
}: {
  readonly participations: readonly AccountParticipation[]
}) {
  return (
    <div className="space-y-2">
      {participations.map((item) => (
        <div
          key={`${item.kind}-${item.id}`}
          className="flex items-center justify-between rounded-xl bg-muted/50 px-3.5 py-2.5 text-sm shadow-sm shadow-foreground/5"
        >
          <span className="font-medium capitalize">{item.kind}</span>
          <Badge variant="secondary" className="capitalize">
            {item.status}
          </Badge>
        </div>
      ))}
    </div>
  )
}
