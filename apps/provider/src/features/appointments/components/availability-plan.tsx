"use client"

import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import { Button } from "@swastholink/ui/components/button"
import { Input } from "@swastholink/ui/components/input"
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import { useState } from "react"
import { FormField } from "@/components/shared/form-field"
import { SectionCard } from "@/components/shared/section-card"
import { providerRequests } from "@/lib/api/provider-requests"
import { PlanControls } from "./plan-controls"

const ROOT = "/api/v1"

/* ------------------------------------------------------------------ types */

export const visitModes = ["in_person", "video", "home"] as const

export type VisitMode = (typeof visitModes)[number]

export const visitModeLabels: Readonly<Record<VisitMode, string>> = {
  in_person: "In person",
  video: "Video",
  home: "Home visit",
}

export const bookingModes = ["automatic", "approval"] as const

export type BookingMode = (typeof bookingModes)[number]

export const bookingModeLabels: Readonly<Record<BookingMode, string>> = {
  automatic: "Book at once",
  approval: "Ask me first",
}

/** Sunday first, the week Bangladesh uses. */
export const weekdays = [
  "Sunday",
  "Monday",
  "Tuesday",
  "Wednesday",
  "Thursday",
  "Friday",
  "Saturday",
] as const

export interface PlanRule {
  readonly id: string
  readonly weekday: number
  readonly startsAt: string
  readonly endsAt: string
  readonly capacity: number
  readonly validFrom: string
  readonly validUntil: string | null
}

export interface PlanException {
  readonly id: string
  readonly startsAt: string
  readonly endsAt: string
  readonly type: "closed" | "extra_time"
  readonly reasonCode: string | null
}

export interface SchedulePlan {
  readonly id: string
  readonly version: number
  readonly visitMode: VisitMode
  readonly slotMinutes: number
  readonly timezone: string
  readonly bookingMode: BookingMode
  readonly status: string
  readonly feeMinor: number | null
  readonly currency: string | null
  readonly rules: readonly PlanRule[]
  readonly exceptions: readonly PlanException[]
}

interface PlansResponse {
  readonly data: readonly SchedulePlan[]
}

/* -------------------------------------------------------------------- api */

/** The weekly availability plan: the rules behind the bookable slots. */
export const availabilityPlanApi = {
  plans(workspaceId: string) {
    return providerRequests.get<PlansResponse>(`${ROOT}/schedule-plans`, {
      query: { workspaceId },
    })
  },
  createPlan(workspaceId: string, body: Record<string, unknown>) {
    return providerRequests.request("POST", `${ROOT}/schedule-plans`, {
      body: { workspaceId, ...body },
    })
  },
  addRule(workspaceId: string, planId: string, body: Record<string, unknown>) {
    return providerRequests.request(
      "POST",
      `${ROOT}/schedule-plans/${encodeURIComponent(planId)}/rules`,
      { body: { workspaceId, ...body } }
    )
  },
  addException(
    workspaceId: string,
    planId: string,
    body: Record<string, unknown>
  ) {
    return providerRequests.request(
      "POST",
      `${ROOT}/schedule-plans/${encodeURIComponent(planId)}/exceptions`,
      { body: { workspaceId, ...body } }
    )
  },
  generate(workspaceId: string, planId: string, from: string, to: string) {
    return providerRequests.request<{ created: number }>(
      "POST",
      `${ROOT}/schedule-plans/${encodeURIComponent(planId)}/generate`,
      { body: { workspaceId, from, to } }
    )
  },
}

/* ------------------------------------------------------------------ hooks */

const KEY = ["provider", "availability-plan"] as const

export function useAvailabilityPlans(workspaceId: string) {
  return useQuery({
    queryKey: [...KEY, workspaceId],
    queryFn: () => availabilityPlanApi.plans(workspaceId),
    enabled: workspaceId.length > 0,
  })
}

/* ---------------------------------------------------------------- helpers */

/** Today in Dhaka, as `YYYY-MM-DD`. */
export function dhakaToday(): string {
  return new Date().toLocaleDateString("en-CA", { timeZone: "Asia/Dhaka" })
}

export function addDays(day: string, days: number): string {
  const date = new Date(`${day}T00:00:00Z`)
  date.setUTCDate(date.getUTCDate() + days)

  return date.toISOString().slice(0, 10)
}

function reasonFor(error: unknown): string {
  if (error instanceof Error && error.message.length > 0) {
    return error.message
  }

  return "The change was not saved."
}

function Notice({
  error,
  notice,
}: {
  readonly error: unknown
  readonly notice: string | null
}) {
  if (error !== null && error !== undefined) {
    return (
      <p role="alert" className="text-sm text-destructive">
        {reasonFor(error)}
      </p>
    )
  }

  if (notice !== null) {
    return (
      <p role="status" className="text-sm text-primary">
        {notice}
      </p>
    )
  }

  return null
}

function clock(value: string): string {
  return value.slice(0, 5)
}

function day(value: string): string {
  return new Date(value).toLocaleDateString("en-GB", {
    timeZone: "Asia/Dhaka",
    dateStyle: "medium",
  })
}

function stamp(value: string): string {
  const date = new Date(value.includes("T") ? value : `${value}Z`)

  if (Number.isNaN(date.getTime())) {
    return value
  }

  return date.toLocaleString("en-GB", {
    timeZone: "Asia/Dhaka",
    dateStyle: "medium",
    timeStyle: "short",
  })
}

/* ----------------------------------------------------------------- pieces */

/**
 * A new plan. After it is saved the form stays open with the confirmation, so
 * the provider can add the hours straight away instead of losing the message.
 */
function CreatePlan({
  workspaceId,
  onDone,
  onClose,
}: {
  readonly workspaceId: string
  readonly onDone: () => void
  readonly onClose: () => void
}) {
  const [form, setForm] = useState({
    visitMode: "in_person" as VisitMode,
    slotMinutes: "15",
    bookingMode: "automatic" as BookingMode,
    fee: "",
  })
  const [notice, setNotice] = useState<string | null>(null)
  const create = useMutation({
    mutationFn: (body: Record<string, unknown>) =>
      availabilityPlanApi.createPlan(workspaceId, body),
    onSuccess: () => {
      setNotice("Plan created. Add the weekly hours below.")
      onDone()
    },
  })

  const fee = form.fee.trim()
  const slotMinutes = Number.parseInt(form.slotMinutes, 10)

  return (
    <div className="space-y-4 rounded-md border border-border p-4">
      <p className="text-sm font-semibold">New availability plan</p>
      <div className="grid gap-4 sm:grid-cols-2">
        <FormField id="plan-mode" label="Visit mode">
          <NativeSelect
            id="plan-mode"
            value={form.visitMode}
            disabled={create.isPending}
            onChange={(event) =>
              setForm((current) => ({
                ...current,
                visitMode: event.target.value as VisitMode,
              }))
            }
          >
            {visitModes.map((mode) => (
              <NativeSelectOption key={mode} value={mode}>
                {visitModeLabels[mode]}
              </NativeSelectOption>
            ))}
          </NativeSelect>
        </FormField>

        <FormField id="plan-booking" label="When a patient books">
          <NativeSelect
            id="plan-booking"
            value={form.bookingMode}
            disabled={create.isPending}
            onChange={(event) =>
              setForm((current) => ({
                ...current,
                bookingMode: event.target.value as BookingMode,
              }))
            }
          >
            {bookingModes.map((mode) => (
              <NativeSelectOption key={mode} value={mode}>
                {bookingModeLabels[mode]}
              </NativeSelectOption>
            ))}
          </NativeSelect>
        </FormField>

        <FormField id="plan-slot" label="Each appointment lasts (minutes)">
          <Input
            id="plan-slot"
            type="number"
            min={5}
            max={480}
            step={5}
            value={form.slotMinutes}
            disabled={create.isPending}
            onChange={(event) =>
              setForm((current) => ({
                ...current,
                slotMinutes: event.target.value,
              }))
            }
          />
        </FormField>

        <FormField
          id="plan-fee"
          label="Fee (in taka, optional)"
          hint="Whole taka only"
        >
          <Input
            id="plan-fee"
            type="number"
            min={0}
            step={1}
            value={form.fee}
            disabled={create.isPending}
            onChange={(event) =>
              setForm((current) => ({ ...current, fee: event.target.value }))
            }
          />
        </FormField>
      </div>

      <Notice error={create.error} notice={notice} />

      <div className="flex flex-wrap gap-2">
        <Button
          disabled={
            create.isPending ||
            Number.isNaN(slotMinutes) ||
            slotMinutes < 5 ||
            slotMinutes > 480
          }
          onClick={() =>
            create.mutate({
              visitMode: form.visitMode,
              slotMinutes,
              bookingMode: form.bookingMode,
              timezone: "Asia/Dhaka",
              ...(fee.length > 0
                ? { feeMinor: Number.parseInt(fee, 10) * 100 }
                : {}),
            })
          }
        >
          {create.isPending ? "Creating…" : "Create plan"}
        </Button>
        <Button variant="outline" onClick={onClose}>
          Close
        </Button>
      </div>
    </div>
  )
}

function AddRule({
  workspaceId,
  planId,
  onDone,
}: {
  readonly workspaceId: string
  readonly planId: string
  readonly onDone: () => void
}) {
  const [form, setForm] = useState({
    weekday: "0",
    startsAt: "09:00",
    endsAt: "13:00",
    capacity: "1",
    validFrom: dhakaToday(),
    validUntil: "",
  })
  const [notice, setNotice] = useState<string | null>(null)
  const save = useMutation({
    mutationFn: (body: Record<string, unknown>) =>
      availabilityPlanApi.addRule(workspaceId, planId, body),
    onSuccess: () => {
      setNotice("Hours added.")
      onDone()
    },
  })

  const until = form.validUntil.trim()

  return (
    <div className="space-y-3 rounded-md border border-border p-4">
      <p className="text-sm font-semibold">Add weekly hours</p>
      <div className="grid gap-3 sm:grid-cols-2">
        <FormField id={`rule-weekday-${planId}`} label="Day of the week">
          <NativeSelect
            id={`rule-weekday-${planId}`}
            value={form.weekday}
            disabled={save.isPending}
            onChange={(event) =>
              setForm((current) => ({
                ...current,
                weekday: event.target.value,
              }))
            }
          >
            {weekdays.map((label, index) => (
              <NativeSelectOption key={label} value={String(index)}>
                {label}
              </NativeSelectOption>
            ))}
          </NativeSelect>
        </FormField>

        <FormField
          id={`rule-capacity-${planId}`}
          label="Patients per slot"
          hint="Usually one"
        >
          <Input
            id={`rule-capacity-${planId}`}
            type="number"
            min={1}
            max={100}
            value={form.capacity}
            disabled={save.isPending}
            onChange={(event) =>
              setForm((current) => ({
                ...current,
                capacity: event.target.value,
              }))
            }
          />
        </FormField>

        <FormField id={`rule-from-${planId}`} label="Hours start at">
          <Input
            id={`rule-from-${planId}`}
            type="time"
            value={form.startsAt}
            disabled={save.isPending}
            onChange={(event) =>
              setForm((current) => ({
                ...current,
                startsAt: event.target.value,
              }))
            }
          />
        </FormField>

        <FormField id={`rule-to-${planId}`} label="Hours end at">
          <Input
            id={`rule-to-${planId}`}
            type="time"
            value={form.endsAt}
            disabled={save.isPending}
            onChange={(event) =>
              setForm((current) => ({
                ...current,
                endsAt: event.target.value,
              }))
            }
          />
        </FormField>

        <FormField id={`rule-valid-${planId}`} label="Valid from">
          <Input
            id={`rule-valid-${planId}`}
            type="date"
            value={form.validFrom}
            disabled={save.isPending}
            onChange={(event) =>
              setForm((current) => ({
                ...current,
                validFrom: event.target.value,
              }))
            }
          />
        </FormField>

        <FormField
          id={`rule-until-${planId}`}
          label="Valid until (optional)"
          hint="Leave empty to keep it open"
        >
          <Input
            id={`rule-until-${planId}`}
            type="date"
            value={form.validUntil}
            disabled={save.isPending}
            onChange={(event) =>
              setForm((current) => ({
                ...current,
                validUntil: event.target.value,
              }))
            }
          />
        </FormField>
      </div>

      <Notice error={save.error} notice={notice} />

      <Button
        disabled={
          save.isPending ||
          form.startsAt === "" ||
          form.endsAt === "" ||
          form.validFrom === "" ||
          form.endsAt <= form.startsAt
        }
        onClick={() =>
          save.mutate({
            weekday: Number.parseInt(form.weekday, 10),
            startsAt: form.startsAt,
            endsAt: form.endsAt,
            capacity: Number.parseInt(form.capacity, 10) || 1,
            validFrom: form.validFrom,
            ...(until.length > 0 ? { validUntil: until } : {}),
          })
        }
      >
        {save.isPending ? "Adding…" : "Add hours"}
      </Button>
      {form.endsAt <= form.startsAt ? (
        <p className="text-xs text-muted-foreground">
          The end time must be after the start time.
        </p>
      ) : null}
    </div>
  )
}

function AddException({
  workspaceId,
  planId,
  onDone,
}: {
  readonly workspaceId: string
  readonly planId: string
  readonly onDone: () => void
}) {
  const [form, setForm] = useState({
    on: dhakaToday(),
    startsAt: "09:00",
    endsAt: "13:00",
    type: "closed" as "closed" | "extra_time",
    reason: "",
  })
  const [notice, setNotice] = useState<string | null>(null)
  const save = useMutation({
    mutationFn: (body: Record<string, unknown>) =>
      availabilityPlanApi.addException(workspaceId, planId, body),
    onSuccess: () => {
      setNotice("Exception added.")
      onDone()
    },
  })

  const startsAt = new Date(`${form.on}T${form.startsAt}:00+06:00`)
  const endsAt = new Date(`${form.on}T${form.endsAt}:00+06:00`)
  const valid =
    !Number.isNaN(startsAt.getTime()) &&
    !Number.isNaN(endsAt.getTime()) &&
    endsAt > startsAt

  return (
    <div className="space-y-3 rounded-md border border-border p-4">
      <p className="text-sm font-semibold">Add a day off or extra hours</p>
      <div className="grid gap-3 sm:grid-cols-2">
        <FormField id={`ex-date-${planId}`} label="Date">
          <Input
            id={`ex-date-${planId}`}
            type="date"
            value={form.on}
            disabled={save.isPending}
            onChange={(event) =>
              setForm((current) => ({ ...current, on: event.target.value }))
            }
          />
        </FormField>

        <FormField id={`ex-type-${planId}`} label="What is it">
          <NativeSelect
            id={`ex-type-${planId}`}
            value={form.type}
            disabled={save.isPending}
            onChange={(event) =>
              setForm((current) => ({
                ...current,
                type: event.target.value as "closed" | "extra_time",
              }))
            }
          >
            <NativeSelectOption value="closed">Time off</NativeSelectOption>
            <NativeSelectOption value="extra_time">
              Extra hours
            </NativeSelectOption>
          </NativeSelect>
        </FormField>

        <FormField id={`ex-from-${planId}`} label="From">
          <Input
            id={`ex-from-${planId}`}
            type="time"
            value={form.startsAt}
            disabled={save.isPending}
            onChange={(event) =>
              setForm((current) => ({
                ...current,
                startsAt: event.target.value,
              }))
            }
          />
        </FormField>

        <FormField id={`ex-to-${planId}`} label="To">
          <Input
            id={`ex-to-${planId}`}
            type="time"
            value={form.endsAt}
            disabled={save.isPending}
            onChange={(event) =>
              setForm((current) => ({
                ...current,
                endsAt: event.target.value,
              }))
            }
          />
        </FormField>

        <FormField
          id={`ex-reason-${planId}`}
          label="Reason (optional)"
          className="sm:col-span-2"
        >
          <Input
            id={`ex-reason-${planId}`}
            value={form.reason}
            disabled={save.isPending}
            onChange={(event) =>
              setForm((current) => ({ ...current, reason: event.target.value }))
            }
          />
        </FormField>
      </div>

      <Notice error={save.error} notice={notice} />

      <Button
        disabled={save.isPending || !valid}
        onClick={() =>
          save.mutate({
            startsAt: startsAt.toISOString(),
            endsAt: endsAt.toISOString(),
            type: form.type,
            ...(form.reason.trim().length > 0
              ? { reasonCode: form.reason.trim().slice(0, 64) }
              : {}),
          })
        }
      >
        {save.isPending ? "Adding…" : "Add exception"}
      </Button>
    </div>
  )
}

function Generate({
  workspaceId,
  planId,
  onDone,
}: {
  readonly workspaceId: string
  readonly planId: string
  readonly onDone: () => void
}) {
  const [form, setForm] = useState({
    from: dhakaToday(),
    to: addDays(dhakaToday(), 30),
  })
  const [notice, setNotice] = useState<string | null>(null)
  const run = useMutation({
    mutationFn: () =>
      availabilityPlanApi.generate(workspaceId, planId, form.from, form.to),
    onSuccess: (result) => {
      setNotice(
        result.created === 0
          ? "No new slots: they already exist for these dates."
          : `${result.created} slots created.`
      )
      onDone()
    },
  })

  return (
    <div className="space-y-3 rounded-md border border-border p-4">
      <p className="text-sm font-semibold">Create the bookable slots</p>
      <p className="text-xs text-muted-foreground">
        Runs the weekly hours over the dates you choose. Running it twice adds
        nothing twice.
      </p>
      <div className="grid gap-3 sm:grid-cols-2">
        <FormField id={`gen-from-${planId}`} label="Slots from">
          <Input
            id={`gen-from-${planId}`}
            type="date"
            value={form.from}
            disabled={run.isPending}
            onChange={(event) =>
              setForm((current) => ({ ...current, from: event.target.value }))
            }
          />
        </FormField>

        <FormField id={`gen-to-${planId}`} label="Slots to">
          <Input
            id={`gen-to-${planId}`}
            type="date"
            value={form.to}
            disabled={run.isPending}
            onChange={(event) =>
              setForm((current) => ({ ...current, to: event.target.value }))
            }
          />
        </FormField>
      </div>

      <Notice error={run.error} notice={notice} />

      <Button
        disabled={run.isPending || form.from === "" || form.to < form.from}
        onClick={() => run.mutate()}
      >
        {run.isPending ? "Generating…" : "Generate slots"}
      </Button>
    </div>
  )
}

function PlanCard({
  plan,
  workspaceId,
  onDone,
}: {
  readonly plan: SchedulePlan
  readonly workspaceId: string
  readonly onDone: () => void
}) {
  return (
    <div className="space-y-4 rounded-md border border-border bg-card p-5">
      <div className="flex flex-wrap items-baseline justify-between gap-2">
        <h3 className="text-sm font-semibold">
          {visitModeLabels[plan.visitMode]} · {plan.slotMinutes} minutes ·{" "}
          {bookingModeLabels[plan.bookingMode]}
        </h3>
        <p className="text-xs text-muted-foreground">
          {plan.feeMinor === null
            ? "No fee set"
            : `${plan.currency ?? "BDT"} ${(plan.feeMinor / 100).toFixed(0)}`}{" "}
          · {plan.timezone} · {plan.status}
        </p>
      </div>

      <div>
        <p className="text-sm font-semibold">Weekly hours</p>
        {plan.rules.length === 0 ? (
          <p className="text-sm text-muted-foreground">
            No hours yet. Add the days and times you see patients.
          </p>
        ) : (
          <ul className="mt-2 space-y-2">
            {plan.rules.map((rule) => (
              <li key={rule.id} className="text-sm">
                <span className="font-medium">
                  {weekdays[rule.weekday] ?? `Day ${rule.weekday}`}
                </span>{" "}
                {clock(rule.startsAt)}–{clock(rule.endsAt)} · {rule.capacity}{" "}
                per slot · from {day(rule.validFrom)}
                {rule.validUntil === null ? "" : ` to ${day(rule.validUntil)}`}
              </li>
            ))}
          </ul>
        )}
      </div>

      {plan.exceptions.length === 0 ? null : (
        <div>
          <p className="text-sm font-semibold">Exceptions</p>
          <ul className="mt-2 space-y-2">
            {plan.exceptions.map((exception) => (
              <li key={exception.id} className="text-sm">
                {exception.type === "closed" ? "Time off" : "Extra hours"} ·{" "}
                {stamp(exception.startsAt)} → {stamp(exception.endsAt)}
                {exception.reasonCode === null
                  ? ""
                  : ` · ${exception.reasonCode}`}
              </li>
            ))}
          </ul>
        </div>
      )}

      <div className="space-y-3">
        <AddRule workspaceId={workspaceId} planId={plan.id} onDone={onDone} />
        <AddException
          workspaceId={workspaceId}
          planId={plan.id}
          onDone={onDone}
        />
        <Generate workspaceId={workspaceId} planId={plan.id} onDone={onDone} />
      </div>

      <PlanControls workspaceId={workspaceId} plan={plan} />
    </div>
  )
}

/* ------------------------------------------------------------------- page */

/**
 * The weekly availability plan behind the bookable slots.
 *
 * A plan holds the weekly hours and the exceptions; generating it materialises
 * the slots a patient books. Without a plan a provider can only publish
 * one-off times, one at a time.
 */
export function AvailabilityPlan({
  workspaceId,
}: {
  readonly workspaceId: string
}) {
  const plans = useAvailabilityPlans(workspaceId)
  const client = useQueryClient()
  const [creating, setCreating] = useState(false)
  const refresh = () => {
    void client.invalidateQueries({ queryKey: KEY })
  }

  if (plans.isPending) {
    return (
      <SectionCard title="Weekly availability">
        <p className="text-sm text-muted-foreground">Loading your plans…</p>
      </SectionCard>
    )
  }

  if (plans.isError) {
    return (
      <SectionCard title="Weekly availability">
        <p role="alert" className="text-sm text-destructive">
          The plans could not be loaded. {reasonFor(plans.error)}
        </p>
        <Button variant="outline" onClick={() => void plans.refetch()}>
          Try again
        </Button>
      </SectionCard>
    )
  }

  const data = plans.data.data

  return (
    <SectionCard
      title="Weekly availability"
      description="Set the days and times you see patients, then create the slots they book."
    >
      <div className="space-y-4">
        {data.length === 0 ? (
          <p className="text-sm text-muted-foreground">
            No plan yet. A plan turns your weekly hours into bookable slots.
          </p>
        ) : (
          data.map((plan) => (
            <PlanCard
              key={plan.id}
              plan={plan}
              workspaceId={workspaceId}
              onDone={refresh}
            />
          ))
        )}

        {creating ? (
          <CreatePlan
            workspaceId={workspaceId}
            onDone={refresh}
            onClose={() => setCreating(false)}
          />
        ) : (
          <Button variant="outline" onClick={() => setCreating(true)}>
            New plan
          </Button>
        )}
      </div>
    </SectionCard>
  )
}
