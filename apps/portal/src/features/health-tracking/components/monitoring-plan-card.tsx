import type { HealthMonitoringPlan } from "@swastholink/contracts"
import { Badge } from "@swastholink/ui/components/badge"
import {
  Card,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { buttonVariants } from "@swastholink/ui/components/button"
import { icons } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import Link from "next/link"
import { routes } from "@/config/routes"
import {
  measurementDate,
  monitoringMetricLabel,
  monitoringTargetRange,
} from "../utils/monitoring-display"

const ActivityIcon = icons.activity

export function MonitoringPlanCard({
  plan,
}: {
  readonly plan: HealthMonitoringPlan
}) {
  return (
    <Card
      size="sm"
      className="border-border/70 bg-card/90 shadow-sm transition-shadow duration-200 hover:shadow-md motion-reduce:transition-none"
    >
      <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4">
        <span className="flex size-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
          <ActivityIcon className="size-5" aria-hidden="true" />
        </span>
        <div className="min-w-0 space-y-3">
          <div className="flex flex-wrap items-center gap-2">
            <CardTitle>
              <h2 className="break-words text-lg font-semibold leading-snug">
                {monitoringMetricLabel(plan.metricCode)}
              </h2>
            </CardTitle>
            <Badge variant="secondary">{plan.frequencyText}</Badge>
            {plan.status === "ended" ? (
              <Badge variant="outline">Stopped</Badge>
            ) : null}
          </div>
          <CardDescription>
            {monitoringTargetRange(plan.targetLow, plan.targetHigh, plan.unitCode)}
          </CardDescription>
          <p className="text-sm text-muted-foreground">
            Started {measurementDate(plan.startsOn)}
          </p>
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 w-full sm:min-h-8 sm:w-auto"
            )}
            href={routes.healthTracking.monitoringMetric(plan.id)}
          >
            View readings
          </Link>
        </div>
      </CardHeader>
    </Card>
  )
}
