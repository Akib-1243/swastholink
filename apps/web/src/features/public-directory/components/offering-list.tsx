import { Badge } from "@swastholink/ui/components/badge"
import Link from "next/link"
import type { ReactNode } from "react"

export interface OfferingRow {
  readonly key: string
  readonly provider: string
  readonly providerHref?: string | null
  readonly place?: string | null
  readonly price?: string | null
  /** Short badges such as "Home sample" or "Within 6 hours". */
  readonly notes?: readonly (string | null | undefined)[]
  readonly detail?: ReactNode
}

/**
 * Who offers a test, service or visit, and for how much. One row per provider
 * place, cheapest first as Laravel sends them. Booking happens in the portal.
 */
export function OfferingList({
  rows,
  empty,
  action,
}: {
  readonly rows: readonly OfferingRow[]
  readonly empty: string
  readonly action?: (row: OfferingRow) => ReactNode
}) {
  if (rows.length === 0) {
    return (
      <p className="rounded-2xl bg-muted/40 p-5 text-sm text-muted-foreground">
        {empty}
      </p>
    )
  }
  return (
    <ul className="divide-y divide-border overflow-hidden rounded-3xl bg-card shadow-sm shadow-foreground/5">
      {rows.map((row) => {
        const notes = (row.notes ?? []).filter((note): note is string =>
          Boolean(note)
        )
        return (
          <li
            key={row.key}
            className="flex flex-col gap-3 p-5 sm:flex-row sm:items-center sm:justify-between"
          >
            <div className="min-w-0 space-y-1">
              <p className="font-medium text-foreground">
                {row.providerHref ? (
                  <Link href={row.providerHref} className="hover:underline">
                    {row.provider}
                  </Link>
                ) : (
                  row.provider
                )}
              </p>
              {row.place ? (
                <p className="text-sm text-muted-foreground">{row.place}</p>
              ) : null}
              {notes.length > 0 ? (
                <ul
                  className="flex flex-wrap gap-1.5 pt-1"
                  aria-label="Details"
                >
                  {notes.map((note) => (
                    <li key={note}>
                      <Badge variant="secondary">{note}</Badge>
                    </li>
                  ))}
                </ul>
              ) : null}
              {row.detail}
            </div>
            <div className="flex shrink-0 items-center gap-3 sm:flex-col sm:items-end">
              <p className="text-lg font-semibold text-foreground">
                {row.price ?? "Ask for price"}
              </p>
              {action ? action(row) : null}
            </div>
          </li>
        )
      })}
    </ul>
  )
}
