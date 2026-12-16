import {
  Alert,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"
import { buttonVariants } from "@swastholink/ui/components/button"
import { icons } from "@swastholink/ui/icons"
import Link from "next/link"
import { routes } from "@/config/routes"
import { getLabReport } from "../api/get-lab-report"
import { LabReportDetails } from "./lab-report-details"

export async function LabReportDetail({
  reportId,
}: {
  readonly reportId: string
}) {
  const report = await getLabReport(reportId).catch(() => null)
  const BackIcon = icons["arrow-left"]

  if (report === null) {
    return (
      <div className="space-y-4">
        <Alert variant="destructive">
          <icons.alert aria-hidden="true" />
          <AlertTitle>Lab report could not be loaded</AlertTitle>
          <AlertDescription className="space-y-3">
            <p>It may not exist, or access may be restricted.</p>
            <Link
              className={buttonVariants({ variant: "outline", size: "sm" })}
              href={routes.health.labReport(reportId)}
            >
              Try again
            </Link>
          </AlertDescription>
        </Alert>
        <div>
          <Link
            className={buttonVariants({ variant: "outline", size: "sm" })}
            href={routes.health.labReports}
          >
            <BackIcon aria-hidden="true" />
            Back to lab reports
          </Link>
        </div>
      </div>
    )
  }

  return <LabReportDetails report={report} />
}
