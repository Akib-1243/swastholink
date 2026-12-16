import {
  Alert,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"
import { Badge } from "@swastholink/ui/components/badge"
import { buttonVariants } from "@swastholink/ui/components/button"
import {
  Card,
  CardAction,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { icons } from "@swastholink/ui/icons"
import Link from "next/link"
import { routes } from "@/config/routes"
import type { LabReportDetailData } from "../schemas/lab-report-detail"
import { formatReportDate } from "../utils/format-report-date"
import {
  reportStatusBadgeVariants,
  reportStatusLabels,
} from "../utils/report-status"
import { LabReportValues } from "./lab-report-values"

export function LabReportDetails({
  report,
}: {
  readonly report: LabReportDetailData
}) {
  const statusLabel = reportStatusLabels[report.reportStatus]
  const conclusion = report.conclusion?.trim() ? report.conclusion : null
  const BackIcon = icons["arrow-left"]

  return (
    <div className="space-y-4">
      <div>
        <Link
          className={buttonVariants({ variant: "outline", size: "sm" })}
          href={routes.health.labReports}
        >
          <BackIcon aria-hidden="true" />
          Back to lab reports
        </Link>
      </div>
      {report.reportStatus === "preliminary" ? (
        <Alert variant="warning">
          <icons.alert aria-hidden="true" />
          <AlertTitle>Preliminary report</AlertTitle>
          <AlertDescription>
            These results are not final and may change.
          </AlertDescription>
        </Alert>
      ) : null}
      <Card>
        <CardHeader>
          <CardTitle>
            <h2 className="break-words">{report.title}</h2>
          </CardTitle>
          <CardDescription>Lab report</CardDescription>
          <CardAction>
            <Badge variant={reportStatusBadgeVariants[report.reportStatus]}>
              {statusLabel}
            </Badge>
          </CardAction>
        </CardHeader>
        <CardContent>
          <dl className="grid gap-x-6 gap-y-4 sm:grid-cols-2">
            <div className="min-w-0 space-y-1">
              <dt className="text-sm text-muted-foreground">Status</dt>
              <dd className="font-medium">{statusLabel}</dd>
            </div>
            <div className="min-w-0 space-y-1">
              <dt className="text-sm text-muted-foreground">Report date</dt>
              <dd className="font-medium">
                {formatReportDate(report.issuedAt)}
              </dd>
            </div>
            <div className="min-w-0 space-y-1 sm:col-span-2">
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
