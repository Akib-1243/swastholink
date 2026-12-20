import { buttonVariants } from "@swastholink/ui/components/button"
import { icons } from "@swastholink/ui/icons"
import Link from "next/link"

/** Previous and next links for an offset-paged list. Hidden on a single page. */
export function PagePager({
  basePath,
  meta,
  query = {},
}: {
  readonly basePath: string
  readonly meta: {
    readonly page: number
    readonly perPage: number
    readonly total: number
  }
  readonly query?: Readonly<Record<string, string | undefined>>
}) {
  const last = Math.max(1, Math.ceil(meta.total / Math.max(1, meta.perPage)))
  if (last <= 1) return null

  const link = (page: number) => {
    const params = new URLSearchParams()
    for (const [key, value] of Object.entries(query)) {
      if (value) params.set(key, value)
    }
    if (page > 1) params.set("page", String(page))
    const search = params.toString()
    return search ? `${basePath}?${search}` : basePath
  }

  return (
    <nav
      aria-label="Pages"
      className="flex items-center justify-between gap-4 text-sm"
    >
      <span className="text-muted-foreground">
        Page {meta.page} of {last} · {meta.total} in all
      </span>
      <span className="flex gap-2">
        {meta.page > 1 ? (
          <Link
            href={link(meta.page - 1)}
            className={buttonVariants({ variant: "outline", size: "sm" })}
          >
            <icons.arrow aria-hidden="true" className="rotate-180" />
            Previous
          </Link>
        ) : null}
        {meta.page < last ? (
          <Link
            href={link(meta.page + 1)}
            className={buttonVariants({ variant: "outline", size: "sm" })}
          >
            Next
            <icons.arrow aria-hidden="true" />
          </Link>
        ) : null}
      </span>
    </nav>
  )
}
