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
            className={buttonVariants({ variant: "outline", size: "sm" })}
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
            className={buttonVariants({ variant: "outline", size: "sm" })}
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

          return (
            <li key={item.id}>
              <Card size="sm">
                <CardHeader>
                  <CardTitle>
                    <h2
                      className={cn("break-words", isError && "line-through")}
                    >
                      {title}
                    </h2>
                  </CardTitle>
                  <CardDescription>
                    {formatRecordTimestamp(item.record.eventAt)} · Source:{" "}
                    {source}
                  </CardDescription>
                  <div className="flex flex-wrap gap-2">
                    {isError ? null : (
                      <Badge
                        variant={
                          item.clinicalStatus === "active" ? "info" : "outline"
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
                    <p className="text-xs text-destructive">
                      Kept for history only. Do not rely on this entry.
                    </p>
                  ) : null}
                </CardHeader>
              </Card>
            </li>
          )
        })}
      </ul>
      {(page > 1 || result.hasNext) && (
        <nav
          aria-label={`${kind === "diagnosis" ? "Diagnosis" : "Allergy"} pages`}
          className="flex gap-3"
        >
          {page > 1 && (
            <Link
              className={buttonVariants({ variant: "outline", size: "sm" })}
              href={`${basePath}?page=${page - 1}`}
            >
              Previous
            </Link>
          )}
          {result.hasNext && (
            <Link
              className={buttonVariants({ variant: "outline", size: "sm" })}
              href={`${basePath}?page=${page + 1}`}
            >
              Next
            </Link>
          )}
        </nav>
      )}
    </div>
  )
}
