import { Badge } from "@swastholink/ui/components/badge"
import { buttonVariants } from "@swastholink/ui/components/button"
import {
  Card,
  CardDescription,
  CardFooter,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { icons } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import Link from "next/link"
import { routes } from "@/config/routes"
import type { LabReportListItem } from "../schemas/lab-report-list"
import { formatReportDate } from "../utils/format-report-date"
import { reportBadge } from "../utils/report-status"

export function LabReportCard({
  report,
}: {
  readonly report: LabReportListItem
}) {
  const badge = reportBadge(report)

  return (
    <li>
      <Card
        size="sm"
        className="border border-border/70 bg-card/90 shadow-sm transition-shadow duration-200 hover:shadow-md motion-reduce:transition-none"
      >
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
              <div className="flex flex-wrap gap-2">
                {report.record.status === "amended" ? (
                  <Badge variant="warning">Corrected</Badge>
                ) : null}
                <Badge variant={badge.variant}>{badge.label}</Badge>
              </div>
            </div>
            <CardDescription>
              Report date: {formatReportDate(report.issuedAt)}
            </CardDescription>
          </div>
        </CardHeader>
        <CardFooter>
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 w-full sm:w-auto"
            )}
            href={routes.health.labReport(report.id)}
          >
            View report
          </Link>
        </CardFooter>
      </Card>
    </li>
  )
}
