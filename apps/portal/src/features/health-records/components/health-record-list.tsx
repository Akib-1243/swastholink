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
import Link from "next/link"
import { routes } from "@/config/routes"
import { getHealthRecords } from "../api/get-health-records"
import type { HealthRecordKind } from "../schemas/health-record-list"

function formatDate(value: string) {
  const date = new Date(value)
  return Number.isNaN(date.getTime())
    ? "Date unavailable"
    : new Intl.DateTimeFormat("en-GB", {
        day: "numeric",
        month: "short",
        year: "numeric",
      }).format(date)
}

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
            href={basePath}
          >
            Try again
          </Link>
        </AlertDescription>
      </Alert>
    )
  }

  if (result.data.length === 0) {
    return (
      <EmptyState
        icon={kind === "diagnosis" ? "activity" : "shield"}
        title={`No ${kind === "diagnosis" ? "diagnoses" : "allergies"} recorded`}
        description={`No ${kind === "diagnosis" ? "diagnoses" : "allergies"} are recorded on this page.`}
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

          return (
            <li key={item.id}>
              <Card size="sm">
                <CardHeader>
                  <CardTitle>{title}</CardTitle>
                  <CardDescription>
                    {formatDate(item.record.eventAt)} - Source: {source}
                  </CardDescription>
                  <Badge
                    variant={
                      item.clinicalStatus === "active"
                        ? "destructive"
                        : "secondary"
                    }
                  >
                    {item.clinicalStatus}
                  </Badge>
                </CardHeader>
              </Card>
            </li>
          )
        })}
      </ul>
      {(page > 1 || result.hasNext) && (
        <nav aria-label={`${kind === "diagnosis" ? "Diagnosis" : "Allergy"} pages`} className="flex gap-3">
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
