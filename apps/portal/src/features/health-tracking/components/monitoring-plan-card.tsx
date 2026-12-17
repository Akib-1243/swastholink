import type { HealthMonitoringPlan } from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import {
  Card,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import Link from "next/link"
import { routes } from "@/config/routes"
import { measurementDate, monitoringMetricLabel, monitoringTargetRange } from "../utils/monitoring-display"

export function MonitoringPlanCard({
  plan,
}: {
  readonly plan: HealthMonitoringPlan
}) {
  return (
    <Card size="sm">
      <CardHeader>
        <div className="flex flex-wrap items-center gap-2">
          <CardTitle>
            <h2 className="break-words">{monitoringMetricLabel(plan.metricCode)}</h2>
          </CardTitle>
          <Badge variant="secondary">{plan.frequencyText}</Badge>
          {plan.status === "ended" ? <Badge variant="outline">Stopped</Badge> : null}
        </div>
        <CardDescription>
          {monitoringTargetRange(plan.targetLow, plan.targetHigh, plan.unitCode)}
        </CardDescription>
        <p className="text-sm text-muted-foreground">
          Started {measurementDate(plan.startsOn)}
        </p>
        <Link
          className="text-sm font-medium underline underline-offset-4"
          href={routes.healthTracking.monitoringMetric(plan.id)}
        >
          View readings
        </Link>
      </CardHeader>
    </Card>
  )
}
