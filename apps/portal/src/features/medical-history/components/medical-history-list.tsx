import type { ClinicalRecordKind } from "@swastholink/contracts"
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
import {
  Pagination,
  PaginationContent,
  PaginationItem,
} from "@swastholink/ui/components/pagination"
import { icons } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import Link from "next/link"
import { routes } from "@/config/routes"
import { getMedicalHistory } from "../api/get-medical-history"
import {
  formatHistoryDate,
  groupByYear,
  medicalHistoryKindLabels,
} from "../utils/medical-history-display"

function buildHistoryHref(params: {
  recordKind?: ClinicalRecordKind
  page?: number
}): string {
  const search = new URLSearchParams()
  if (params.recordKind) {
    search.set("recordKind", params.recordKind)
  }
  if (params.page && params.page > 1) {
    search.set("page", String(params.page))
  }
  const query = search.toString()
  return query
    ? `${routes.health.medicalHistory}?${query}`
    : routes.health.medicalHistory
}

export async function MedicalHistoryList({
  recordKind,
  page,
}: {
  readonly recordKind?: ClinicalRecordKind
  readonly page: number
}) {
  const outcome = await getMedicalHistory({ recordKind, page })

  if (outcome.status === "error") {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>Your medical history could not be loaded</AlertTitle>
        <AlertDescription className="space-y-3">
          <p>Access may be restricted or the service may be unavailable.</p>
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 sm:min-h-8"
            )}
            href={buildHistoryHref({ recordKind, page })}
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
          description="There are no entries at this page number."
          action={
            <Link
              className={cn(
                buttonVariants({ variant: "outline", size: "sm" }),
                "min-h-11 sm:min-h-8"
              )}
              href={buildHistoryHref({ recordKind })}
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
        title="No medical history yet"
        description="Entries added by your care team or imported with your consent will appear here, grouped by year."
      />
    )
  }

  const totalPages = Math.max(1, Math.ceil(meta.total / meta.perPage))
  const groups = groupByYear(data)
  const PreviousIcon = icons["chevron-left"]
  const NextIcon = icons["chevron-right"]

  return (
    <div className="space-y-6">
      {groups.map((group) => (
        <section key={group.year} className="space-y-3">
          <h2 className="text-lg font-medium">{group.year}</h2>
          <ul className="space-y-2">
            {group.records.map((record) => (
              <li key={record.id}>
                <Card size="sm">
                  <CardHeader>
                    <div className="flex flex-wrap items-center gap-2">
                      <CardTitle>
                        <h3 className="break-words">
                          {medicalHistoryKindLabels[record.recordKind]}
                        </h3>
                      </CardTitle>
                      {record.status === "entered_in_error" ? (
                        <Badge variant="destructive">Entered in error</Badge>
                      ) : null}
                      {record.status === "amended" ? (
                        <Badge variant="warning">Corrected</Badge>
                      ) : null}
                    </div>
                    <CardDescription>
                      {formatHistoryDate(record.eventAt)}
                      {record.workspace.name
                        ? ` · ${record.workspace.name}`
                        : ""}
                    </CardDescription>
                    <Link
                      href={routes.health.record(record.id)}
                      className={cn(
                        buttonVariants({ variant: "outline", size: "sm" }),
                        "min-h-11 w-full sm:min-h-8 sm:w-auto"
                      )}
                    >
                      View record
                    </Link>
                  </CardHeader>
                </Card>
              </li>
            ))}
          </ul>
        </section>
      ))}

      {totalPages > 1 ? (
        <Pagination>
          <PaginationContent>
            {meta.page > 1 ? (
              <PaginationItem>
                <Link
                  href={buildHistoryHref({ recordKind, page: meta.page - 1 })}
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
                  href={buildHistoryHref({ recordKind, page: meta.page + 1 })}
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
