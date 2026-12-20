"use client"

import { Button } from "@swastholink/ui/components/button"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { ErrorState } from "@swastholink/ui/components/error-state"
import { MotionItem, MotionList } from "@swastholink/ui/components/motion-list"
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { cn } from "@swastholink/ui/lib/utils"
import { useMemo, useState } from "react"
import { useSlots } from "../hooks/use-slots"
import {
  formatSlotFee,
  formatSlotTime,
  visitModeLabel,
} from "../utils/slot-time"
import { upcomingDays } from "../utils/slot-time"
import { portalBookingHref } from "./professional-card"

function explain(error: unknown) {
  return error instanceof Error
    ? error.message
    : "The open times could not be loaded."
}

function slotNote(slot: {
  readonly visitMode?: string
  readonly feeMinor?: number
  readonly currency?: string
  readonly available: number
}) {
  return [
    visitModeLabel(slot.visitMode),
    formatSlotFee(slot.feeMinor, slot.currency),
    slot.available > 1 ? `${slot.available} places` : null,
  ]
    .filter(Boolean)
    .join(" · ")
}

/**
 * Open times for the coming week, read live from the public discovery API for
 * the chosen day. Picking a time opens the patient portal to confirm it.
 */
export function SlotPicker({
  professionalId,
}: {
  readonly professionalId: string
}) {
  const days = useMemo(() => upcomingDays(7), [])
  const [date, setDate] = useState(days[0]?.date ?? "")
  const [visitMode, setVisitMode] = useState("")
  const slots = useSlots({
    professionalId,
    date: date || undefined,
    visitMode: visitMode || undefined,
  })
  const rows = useMemo(() => slots.data?.data ?? [], [slots.data])
  const filtered = visitMode.length > 0

  return (
    <div className="space-y-4 rounded-3xl bg-card p-5 shadow-sm shadow-foreground/5 sm:p-6">
      <div className="flex flex-wrap items-start justify-between gap-3">
        <div role="group" aria-label="Day" className="flex flex-wrap gap-2">
          {days.map((day) => {
            const current = day.date === date
            return (
              <Button
                key={day.date}
                type="button"
                size="sm"
                variant={current ? "default" : "ghost"}
                aria-pressed={current}
                onClick={() => setDate(day.date)}
                className={cn(
                  "h-14 min-w-16 flex-col gap-0.5 rounded-2xl px-4",
                  !current && "bg-muted/50 hover:bg-muted"
                )}
              >
                <span className="text-xs font-medium opacity-80">
                  {day.weekday}
                </span>
                <span className="text-base font-semibold tabular-nums">
                  {day.dayNumber}
                </span>
              </Button>
            )
          })}
        </div>
        <NativeSelect
          aria-label="Visit mode"
          value={visitMode}
          onChange={(event) => setVisitMode(event.target.value)}
          className="w-auto rounded-full bg-muted/60 shadow-sm shadow-foreground/5"
        >
          <NativeSelectOption value="">Any visit</NativeSelectOption>
          <NativeSelectOption value="in_person">In person</NativeSelectOption>
          <NativeSelectOption value="video">Video</NativeSelectOption>
          <NativeSelectOption value="home">Home visit</NativeSelectOption>
        </NativeSelect>
      </div>

      {slots.isPending ? (
        <div
          role="status"
          aria-label="Loading open times"
          className="flex flex-wrap gap-2"
        >
          {[0, 1, 2, 3, 4].map((key) => (
            <Skeleton key={key} className="h-14 w-32 rounded-2xl" />
          ))}
        </div>
      ) : slots.isError ? (
        <ErrorState
          title="Open times could not be loaded"
          description={explain(slots.error)}
          onRetry={() => void slots.refetch()}
        />
      ) : rows.length === 0 ? (
        <EmptyState
          icon="calendar"
          className="rounded-3xl bg-muted/40"
          title="No open times on this day"
          description={
            filtered
              ? "Try another visit mode or another day."
              : "Pick another day to see the times that are still open."
          }
        />
      ) : (
        <MotionList
          as="ul"
          className="flex flex-wrap gap-2"
          aria-label="Open times"
        >
          {rows.map((slot) => {
            const note = slotNote(slot)
            return (
              <MotionItem key={slot.id} as="li" className="min-w-0">
                <a
                  href={portalBookingHref(professionalId, date)}
                  className="flex min-w-36 flex-col gap-0.5 rounded-2xl bg-secondary/60 px-4 py-2.5 text-sm transition duration-300 outline-none hover:-translate-y-0.5 hover:bg-primary hover:text-primary-foreground hover:shadow-lg hover:shadow-primary/20 focus-visible:ring-3 focus-visible:ring-ring/50 motion-reduce:transition-none"
                >
                  <span className="font-semibold tabular-nums">
                    <time dateTime={slot.startsAt}>
                      {formatSlotTime(slot.startsAt)}
                    </time>
                    <span className="sr-only">
                      , book in the patient portal
                    </span>
                  </span>
                  <span className="text-xs opacity-80">{note || "Open"}</span>
                </a>
              </MotionItem>
            )
          })}
        </MotionList>
      )}

      <p className="text-xs text-muted-foreground">
        Times are in Bangladesh time. Choosing a time opens the patient portal,
        where you sign in and confirm it.
      </p>
    </div>
  )
}
