import { Badge } from "@swastholink/ui/components/badge"
import { Card } from "@swastholink/ui/components/card"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { icons, type IconName } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import Link from "next/link"
import { formatDate, humanize } from "@/components/common/format"
import { LoadError } from "@/components/common/load-error"
import { PagePager } from "@/components/common/page-pager"
import { getCareRecords } from "../api/get-care-records"
import type { CareRecordKind, CareRecordRow } from "../types/care-record"
import { careRecordViews } from "./care-record-views"

const month = new Intl.DateTimeFormat("en-GB", {
  month: "long",
  year: "numeric",
  timeZone: "Asia/Dhaka",
})

/**
 * Files and studies as cards, grouped by month, with a chip per kind that
 * narrows this page to that kind.
 */
export async function CareRecordGallery({
  kind,
  page,
  basePath,
  typeField,
  dateField,
  icon,
  type,
  detailPath,
}: {
  readonly kind: CareRecordKind
  readonly page: number
  readonly basePath: string
  readonly typeField: string
  readonly dateField: string
  readonly icon: IconName
  readonly type?: string
  readonly detailPath?: (id: string) => string
}) {
  const view = careRecordViews[kind]
  const outcome = await getCareRecords(kind, page)
  if (outcome.status === "error")
    return <LoadError what={`Your ${view.title.toLowerCase()} records`} />
  const rows = outcome.result.data
  if (rows.length === 0) {
    return (
      <Card>
        <EmptyState
          icon={view.empty.icon}
          title={view.empty.title}
          description={view.empty.description}
        />
      </Card>
    )
  }

  const typeOf = (row: CareRecordRow) =>
    typeof row[typeField] === "string" ? (row[typeField] as string) : "other"
  const dateOf = (row: CareRecordRow) => {
    const value = row[dateField] ?? row.eventAt ?? row.createdAt
    return typeof value === "string" ? value : null
  }
  const counts = new Map<string, number>()
  for (const row of rows)
    counts.set(typeOf(row), (counts.get(typeOf(row)) ?? 0) + 1)
  const shown = type ? rows.filter((row) => typeOf(row) === type) : rows
  const groups = new Map<string, CareRecordRow[]>()
  for (const row of shown) {
    const date = dateOf(row)
    const key = date ? month.format(new Date(date)) : "Undated"
    groups.set(key, [...(groups.get(key) ?? []), row])
  }
  const Icon = icons[icon]
  const chip = (active: boolean) =>
    cn(
      "inline-flex min-h-9 items-center gap-1.5 rounded-full border px-3.5 text-sm font-medium ui-feedback outline-none focus-visible:outline-2 focus-visible:outline-ring",
      active
        ? "border-primary bg-primary text-primary-foreground"
        : "border-border bg-card text-foreground hover:border-primary/40 hover:bg-primary/5"
    )

  return (
    <div className="space-y-6">
      <nav
        aria-label={`Filter ${view.title.toLowerCase()} by kind`}
        className="flex flex-wrap gap-2"
      >
        <Link
          href={basePath}
          className={chip(!type)}
          aria-current={!type ? "true" : undefined}
        >
          All <span className="tabular-nums opacity-75">{rows.length}</span>
        </Link>
        {[...counts.entries()].map(([name, count]) => (
          <Link
            key={name}
            href={`${basePath}?type=${encodeURIComponent(name)}`}
            className={chip(type === name)}
            aria-current={type === name ? "true" : undefined}
          >
            {humanize(name)}{" "}
            <span className="tabular-nums opacity-75">{count}</span>
          </Link>
        ))}
      </nav>
      {[...groups.entries()].map(([label, items]) => (
        <section key={label} className="space-y-3">
          <h2 className="text-xs font-semibold tracking-wide text-muted-foreground uppercase">
            {label}
          </h2>
          <ul className="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
            {items.map((row) => {
              const body = (
                <>
                  <span className="flex size-11 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary">
                    <Icon className="size-5" aria-hidden="true" />
                  </span>
                  <span className="min-w-0 flex-1 space-y-1.5">
                    <span className="block truncate font-medium">
                      {view.name(row)}
                    </span>
                    <span className="flex flex-wrap items-center gap-2 text-xs text-muted-foreground">
                      <Badge variant="secondary">{humanize(typeOf(row))}</Badge>
                      {formatDate(dateOf(row)) ?? ""}
                    </span>
                  </span>
                </>
              )
              const className =
                "flex h-full items-start gap-3 rounded-2xl bg-card p-4"
              return (
                <li key={row.id} className="h-full">
                  {detailPath ? (
                    <Link
                      href={detailPath(row.id)}
                      className={cn(
                        className,
                        "ui-feedback outline-none hover:border-primary/40 hover:bg-primary/5 focus-visible:outline-2 focus-visible:outline-ring"
                      )}
                    >
                      {body}
                    </Link>
                  ) : (
                    <div className={className}>{body}</div>
                  )}
                </li>
              )
            })}
          </ul>
        </section>
      ))}
      <PagePager basePath={basePath} meta={outcome.result.meta} />
    </div>
  )
}
