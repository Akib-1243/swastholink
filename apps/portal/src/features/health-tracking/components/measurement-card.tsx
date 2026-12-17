import type { HealthMeasurement } from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import {
  Card,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { measurementTargetLabel, measurementTime } from "../utils/monitoring-display"

export function MeasurementCard({
  measurement,
  target,
  targetDirection,
}: {
  readonly measurement: HealthMeasurement
  readonly target?: number | null
  readonly targetDirection?: string
}) {
  const position = measurementTargetLabel(
    measurement.value,
    target ?? null,
    targetDirection ?? "within"
  )

  return (
    <Card size="sm">
      <CardHeader>
        <div className="flex flex-wrap items-center gap-2">
          <CardTitle>
            <h3 className="break-words">
              {measurement.value} {measurement.unit}
            </h3>
          </CardTitle>
          <Badge variant="secondary">{measurement.metricLabel}</Badge>
          <Badge variant={position === "On target" ? "default" : "outline"}>
            {position}
          </Badge>
        </div>
        <CardDescription>{measurementTime(measurement.measuredAt)}</CardDescription>
        {measurement.notes ? (
          <p className="text-sm text-muted-foreground">{measurement.notes}</p>
        ) : null}
      </CardHeader>
    </Card>
  )
}
