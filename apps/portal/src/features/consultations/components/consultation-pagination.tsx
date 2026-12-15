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
  return (
    <nav
      aria-label="Consultation pages"
      className="flex items-center gap-4 text-sm"
    >
      {page > 1 && (
        <Link
          className="underline"
          href={`${routes.consultations.index}?page=${page - 1}`}
        >
          Previous
        </Link>
      )}
      <span>Page {page}</span>
      {hasNext && page < MAX_PAGE && (
        <Link
          className="underline"
          href={`${routes.consultations.index}?page=${page + 1}`}
        >
          Next
        </Link>
      )}
    </nav>
  )
}
