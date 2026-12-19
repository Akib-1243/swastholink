import {
  Alert,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"
import { Badge } from "@swastholink/ui/components/badge"
import { buttonVariants } from "@swastholink/ui/components/button"
import {
  Card,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { icons } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import Link from "next/link"
import { routes } from "@/config/routes"
import { getHealthRecords } from "../api/get-health-records"
import type { HealthRecordKind } from "../schemas/health-record-list"
import {
  formatRecordTimestamp,
  recordStatusDisplay,
} from "../utils/record-display"

const clinicalStatusLabels = {
  active: "Active",
  inactive: "Inactive",
  resolved: "Resolved",
} as const

export async function HealthRecordList({
  kind,
  page,
}: {
  readonly kind: HealthRecordKind
  readonly page: number
}) {
  const result = await getHealthRecords(kind, page).catch(() => null)
  const basePath =
    kind === "diagnosis" ? routes.health.diagnoses : routes.health.allergies

  if (result === null) {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>
          {kind === "diagnosis" ? "Diagnoses" : "Allergies"} could not be loaded
        </AlertTitle>
        <AlertDescription className="space-y-3">
          <p>Access may be restricted or the service may be unavailable.</p>
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11"
            )}
            href={page > 1 ? `${basePath}?page=${page}` : basePath}
          >
            Try again
          </Link>
        </AlertDescription>
      </Alert>
    )
  }

  if (result.data.length === 0 && page > 1) {
    return (
      <EmptyState
        icon={kind === "diagnosis" ? "activity" : "shield"}
        title="Nothing on this page"
        description="There are no entries at this page number."
        action={
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11"
            )}
            href={basePath}
          >
            Return to first page
          </Link>
        }
      />
    )
  }

  if (result.data.length === 0) {
    return (
      <EmptyState
        icon={kind === "diagnosis" ? "activity" : "shield"}
        title={`No ${kind === "diagnosis" ? "diagnoses" : "allergies"} recorded`}
        description={`No ${kind === "diagnosis" ? "diagnoses" : "allergies"} have been recorded for you here. This does not mean that you have none.`}
      />
    )
  }

  return (
    <div className="space-y-4">
      <ul className="space-y-3">
        {result.data.map((item) => {
          const title =
            kind === "diagnosis"
              ? "display" in item
                ? item.display
                : "Diagnosis"
              : "substance" in item
                ? item.substance
                : "Allergy"
          const source =
            item.record.source?.system ??
            (item.record.sourceKind === "external_system"
              ? "External system"
              : "Clinician")

          const recordStatus = recordStatusDisplay[item.record.status]
          const isError = item.record.status === "entered_in_error"
          const Icon = icons[kind === "diagnosis" ? "activity" : "shield"]

          return (
            <li key={item.id}>
              <Card className="ui-feedback">
                <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4">
                  <span className="mt-0.5 flex size-11 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary">
                    <Icon className="size-5" aria-hidden="true" />
                  </span>
                  <div className="min-w-0 flex-1 space-y-2">
                    <CardTitle>
                      <h2
                        className={cn(
                          "text-base leading-snug font-semibold break-words",
                          isError && "line-through"
                        )}
                      >
                        {title}
                      </h2>
                    </CardTitle>
                    <CardDescription className="flex flex-wrap items-center gap-x-2 gap-y-1">
                      <span>
                        {formatRecordTimestamp(item.record.eventAt)}
                      </span>
                      <span aria-hidden="true">·</span>
                      <span>Source: {source}</span>
                    </CardDescription>
                    <div className="flex flex-wrap gap-2">
                      {isError ? null : (
                        <Badge
                          variant={
                            item.clinicalStatus === "active"
                              ? "info"
                              : "outline"
                          }
                        >
                          {clinicalStatusLabels[item.clinicalStatus]}
                        </Badge>
                      )}
                      {item.record.status === "final" ? null : (
                        <Badge variant={recordStatus.badgeVariant}>
                          {recordStatus.label}
                        </Badge>
                      )}
                    </div>
                    {isError ? (
                      <p className="text-sm text-destructive">
                        Kept for history only. Do not rely on this entry.
                      </p>
                    ) : null}
                  </div>
                </CardHeader>
              </Card>
            </li>
          )
        })}
      </ul>
      {(page > 1 || result.hasNext) && (
        <nav
          aria-label={`${kind === "diagnosis" ? "Diagnosis" : "Allergy"} pages`}
          className="flex items-center justify-between gap-3 rounded-xl border border-border bg-muted/20 px-4 py-3"
        >
          {page > 1 ? (
            <Link
              className={cn(
                buttonVariants({ variant: "outline", size: "sm" }),
                "min-h-11"
              )}
              href={`${basePath}?page=${page - 1}`}
            >
              Previous
            </Link>
          ) : (
            <span />
          )}
          <span className="text-sm text-muted-foreground tabular-nums">
            Page {page}
          </span>
          {result.hasNext ? (
            <Link
              className={cn(
                buttonVariants({ variant: "outline", size: "sm" }),
                "min-h-11"
              )}
              href={`${basePath}?page=${page + 1}`}
            >
              Next
            </Link>
          ) : (
            <span />
          )}
        </nav>
      )}
    </div>
  )
}
