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
            buttonVariants({ variant: "outline", size: "sm" }),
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
      <Card className="border border-border/70 bg-card/90 shadow-sm">
        <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4">
          <span className="mt-0.5 flex size-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
            <icons.flask className="size-5" aria-hidden="true" />
          </span>
          <div className="min-w-0 space-y-3">
            <div className="flex flex-wrap items-start justify-between gap-2">
              <CardTitle>
                <h2 className="break-words text-lg font-semibold leading-snug">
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
            <div className="min-w-0 space-y-1 rounded-xl border border-border/70 bg-muted/40 p-4">
              <dt className="text-sm text-muted-foreground">Status</dt>
              <dd className="font-medium">{badge.label}</dd>
            </div>
            <div className="min-w-0 space-y-1 rounded-xl border border-border/70 bg-muted/40 p-4">
              <dt className="text-sm text-muted-foreground">Report date</dt>
              <dd className="font-medium">
                {formatReportDate(report.issuedAt)}
              </dd>
            </div>
            <div className="min-w-0 space-y-1 rounded-xl border border-border/70 bg-muted/40 p-4 sm:col-span-2">
              <dt className="text-sm text-muted-foreground">Conclusion</dt>
              <dd className="font-medium break-words">
                {conclusion ?? "Not available"}
              </dd>
            </div>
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
