import { buttonVariants } from "@swastholink/ui/components/button"
import { icons } from "@swastholink/ui/icons"
import Link from "next/link"
import { routes } from "@/config/routes"
import { MAX_PAGE } from "../utils/parse-page-number"

export function ConsultationPagination({
  page,
  hasNext,
}: {
  readonly page: number
  readonly hasNext: boolean
}) {
  const PreviousIcon = icons["chevron-left"]
  const NextIcon = icons["chevron-right"]

  return (
    <nav
      aria-label="Consultation pages"
      className="flex items-center gap-3 text-sm"
    >
      {page > 1 && (
        <Link
          className={buttonVariants({ variant: "outline", size: "sm" })}
          href={`${routes.consultations.index}?page=${page - 1}`}
        >
          <PreviousIcon aria-hidden="true" />
          Previous
        </Link>
      )}
      <span className="text-muted-foreground">Page {page}</span>
      {hasNext && page < MAX_PAGE && (
        <Link
          className={buttonVariants({ variant: "outline", size: "sm" })}
          href={`${routes.consultations.index}?page=${page + 1}`}
        >
          Next
          <NextIcon aria-hidden="true" />
        </Link>
      )}
    </nav>
  )
}
