import type { ReactNode } from "react"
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
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { icons } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import Link from "next/link"
import { routes } from "@/config/routes"
import type { LabReportDetailData } from "../schemas/lab-report-detail"
import { formatReportDate } from "../utils/format-report-date"
import { reportBadge } from "../utils/report-status"
import { LabReportValues } from "./lab-report-values"

function Fact({
  label,
  children,
  wide = false,
}: {
  readonly label: string
  readonly children: ReactNode
  readonly wide?: boolean
}) {
  return (
    <div
      className={cn(
        "min-w-0 space-y-1 rounded-xl border border-border bg-muted/30 p-4",
        wide && "sm:col-span-2"
      )}
    >
      <dt className="text-xs font-medium tracking-wide text-muted-foreground uppercase">
        {label}
      </dt>
      <dd className="font-medium break-words">{children}</dd>
    </div>
  )
}

export function LabReportDetails({
  report,
}: {
  readonly report: LabReportDetailData
}) {
  const badge = reportBadge(report)
  const isError = report.record.status === "entered_in_error"
  const conclusion = report.conclusion?.trim() ? report.conclusion : null
  const BackIcon = icons["arrow-left"]

  return (
    <div className="space-y-4">
      <div>
        <Link
          className={cn(
            buttonVariants({ variant: "ghost", size: "sm" }),
            "min-h-11"
          )}
          href={routes.health.labReports}
        >
          <BackIcon aria-hidden="true" />
          Back to lab reports
        </Link>
      </div>
      {isError ? (
        <Alert variant="destructive">
          <icons.alert aria-hidden="true" />
          <AlertTitle>Report entered in error</AlertTitle>
          <AlertDescription>
            This report is kept for history only and should not be relied on.
          </AlertDescription>
        </Alert>
      ) : null}
      {report.record.status === "amended" ? (
        <Alert variant="warning">
          <icons.alert aria-hidden="true" />
          <AlertTitle>Corrected report</AlertTitle>
          <AlertDescription>
            This report was changed after it was first recorded. The latest
            version is shown.
          </AlertDescription>
        </Alert>
      ) : null}
      {!isError && report.reportStatus === "preliminary" ? (
        <Alert variant="warning">
          <icons.alert aria-hidden="true" />
          <AlertTitle>Preliminary report</AlertTitle>
          <AlertDescription>
            These results are not final and may change.
          </AlertDescription>
        </Alert>
      ) : null}
      <Card>
        <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4">
          <span className="mt-0.5 flex size-12 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary">
            <icons.flask className="size-6" aria-hidden="true" />
          </span>
          <div className="min-w-0 space-y-1.5">
            <div className="flex flex-wrap items-start justify-between gap-2">
              <CardTitle>
                <h2 className="text-xl leading-snug font-semibold break-words">
                  {report.title}
                </h2>
              </CardTitle>
              <Badge variant={badge.variant}>{badge.label}</Badge>
            </div>
            <CardDescription>Lab report</CardDescription>
          </div>
        </CardHeader>
        <CardContent>
          <dl className="grid gap-3 sm:grid-cols-2">
            <Fact label="Status">{badge.label}</Fact>
            <Fact label="Report date">{formatReportDate(report.issuedAt)}</Fact>
            <Fact label="Conclusion" wide>
              {conclusion ?? "Not available"}
            </Fact>
          </dl>
        </CardContent>
      </Card>
      <LabReportValues
        observationIds={report.observationIds}
        results={report.results}
      />
    </div>
  )
}
