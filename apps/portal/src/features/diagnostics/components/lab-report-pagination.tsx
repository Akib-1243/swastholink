import { buttonVariants } from "@swastholink/ui/components/button"
import { icons } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import Link from "next/link"
import { routes } from "@/config/routes"

export function LabReportPagination({
  page,
  hasNext,
}: {
  readonly page: number
  readonly hasNext: boolean
}) {
  if (page <= 1 && !hasNext) return null
  const PreviousIcon = icons["chevron-left"]
  const NextIcon = icons["chevron-right"]

  return (
    <nav
      aria-label="Lab report pages"
      className="flex flex-wrap items-center gap-3 text-sm"
    >
      {page > 1 && (
        <Link
          className={cn(
            buttonVariants({ variant: "outline", size: "sm" }),
            "min-h-11"
          )}
          href={`${routes.health.labReports}?page=${page - 1}`}
        >
          <PreviousIcon aria-hidden="true" />
          Previous
        </Link>
      )}
      <span className="text-muted-foreground">Page {page}</span>
      {hasNext && (
        <Link
          className={cn(
            buttonVariants({ variant: "outline", size: "sm" }),
            "min-h-11"
          )}
          href={`${routes.health.labReports}?page=${page + 1}`}
        >
          Next
          <NextIcon aria-hidden="true" />
        </Link>
      )}
    </nav>
  )
}
