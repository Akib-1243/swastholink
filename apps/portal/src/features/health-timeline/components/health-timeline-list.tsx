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
import { getHealthTimeline } from "../api/get-health-timeline"
import {
  buildTimelineHref,
  timelineEntryDetail,
  timelineEntryTitle,
  timelineKindLabels,
} from "../utils/timeline-display"

export async function HealthTimelineList({
  recordKind,
  page,
  from,
  to,
}: {
  readonly recordKind?: ClinicalRecordKind
  readonly page: number
  readonly from?: string
  readonly to?: string
}) {
  const outcome = await getHealthTimeline({ recordKind, page, from, to })

  if (outcome.status === "error") {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>Your timeline could not be loaded</AlertTitle>
        <AlertDescription className="space-y-3">
          <p>Access may be restricted or the service may be unavailable.</p>
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 sm:min-h-8"
            )}
            href={buildTimelineHref({ recordKind, page, from, to })}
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
              href={buildTimelineHref({ recordKind, from, to })}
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
        title="Your timeline is empty"
        description="Records added by your care team or imported with your consent will appear here in date order."
      />
    )
  }

  const totalPages = Math.max(1, Math.ceil(meta.total / meta.perPage))
  const rangeStart = (meta.page - 1) * meta.perPage + 1
  const rangeEnd = rangeStart + data.length - 1
  const entryWord = meta.total === 1 ? "entry" : "entries"
  const PreviousIcon = icons["chevron-left"]
  const NextIcon = icons["chevron-right"]

  return (
    <div className="space-y-4">
      <p className="text-sm text-muted-foreground">
        Showing {rangeStart}–{rangeEnd} of {meta.total} {entryWord}
      </p>

      <ol className="space-y-3">
        {data.map((entry) => {
          const detail = timelineEntryDetail(entry)
          const isError = entry.record.status === "entered_in_error"

          return (
            <li key={entry.record.id}>
              <Card
                size="sm"
                className={cn(isError && "border border-destructive/40")}
              >
                <CardHeader>
                  <div className="flex flex-wrap items-center gap-2">
                    <CardTitle>
                      <h2
                        className={cn("break-words", isError && "line-through")}
                      >
                        {timelineEntryTitle(entry)}
                      </h2>
                    </CardTitle>
                    <Badge variant="outline">
                      {timelineKindLabels[entry.record.recordKind]}
                    </Badge>
                    {entry.record.status === "entered_in_error" ? (
                      <Badge variant="destructive">Entered in error</Badge>
                    ) : null}
                    {entry.record.status === "amended" ? (
                      <Badge variant="warning">Corrected</Badge>
                    ) : null}
                  </div>
                  <CardDescription>
                    {new Date(entry.record.eventAt).toLocaleDateString("en-GB", {
                      dateStyle: "medium",
                      timeZone: "Asia/Dhaka",
                    })}
                    {entry.record.workspace.name
                      ? ` · ${entry.record.workspace.name}`
                      : ""}
                  </CardDescription>
                  {detail ? (
                    <p className="text-sm break-words text-muted-foreground">
                      {detail}
                    </p>
                  ) : null}
                </CardHeader>
              </Card>
            </li>
          )
        })}
      </ol>

      {totalPages > 1 ? (
        <Pagination>
          <PaginationContent>
            {meta.page > 1 ? (
              <PaginationItem>
                <Link
                  href={buildTimelineHref({
                    recordKind,
                    page: meta.page - 1,
                    from,
                    to,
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
                  href={buildTimelineHref({
                    recordKind,
                    page: meta.page + 1,
                    from,
                    to,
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
