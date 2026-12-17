import {
  Alert,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"
import { buttonVariants } from "@swastholink/ui/components/button"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { Badge } from "@swastholink/ui/components/badge"
import { icons } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import Link from "next/link"
import { routes } from "@/config/routes"
import { getMonitoringPlan } from "../api/get-monitoring"
import { measurementTime } from "../utils/monitoring-display"
import { MeasurementCard } from "./measurement-card"

export async function MonitoringPlanDetail({ id }: { readonly id: string }) {
  const outcome = await getMonitoringPlan(id)

  if (outcome.status === "error") {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>This tracking plan could not be loaded</AlertTitle>
        <AlertDescription className="space-y-3">
          <p>Access may be restricted or the service may be unavailable.</p>
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 sm:min-h-8"
            )}
            href={routes.healthTracking.monitoring}
          >
            Try again
          </Link>
        </AlertDescription>
      </Alert>
    )
  }

  const { plan, measurements } = outcome.result

  return (
    <div className="space-y-6">
      <div className="space-y-2">
        <div className="flex flex-wrap items-center gap-2">
          <h2 className="break-words text-xl font-semibold">{plan.name}</h2>
          <Badge variant="secondary">{plan.metricLabel}</Badge>
        </div>
        <p className="text-sm text-muted-foreground">
          {plan.targetValue === null
            ? "No target set."
            : `Target ${plan.targetValue} ${plan.unit} ${plan.targetLabel}.`}
        </p>
        <p className="text-sm text-muted-foreground">
          Started {measurementTime(plan.startedAt)}
        </p>
        {plan.notes ? (
          <p className="text-sm text-muted-foreground">{plan.notes}</p>
        ) : null}
      </div>

      <section aria-labelledby="readings-heading" className="space-y-3">
        <h3 id="readings-heading" className="text-lg font-semibold">
          Readings
        </h3>
        {measurements.length === 0 ? (
          <EmptyState
            icon="activity"
            title="No readings yet"
            description="The values you record against this plan appear here, newest first."
          />
        ) : (
          <ul className="space-y-3">
            {measurements.map((measurement) => (
              <li key={measurement.id}>
                <MeasurementCard
                  measurement={measurement}
                  target={plan.targetValue}
                  targetDirection={plan.targetDirection}
                />
              </li>
            ))}
          </ul>
        )}
      </section>
    </div>
  )
}
