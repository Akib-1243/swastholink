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
import { measurementTime } from "../utils/monitoring-display"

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
            <h2 className="break-words">{plan.name}</h2>
          </CardTitle>
          <Badge variant="secondary">{plan.metricLabel}</Badge>
          {plan.endedAt ? <Badge variant="outline">Stopped</Badge> : null}
        </div>
        <CardDescription>
          {plan.targetValue === null
            ? "No target set."
            : `Target ${plan.targetValue} ${plan.unit} ${plan.targetLabel}.`}
        </CardDescription>
        <p className="text-sm text-muted-foreground">
          Started {measurementTime(plan.startedAt)}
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
