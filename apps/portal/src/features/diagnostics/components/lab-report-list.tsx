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
import { getLabReports } from "../api/get-lab-reports"
import { LabReportCard } from "./lab-report-card"
import { LabReportPagination } from "./lab-report-pagination"

export async function LabReportList({ page }: { readonly page: number }) {
  const result = await getLabReports(page).catch(() => null)

  if (result === null) {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>Lab reports could not be loaded</AlertTitle>
        <AlertDescription className="space-y-3">
          <p>Access may be restricted or the service may be unavailable.</p>
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11"
            )}
            href={
              page > 1
                ? `${routes.health.labReports}?page=${page}`
                : routes.health.labReports
            }
          >
            Try again
          </Link>
        </AlertDescription>
      </Alert>
    )
  }

  return (
    <div className="space-y-4">
      {result.data.length === 0 ? (
        <EmptyState
          icon="flask"
          title="No lab reports found"
          description={
            page > 1
              ? "No lab reports were found on this page."
              : "No lab reports are available for your account yet."
          }
        />
      ) : (
        <ul className="space-y-3">
          {result.data.map((report) => (
            <LabReportCard key={report.id} report={report} />
          ))}
        </ul>
      )}
      <LabReportPagination page={page} hasNext={result.hasNext} />
    </div>
  )
}
