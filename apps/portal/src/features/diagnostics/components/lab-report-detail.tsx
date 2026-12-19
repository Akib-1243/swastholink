import {
  Alert,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"
import { buttonVariants } from "@swastholink/ui/components/button"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { icons } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import Link from "next/link"
import { routes } from "@/config/routes"
import { getLabReport } from "../api/get-lab-report"
import { LabReportDetails } from "./lab-report-details"

export async function LabReportDetail({
  reportId,
}: {
  readonly reportId: string
}) {
  const result = await getLabReport(reportId)
  const BackIcon = icons["arrow-left"]

  if (result.status === "not_found") {
    return (
      <EmptyState
        icon="flask"
        title="Lab report not found"
        description="This lab report could not be found in your records."
        action={
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11"
            )}
            href={routes.health.labReports}
          >
            Back to lab reports
          </Link>
        }
      />
    )
  }

  if (result.status === "error") {
    return (
      <div className="space-y-4">
        <Alert variant="destructive">
          <icons.alert aria-hidden="true" />
          <AlertTitle>Lab report could not be loaded</AlertTitle>
          <AlertDescription className="space-y-3">
            <p>Access may be restricted or the service may be unavailable.</p>
            <Link
              className={cn(
                buttonVariants({ variant: "outline", size: "sm" }),
                "min-h-11"
              )}
              href={routes.health.labReport(reportId)}
            >
              Try again
            </Link>
          </AlertDescription>
        </Alert>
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
      </div>
    )
  }

  return <LabReportDetails report={result.report} />
}
