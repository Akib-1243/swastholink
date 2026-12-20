import { Badge } from "@swastholink/ui/components/badge"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { Sparkline } from "@swastholink/ui/components/sparkline"
import { TrendChart } from "@swastholink/ui/components/trend-chart"
import { cn } from "@swastholink/ui/lib/utils"
import Link from "next/link"
import { formatDate } from "@/components/common/format"
import {
  parseReferenceRange,
  resultLevel,
  resultLevelBadge,
} from "@/components/common/reference-range"
import { getCareRecords } from "../api/get-care-records"
import type { CareRecordRow } from "../types/care-record"

interface Series {
  readonly name: string
  readonly unit: string | null
  readonly rows: CareRecordRow[]
}

/** Numeric readings grouped by what was measured, oldest first. */
function seriesFrom(rows: readonly CareRecordRow[]): Series[] {
  const byName = new Map<string, Series>()
  for (const row of rows) {
    if (
      !Number.isFinite(Number(row.value)) ||
      row.value === null ||
      row.value === ""
    )
      continue
    const name = String(row.display ?? row.code ?? "")
    if (!name) continue
    const entry = byName.get(name) ?? {
      name,
      unit: (row.unit as string | null) ?? null,
      rows: [],
    }
    entry.rows.push(row)
    byName.set(name, entry)
  }
  return [...byName.values()]
    .map((entry) => ({
      ...entry,
      rows: [...entry.rows].sort((a, b) =>
        String(a.eventAt).localeCompare(String(b.eventAt))
      ),
    }))
    .sort((a, b) => b.rows.length - a.rows.length)
}

/**
 * One tile per measurement with the latest value and which way it is moving.
 * Choosing a tile opens its full trend below. Built from the newest 50 readings.
 */
export async function VitalsTrend({
  basePath,
  measure,
}: {
  readonly basePath: string
  readonly measure?: string
}) {
  const outcome = await getCareRecords("vitals", 1, 50)
  if (outcome.status === "error") return null
  const series = seriesFrom(outcome.result.data).slice(0, 8)
  if (series.length === 0) return null
  const chosen = series.find((entry) => entry.name === measure) ?? series[0]!

  return (
    <div className="space-y-4">
      <ul className="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
        {series.map((entry) => {
          const latest = entry.rows.at(-1)!
          const value = Number(latest.value)
          const range = parseReferenceRange(
            latest.referenceRange as string | null
          )
          const level = resultLevel(
            latest.interpretation as string | null,
            value,
            range
          )
          const badge = level ? resultLevelBadge[level] : null
          const active = entry.name === chosen.name
          return (
            <li key={entry.name}>
              <Link
                href={`${basePath}?measure=${encodeURIComponent(entry.name)}`}
                aria-current={active ? "true" : undefined}
                className={cn(
                  "block h-full rounded-xl border bg-card p-4 shadow-sm ui-feedback hover:border-primary/40 focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none",
                  active && "border-primary ring-1 ring-primary/30"
                )}
              >
                <div className="flex items-start justify-between gap-2">
                  <p className="text-sm font-medium text-muted-foreground">
                    {entry.name}
                  </p>
                  {badge ? (
                    <Badge variant={badge.variant}>{badge.label}</Badge>
                  ) : null}
                </div>
                <p className="mt-1 text-2xl font-semibold tabular-nums">
                  {latest.value as string}
                  {entry.unit ? (
                    <span className="ml-1 text-sm font-normal text-muted-foreground">
                      {entry.unit}
                    </span>
                  ) : null}
                </p>
                <Sparkline
                  values={entry.rows.map((row) => Number(row.value))}
                  className="mt-2 h-8 w-full"
                />
                <p className="mt-1 text-xs text-muted-foreground">
                  {formatDate(latest.eventAt as string) ?? ""}
                </p>
              </Link>
            </li>
          )
        })}
      </ul>
      <Card>
        <CardHeader>
          <CardTitle>{chosen.name}</CardTitle>
          <CardDescription>
            {chosen.rows.length} reading{chosen.rows.length === 1 ? "" : "s"}
            {chosen.unit ? ` · ${chosen.unit}` : ""} · from your newest 50
            readings
          </CardDescription>
        </CardHeader>
        <CardContent>
          <TrendChart
            kind="area"
            seriesLabel={chosen.name}
            data={chosen.rows.map((row) => ({
              label: formatDate(row.eventAt as string) ?? "",
              value: Number(row.value),
            }))}
          />
        </CardContent>
      </Card>
    </div>
  )
}
