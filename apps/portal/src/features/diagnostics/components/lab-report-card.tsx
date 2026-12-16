import { Badge } from "@swastholink/ui/components/badge"
import { buttonVariants } from "@swastholink/ui/components/button"
import {
  Card,
  CardAction,
  CardDescription,
  CardFooter,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import Link from "next/link"
import { routes } from "@/config/routes"
import type { LabReportListItem } from "../schemas/lab-report-list"
import { formatReportDate } from "../utils/format-report-date"
import {
  reportStatusBadgeVariants,
  reportStatusLabels,
} from "../utils/report-status"

export function LabReportCard({
  report,
}: {
  readonly report: LabReportListItem
}) {
  return (
    <li>
      <Card size="sm">
        <CardHeader>
          <CardTitle>
            <h2 className="break-words">{report.title}</h2>
          </CardTitle>
          <CardDescription>
            Report date: {formatReportDate(report.issuedAt)}
          </CardDescription>
          <CardAction>
            <Badge variant={reportStatusBadgeVariants[report.reportStatus]}>
              {reportStatusLabels[report.reportStatus]}
            </Badge>
          </CardAction>
        </CardHeader>
        <CardFooter>
          <Link
            className={buttonVariants({ variant: "outline", size: "sm" })}
            href={routes.health.labReport(report.id)}
          >
            View report
          </Link>
        </CardFooter>
      </Card>
    </li>
  )
}
