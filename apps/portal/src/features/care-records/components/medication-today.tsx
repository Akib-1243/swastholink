import { Badge } from "@swastholink/ui/components/badge"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { ProgressRing } from "@swastholink/ui/components/progress-ring"
import {
  Timeline,
  type TimelineItem,
} from "@swastholink/ui/components/timeline"
import { dhakaDay, dhakaHour, formatTime } from "@/components/common/format"
import { getCareRecords } from "../api/get-care-records"
import { DoseActions } from "./dose-actions"
import type { CareRecordRow } from "../types/care-record"

const parts = [
  { label: "Morning", from: 0, to: 12 },
  { label: "Afternoon", from: 12, to: 17 },
  { label: "Evening", from: 17, to: 21 },
  { label: "Night", from: 21, to: 24 },
] as const

const statusTone = {
  taken: { tone: "done", label: "Taken", variant: "success" },
  missed: { tone: "alert", label: "Missed", variant: "destructive" },
  skipped: { tone: "muted", label: "Skipped", variant: "secondary" },
  due: { tone: "default", label: "Due", variant: "outline" },
} as const

function toneOf(row: CareRecordRow) {
  return (
    statusTone[(row.status as keyof typeof statusTone) ?? "due"] ??
    statusTone.due
  )
}

/**
 * Today's doses in the order they are due, split into parts of the day, with a
 * ring for how many are taken and a count for the last seven days.
 */
export async function MedicationToday() {
  const outcome = await getCareRecords("medications", 1, 50)
  if (outcome.status === "error") return null
  const rows = outcome.result.data.filter(
    (row) => typeof row.dueAt === "string"
  )
  const now = new Date()
  const today = dhakaDay(now)
  const todays = rows
    .filter((row) => dhakaDay(row.dueAt as string) === today)
    .sort((a, b) => String(a.dueAt).localeCompare(String(b.dueAt)))
  const weekAgo = now.getTime() - 7 * 24 * 60 * 60 * 1000
  const week = rows.filter((row) => {
    const at = new Date(row.dueAt as string).getTime()
    return at >= weekAgo && at <= now.getTime()
  })
  const weekTaken = week.filter((row) => row.status === "taken").length
  const weekMissed = week.filter((row) => row.status === "missed").length
  const taken = todays.filter((row) => row.status === "taken").length

  return (
    <div className="grid gap-4 lg:grid-cols-[18rem_minmax(0,1fr)]">
      <Card>
        <CardHeader>
          <CardTitle>Today</CardTitle>
          <CardDescription>Doses taken out of today's doses</CardDescription>
        </CardHeader>
        <CardContent className="flex flex-col items-center gap-5">
          <ProgressRing
            value={taken}
            max={todays.length}
            size={132}
            label={`${taken} of ${todays.length} doses taken today`}
          >
            <span className="text-3xl font-semibold tabular-nums">
              {taken}/{todays.length}
            </span>
            <span className="text-xs text-muted-foreground">taken</span>
          </ProgressRing>
          <dl className="grid w-full grid-cols-2 gap-3 text-center">
            <div className="rounded-xl bg-muted/30 bg-muted/40 p-3">
              <dt className="text-xs text-muted-foreground">Taken, 7 days</dt>
              <dd className="text-lg font-semibold tabular-nums">
                {weekTaken}
              </dd>
            </div>
            <div className="rounded-xl bg-muted/30 bg-muted/40 p-3">
              <dt className="text-xs text-muted-foreground">Missed, 7 days</dt>
              <dd className="text-lg font-semibold tabular-nums">
                {weekMissed}
              </dd>
            </div>
          </dl>
        </CardContent>
      </Card>
      <Card>
        <CardHeader>
          <CardTitle>Today's schedule</CardTitle>
          <CardDescription>
            Mark each dose as taken when you take it, or skip it.
          </CardDescription>
        </CardHeader>
        <CardContent>
          {todays.length === 0 ? (
            <EmptyState
              icon="pill"
              title="No doses today"
              description="Doses your care team schedules for today appear here."
            />
          ) : (
            <div className="grid gap-6 sm:grid-cols-2">
              {parts.map((part) => {
                const inPart = todays.filter((row) => {
                  const hour = dhakaHour(row.dueAt as string)
                  return hour >= part.from && hour < part.to
                })
                if (inPart.length === 0) return null
                const items: TimelineItem[] = inPart.map((row) => {
                  const tone = toneOf(row)
                  return {
                    id: row.id,
                    time: formatTime(row.dueAt as string),
                    title: String(row.medicationName ?? "Medicine"),
                    description: row.doseText
                      ? String(row.doseText)
                      : undefined,
                    tone: tone.tone,
                    aside:
                      row.status === "due" &&
                      typeof row.version === "number" ? (
                        <DoseActions
                          id={row.id}
                          version={row.version}
                          name={String(row.medicationName ?? "this dose")}
                        />
                      ) : (
                        <Badge variant={tone.variant}>{tone.label}</Badge>
                      ),
                  }
                })
                return (
                  <section key={part.label} className="space-y-3">
                    <h3 className="text-xs font-semibold tracking-wide text-muted-foreground uppercase">
                      {part.label}
                    </h3>
                    <Timeline label={`${part.label} doses`} items={items} />
                  </section>
                )
              })}
            </div>
          )}
        </CardContent>
      </Card>
    </div>
  )
}
