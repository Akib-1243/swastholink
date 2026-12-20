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

/**
 * Where a reading came from.
 *
 * `HealthMeasurementResource` serves `source`, `deviceLabel` and
 * `recordedByPatient` precisely so a patient can tell a hand-typed number from a
 * device reading, and their own entry from one a clinician wrote down. The card
 * rendered none of the three, so every number looked equally direct.
 */
function measurementProvenance(measurement: HealthMeasurement): string {
  const channel =
    measurement.source === "device"
      ? measurement.deviceLabel === null
        ? "a connected device"
        : measurement.deviceLabel
      : "manual entry"

  return measurement.recordedByPatient
    ? `Recorded by you — ${channel}`
    : `Recorded by a clinician from what you reported — ${channel}`
}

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
    <Card>
      <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4">
        <span className="flex size-11 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary">
          <ActivityIcon className="size-5" aria-hidden="true" />
        </span>
        <div className="min-w-0 space-y-2">
          <div className="flex flex-wrap items-center gap-2">
            <CardTitle>
              <h3 className="text-xl font-semibold break-words tabular-nums">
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
          <p className="text-xs text-muted-foreground">
            {measurementProvenance(measurement)}
          </p>
        </div>
      </CardHeader>
    </Card>
  )
}
