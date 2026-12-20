"use client"

import { ApiError } from "@swastholink/api-client"
import { Button } from "@swastholink/ui/components/button"
import { Input } from "@swastholink/ui/components/input"
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { useParams } from "next/navigation"
import { useMemo, useState, type FormEvent } from "react"
import { FormField } from "@/components/shared/form-field"
import { SectionCard } from "@/components/shared/section-card"
import { WeeklyHoursFields } from "@/components/shared/weekly-hours-fields"
import { closedWeek, countOpenDays } from "@/lib/utils/weekly-hours"
import { weekdays, type WeeklyHours } from "@/lib/utils/weekly-hours"
import {
  useGenerateScheduleSlots,
  useSaveWeeklySchedule,
  useSchedulePlans,
} from "../hooks/use-schedule-plans"
import type { SchedulePlan } from "../schemas/schedule-plan"
import {
  generateScheduleSlotsSchema,
  saveWeeklyScheduleSchema,
} from "../schemas/schedule-plan"

const slotMinutes = [15, 20, 30, 45, 60]
const weekdayNumbers = [1, 2, 3, 4, 5, 6, 0] as const

function dhakaDate(offsetDays = 0) {
  const date = new Date(Date.now() + offsetDays * 86400000)
  return new Intl.DateTimeFormat("en-CA", {
    timeZone: "Asia/Dhaka",
  }).format(date)
}

function hoursFromPlan(plan: SchedulePlan | undefined): WeeklyHours {
  if (!plan) return closedWeek
  const hours: Record<
    keyof WeeklyHours,
    { open: boolean; start: string; end: string }
  > = { ...closedWeek }
  for (const rule of plan.rules) {
    const day = weekdays.find(
      (_weekday, index) => weekdayNumbers[index] === rule.weekday
    )
    if (!day) continue
    if (hours[day].open) continue
    hours[day] = {
      open: true,
      start: rule.startsAt.slice(0, 5),
      end: rule.endsAt.slice(0, 5),
    }
  }
  return hours
}

export function PracticeScheduleForm() {
  const { workspaceId } = useParams<{ workspaceId: string }>()
  const plans = useSchedulePlans(workspaceId)

  if (plans.isPending) {
    return <Skeleton className="h-64 w-full rounded-xl" />
  }

  if (plans.isError) {
    return (
      <SectionCard title="Weekly working hours">
        <p role="alert" className="text-sm text-destructive">
          {plans.error instanceof Error
            ? plans.error.message
            : "Saved weekly hours could not be loaded."}
        </p>
        <Button
          type="button"
          variant="outline"
          onClick={() => void plans.refetch()}
        >
          Retry
        </Button>
      </SectionCard>
    )
  }

  return <PracticeScheduleEditor workspaceId={workspaceId} plans={plans.data} />
}

function PracticeScheduleEditor({
  workspaceId,
  plans,
}: {
  readonly workspaceId: string
  readonly plans: readonly SchedulePlan[]
}) {
  const plan = plans[0]
  const save = useSaveWeeklySchedule(workspaceId)
  const generate = useGenerateScheduleSlots(workspaceId)
  const [hours, setHours] = useState<WeeklyHours>(() => hoursFromPlan(plan))
  const [validFrom, setValidFrom] = useState(dhakaDate())
  const [from, setFrom] = useState(dhakaDate())
  const [to, setTo] = useState(dhakaDate(30))
  const [slotLength, setSlotLength] = useState(String(plan?.slotMinutes ?? 30))
  const [validationError, setValidationError] = useState("")

  const savedWeekdays = useMemo(
    () =>
      new Set(
        (plan?.rules ?? [])
          .filter(
            (rule) => rule.validUntil === null || rule.validUntil >= validFrom
          )
          .map((rule) =>
            weekdays.find(
              (_weekday, index) => weekdayNumbers[index] === rule.weekday
            )
          )
          .filter((day): day is (typeof weekdays)[number] => Boolean(day))
      ),
    [plan?.rules, validFrom]
  )

  function submitSchedule(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    const parsed = saveWeeklyScheduleSchema.safeParse({
      slotMinutes: Number(slotLength),
      validFrom,
    })
    if (!parsed.success) {
      setValidationError(
        parsed.error.issues[0]?.message ?? "Check the schedule settings."
      )
      return
    }
    const invalidDay = weekdays.find(
      (day) => hours[day].open && hours[day].start >= hours[day].end
    )
    if (invalidDay) {
      setValidationError(
        `${invalidDay}: closing time must be after opening time.`
      )
      return
    }
    if (!weekdays.some((day) => hours[day].open && !savedWeekdays.has(day))) {
      setValidationError(
        "Choose at least one open day without a saved weekly rule."
      )
      return
    }
    setValidationError("")
    save.mutate({ plan: plan ?? null, hours, ...parsed.data })
  }

  function submitGeneration(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    if (!plan) return
    const parsed = generateScheduleSlotsSchema.safeParse({ from, to })
    if (!parsed.success) {
      setValidationError(
        parsed.error.issues[0]?.message ?? "Check the slot date range."
      )
      return
    }
    setValidationError("")
    generate.mutate({ planId: plan.id, ...parsed.data })
  }

  return (
    <div className="grid items-start gap-6 lg:grid-cols-[1fr_20rem]">
      <SectionCard
        title="Operating hours"
        description={`Open ${countOpenDays(hours)} of 7 days · Asia/Dhaka`}
      >
        {savedWeekdays.size > 0 ? (
          <p className="text-sm text-muted-foreground">
            Saved weekly rules cannot be edited or removed through the current
            API. You can add rules for days without a saved rule.
          </p>
        ) : null}
        <form onSubmit={submitSchedule} className="space-y-4">
          <WeeklyHoursFields
            hours={hours}
            onChange={setHours}
            disabledDays={savedWeekdays}
          />
          <div className="grid gap-4 sm:grid-cols-2">
            <FormField id="slot-length" label="Slot duration">
              <NativeSelect
                id="slot-length"
                name="slotLength"
                value={slotLength}
                disabled={Boolean(plan)}
                onChange={(event) => setSlotLength(event.target.value)}
              >
                {slotMinutes.map((minutes) => (
                  <NativeSelectOption key={minutes} value={String(minutes)}>
                    {minutes} minutes
                  </NativeSelectOption>
                ))}
              </NativeSelect>
            </FormField>
            {plan ? (
              <p className="text-sm text-muted-foreground sm:col-span-2">
                The saved plan uses {plan.slotMinutes}-minute slots. The current
                API does not support changing an existing plan&apos;s duration.
              </p>
            ) : null}
            <FormField id="valid-from" label="Rules start on (Dhaka date)">
              <Input
                id="valid-from"
                type="date"
                value={validFrom}
                onChange={(event) => setValidFrom(event.target.value)}
                required
              />
            </FormField>
          </div>
          <Button
            loading={save.isPending}
            type="submit"
            disabled={save.isPending}
            className="self-start"
          >
            {save.isPending ? "Saving…" : "Save weekly hours"}
          </Button>
          {validationError ? (
            <p role="alert" className="text-sm text-destructive">
              {validationError}
            </p>
          ) : null}
          {save.isError ? (
            <p role="alert" className="text-sm text-destructive">
              {save.error instanceof Error
                ? save.error.message
                : "Weekly hours could not be saved."}
            </p>
          ) : null}
          {save.isSuccess ? (
            <p role="status" className="text-sm text-primary">
              Saved {save.data} weekly rule{save.data === 1 ? "" : "s"}.
            </p>
          ) : null}
        </form>
      </SectionCard>
      <SectionCard title="Appointment preferences">
        <p className="text-sm text-muted-foreground">
          Saving weekly rules does not create bookable slots automatically.
          Generate slots for the dates you want to open to patients.
        </p>
        {plan ? (
          <form onSubmit={submitGeneration} className="space-y-4">
            <FormField id="generate-from" label="From (Dhaka date)">
              <Input
                id="generate-from"
                type="date"
                value={from}
                onChange={(event) => setFrom(event.target.value)}
                required
              />
            </FormField>
            <FormField id="generate-to" label="Through (Dhaka date)">
              <Input
                id="generate-to"
                type="date"
                value={to}
                onChange={(event) => setTo(event.target.value)}
                required
              />
            </FormField>
            <Button
              loading={generate.isPending}
              type="submit"
              disabled={generate.isPending}
            >
              {generate.isPending ? "Generating…" : "Generate bookable slots"}
            </Button>
            {generate.isError ? (
              <p role="alert" className="text-sm text-destructive">
                {generate.error instanceof ApiError
                  ? generate.error.message
                  : "Slots could not be generated."}
              </p>
            ) : null}
            {generate.isSuccess ? (
              <p role="status" className="text-sm text-primary">
                Created {generate.data.created} bookable slots.
              </p>
            ) : null}
          </form>
        ) : (
          <p className="text-sm text-muted-foreground">
            Save weekly hours before generating slots.
          </p>
        )}
      </SectionCard>
    </div>
  )
}
