import {
  Alert,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"
import { buttonVariants } from "@swastholink/ui/components/button"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import {
  Pagination,
  PaginationContent,
  PaginationItem,
} from "@swastholink/ui/components/pagination"
import { icons } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import Link from "next/link"
import { routes } from "@/config/routes"
import { getMonitoringPlans } from "../api/get-monitoring"
import { MonitoringPlanCard } from "./monitoring-plan-card"

export async function MonitoringPlanList({
  page,
  metricType,
}: {
  readonly page: number
  readonly metricType?: string
}) {
  const outcome = await getMonitoringPlans({ page, metricType })

  if (outcome.status === "error") {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>Your health tracking could not be loaded</AlertTitle>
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

  const { data, meta } = outcome.result

  if (data.length === 0) {
    if (page > 1) {
      return (
        <EmptyState
          icon="activity"
          title="Nothing on this page"
          description="There are no tracking plans at this page number."
          action={
            <Link
              className={cn(
                buttonVariants({ variant: "outline", size: "sm" }),
                "min-h-11 sm:min-h-8"
              )}
              href={routes.healthTracking.monitoring}
            >
              Return to first page
            </Link>
          }
        />
      )
    }

    return (
      <EmptyState
        icon="activity"
        title="Nothing tracked yet"
        description="Plans you start tracking appear here, with the readings you record."
      />
    )
  }

  const totalPages = Math.max(1, Math.ceil(meta.total / meta.perPage))
  const PreviousIcon = icons["chevron-left"]
  const NextIcon = icons["chevron-right"]

  return (
    <div className="space-y-4">
      <ul className="space-y-3">
        {data.map((plan) => (
          <li key={plan.id}>
            <MonitoringPlanCard plan={plan} />
          </li>
        ))}
      </ul>

      {totalPages > 1 ? (
        <Pagination>
          <PaginationContent>
            {meta.page > 1 ? (
              <PaginationItem>
                <Link
                  href={`${routes.healthTracking.monitoring}?page=${meta.page - 1}`}
                  aria-label="Go to previous page"
                  className={cn(
                    buttonVariants({ variant: "outline", size: "sm" }),
                    "min-h-11 sm:min-h-8"
                  )}
                >
                  <PreviousIcon aria-hidden="true" />
                  <span>Previous</span>
                </Link>
              </PaginationItem>
            ) : null}

            <PaginationItem>
              <span className="px-3 text-sm text-muted-foreground">
                Page {meta.page} of {totalPages}
              </span>
            </PaginationItem>

            {meta.page < totalPages ? (
              <PaginationItem>
                <Link
                  href={`${routes.healthTracking.monitoring}?page=${meta.page + 1}`}
                  aria-label="Go to next page"
                  className={cn(
                    buttonVariants({ variant: "outline", size: "sm" }),
                    "min-h-11 sm:min-h-8"
                  )}
                >
                  <span>Next</span>
                  <NextIcon aria-hidden="true" />
                </Link>
              </PaginationItem>
            ) : null}
          </PaginationContent>
        </Pagination>
      ) : null}
    </div>
  )
}
