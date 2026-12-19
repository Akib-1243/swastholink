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
  CardContent,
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
import { getPatientRecords } from "../api/get-patient-records"
import {
  buildHealthRecordsHref,
  formatRecordTimestamp,
  formatSourceSummary,
  recordKindLabels,
  recordStatusDisplay,
} from "../utils/record-display"

const FileIcon = icons["file-text"]

export async function PatientRecordList({
  recordKind,
  page,
}: {
  readonly recordKind?: ClinicalRecordKind
  readonly page: number
}) {
  const outcome = await getPatientRecords({ recordKind, page })

  if (outcome.status === "error") {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>Your health records could not be loaded</AlertTitle>
        <AlertDescription className="space-y-3">
          <p>Access may be restricted or the service may be unavailable.</p>
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 sm:min-h-8"
            )}
            href={buildHealthRecordsHref({ recordKind, page })}
          >
            Try again
          </Link>
        </AlertDescription>
      </Alert>
    )
  }

  const { data, meta } = outcome.result

  if (data.length === 0) {
    if (page > 1 && meta.total > 0) {
      return (
        <EmptyState
          icon="file-text"
          title="No records on this page"
          description="There are no records at this page number."
          action={
            <Link
              className={cn(
                buttonVariants({ variant: "outline", size: "sm" }),
                "min-h-11 sm:min-h-8"
              )}
              href={buildHealthRecordsHref({ recordKind })}
            >
              Return to first page
            </Link>
          }
        />
      )
    }

    if (recordKind) {
      return (
        <EmptyState
          icon="file-text"
          title="No matching health records"
          description={`You have no ${recordKindLabels[recordKind].toLowerCase()} records yet.`}
          action={
            <Link
              className={cn(
                buttonVariants({ variant: "outline", size: "sm" }),
                "min-h-11 sm:min-h-8"
              )}
              href={routes.health.records}
            >
              Show all records
            </Link>
          }
        />
      )
    }

    return (
      <EmptyState
        icon="file-text"
        title="No health records yet"
        description="Records added by your care team or imported with your consent will appear here."
      />
    )
  }

  const totalPages = Math.max(1, Math.ceil(meta.total / meta.perPage))
  const rangeStart = (meta.page - 1) * meta.perPage + 1
  const rangeEnd = rangeStart + data.length - 1
  const recordWord = meta.total === 1 ? "record" : "records"
  const PreviousIcon = icons["chevron-left"]
  const NextIcon = icons["chevron-right"]

  return (
    <div className="space-y-4">
      <p className="text-sm text-muted-foreground">
        Showing {rangeStart}–{rangeEnd} of {meta.total} {recordWord}
      </p>

      <ul className="space-y-3">
        {data.map((record) => {
          const statusInfo = recordStatusDisplay[record.status]
          const isError = record.status === "entered_in_error"
          const isAmended = record.status === "amended"

          return (
            <li key={record.id}>
              <Card
                className={cn(
                  "border border-border/70 bg-card/90 shadow-sm transition-shadow duration-200 hover:shadow-md motion-reduce:transition-none",
                  isError && "border-destructive/50"
                )}
              >
                <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4 sm:grid-cols-[auto_minmax(0,1fr)_auto]">
                  <span className="mt-0.5 flex size-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                    <FileIcon className="size-5" aria-hidden="true" />
                  </span>
                  <div className="min-w-0 space-y-3">
                    <div className="flex flex-wrap items-center gap-2">
                      <CardTitle>
                        <h2
                          className={cn(
                            "break-words text-lg font-semibold leading-snug",
                            isError && "line-through"
                          )}
                        >
                          {recordKindLabels[record.recordKind]}
                        </h2>
                      </CardTitle>
                      <Badge variant={statusInfo.badgeVariant}>
                        {statusInfo.label}
                      </Badge>
                    </div>
                    <p className="text-sm break-words text-muted-foreground">
                      {formatRecordTimestamp(record.eventAt)} ·{" "}
                      {formatSourceSummary(record)}
                    </p>
                  </div>
                  <Link
                    href={routes.health.record(record.id)}
                    className={cn(
                      buttonVariants({ variant: "outline", size: "sm" }),
                      "col-span-2 min-h-11 w-full sm:col-span-1 sm:min-h-8 sm:w-auto"
                    )}
                  >
                    View record
                  </Link>
                </CardHeader>

                {(isError || isAmended || record.version > 1) && (
                  <CardContent className="space-y-2 border-t border-border/70 pt-4 text-sm text-muted-foreground">
                    {isError ? (
                      <p className="text-destructive">
                        Entered in error — kept for history only.
                      </p>
                    ) : null}
                    {isAmended ? (
                      <p>
                        This record has been corrected (version {record.version}
                        ).
                      </p>
                    ) : null}
                    {!isError && !isAmended && record.version > 1 ? (
                      <p>Version {record.version}</p>
                    ) : null}
                  </CardContent>
                )}
              </Card>
            </li>
          )
        })}
      </ul>

      {totalPages > 1 ? (
        <Pagination>
          <PaginationContent>
            {meta.page > 1 ? (
              <PaginationItem>
                <Link
                  href={buildHealthRecordsHref({
                    recordKind,
                    page: meta.page - 1,
                  })}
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
                  href={buildHealthRecordsHref({
                    recordKind,
                    page: meta.page + 1,
                  })}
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
