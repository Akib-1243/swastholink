import type { HealthMeasurement } from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import {
  Card,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { icons } from "@swastholink/ui/icons"
import {
  measurementTargetLabel,
  measurementTime,
  monitoringMetricLabel,
} from "../utils/monitoring-display"

const ActivityIcon = icons.activity

export function MeasurementCard({
  measurement,
  target,
  targetDirection,
}: {
  readonly measurement: HealthMeasurement
  readonly target?: number | null
  readonly targetDirection?: string
}) {
  const position = measurementTargetLabel(measurement.value, target ?? null, targetDirection ?? "within")
  return (
    <Card size="sm" className="border-border/70 bg-card/90 shadow-sm">
      <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4">
        <span className="flex size-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
          <ActivityIcon className="size-5" aria-hidden="true" />
        </span>
        <div className="min-w-0 space-y-3">
          <div className="flex flex-wrap items-center gap-2">
            <CardTitle>
              <h3 className="break-words text-xl font-semibold tabular-nums">
                {measurement.value}
                {measurement.valueSecond === null
                  ? ""
                  : `/${measurement.valueSecond}`}{" "}
                {measurement.unitCode}
              </h3>
            </CardTitle>
            <Badge variant="secondary">
              {monitoringMetricLabel(measurement.metricCode)}
            </Badge>
            <Badge variant={position === "On target" ? "default" : "outline"}>
              {position}
            </Badge>
          </div>
          <CardDescription>
            {measurementTime(measurement.measuredAt)}
          </CardDescription>
        </div>
      </CardHeader>
    </Card>
  )
}
