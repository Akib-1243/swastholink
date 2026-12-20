"use client"

import { ApiError } from "@swastholink/api-client"
import { Badge } from "@swastholink/ui/components/badge"
import { Button } from "@swastholink/ui/components/button"
import { Input } from "@swastholink/ui/components/input"
import {
  NativeSelect,
  NativeSelectOption,
} from "@swastholink/ui/components/native-select"
import { useState, type FormEvent } from "react"
import { FormField } from "@/components/shared/form-field"
import {
  usePlanAction,
  usePlanCommands,
  usePlanSlots,
  type PlanCommands,
} from "../hooks/use-plan-actions"
import { planFeeSchema, ruleEndSchema } from "../schemas/plan-fee"
import type { ControlledPlan, PlanSlot } from "../types/plan-controls"

const WEEKDAYS = [
  "Sunday",
  "Monday",
  "Tuesday",
  "Wednesday",
  "Thursday",
  "Friday",
  "Saturday",
]
const FEE_LABELS = {
  follow_up: "Follow-up",
  report_review: "Report review",
} as const

function today() {
  return new Date().toLocaleDateString("en-CA", { timeZone: "Asia/Dhaka" })
}

function when(iso: string) {
  return new Date(iso).toLocaleString("en-GB", {
    timeZone: "Asia/Dhaka",
    weekday: "short",
    day: "numeric",
    month: "short",
    hour: "2-digit",
    minute: "2-digit",
  })
}

function problem(error: unknown) {
  if (error instanceof ApiError) {
    if (error.status === 409)
      return (
        error.message ||
        "Someone changed this meanwhile. The list has been refreshed; try again."
      )
    if (error.status === 403) return "You cannot change this plan."
    if (error.status === 422)
      return error.message || "Check the values and try again."
  }
  return "That did not work. Try again in a moment."
}

/**
 * Pause, resume or end a plan; set its follow-up and report-review fees; stop
 * one weekly rule from a date; and block, reopen or cancel single coming times.
 */
export function PlanControls({
  workspaceId,
  plan,
}: {
  readonly workspaceId: string
  readonly plan: ControlledPlan
}) {
  const action = usePlanAction(workspaceId)
  const commands = usePlanCommands(workspaceId)
  const [message, setMessage] = useState("")
  const ended = plan.status === "ended"

  function run(label: string, task: () => Promise<unknown>) {
    setMessage("")
    action.mutate(task, {
      onSuccess: () => setMessage(label),
      onError: (error) => setMessage(problem(error)),
    })
  }

  return (
    <div className="space-y-5 rounded-md bg-muted/30 p-4">
      <div className="flex flex-wrap items-center gap-2">
        <Badge variant={plan.status === "active" ? "secondary" : "outline"}>
          {plan.status === "active"
            ? "Taking bookings"
            : plan.status === "paused"
              ? "Paused"
              : "Ended"}
        </Badge>
        {plan.status === "active" ? (
          <Button
            size="sm"
            variant="outline"
            disabled={action.isPending}
            onClick={() =>
              run("Plan paused. Coming open times are blocked.", () =>
                commands.pause(plan.id, plan.version)
              )
            }
          >
            Pause bookings
          </Button>
        ) : null}
        {plan.status === "paused" ? (
          <Button
            size="sm"
            variant="outline"
            disabled={action.isPending}
            onClick={() =>
              run("Plan resumed.", () => commands.resume(plan.id, plan.version))
            }
          >
            Resume bookings
          </Button>
        ) : null}
        {!ended ? (
          <Button
            size="sm"
            variant="destructive"
            disabled={action.isPending}
            onClick={() => {
              if (
                window.confirm(
                  "End this plan for good? Coming times without a booking are cancelled. Booked visits stay."
                )
              ) {
                run("Plan ended.", () => commands.end(plan.id, plan.version))
              }
            }}
          >
            End plan
          </Button>
        ) : null}
      </div>
      {message ? (
        <p role="status" className="text-sm">
          {message}
        </p>
      ) : null}
      {ended ? null : (
        <>
          <FeeSection
            commands={commands}
            plan={plan}
            run={run}
            busy={action.isPending}
          />
          <RuleEndSection
            commands={commands}
            plan={plan}
            run={run}
            busy={action.isPending}
          />
          <ComingTimes
            commands={commands}
            workspaceId={workspaceId}
            planId={plan.id}
            run={run}
            busy={action.isPending}
          />
        </>
      )}
    </div>
  )
}

type Run = (label: string, task: () => Promise<unknown>) => void

function FeeSection({
  commands,
  plan,
  run,
  busy,
}: {
  commands: PlanCommands
  plan: ControlledPlan
  run: Run
  busy: boolean
}) {
  const [visitType, setVisitType] = useState<"follow_up" | "report_review">(
    "follow_up"
  )
  const [amount, setAmount] = useState("")
  const [validDays, setValidDays] = useState("14")
  const [error, setError] = useState("")

  function submit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    const parsed = planFeeSchema.safeParse({
      visitType,
      amount,
      validDays: visitType === "follow_up" ? validDays : "",
    })
    if (!parsed.success) {
      setError(parsed.error.issues[0]?.message ?? "Check the fee.")
      return
    }
    setError("")
    run(`${FEE_LABELS[visitType]} fee saved.`, () =>
      commands.setFee(plan.id, {
        version: plan.version,
        visitType: parsed.data.visitType,
        amountMinor: parsed.data.amount,
        followUpValidDays: parsed.data.validDays,
      })
    )
    setAmount("")
  }

  const fees = plan.fees ?? []
  return (
    <section className="space-y-3" aria-label="Other visit fees">
      <p className="text-sm font-semibold">Follow-up and report-review fees</p>
      {fees.length === 0 ? (
        <p className="text-sm text-muted-foreground">
          Only the first-visit fee is set. Patients pay it for every visit.
        </p>
      ) : (
        <ul className="space-y-1 text-sm">
          {fees.map((fee) => (
            <li key={fee.id}>
              {FEE_LABELS[fee.visitType]}: {fee.currency}{" "}
              {(fee.amountMinor / 100).toFixed(0)}
              {fee.followUpValidDays
                ? ` · within ${fee.followUpValidDays} days`
                : ""}
              {new Date(fee.effectiveFrom) > new Date()
                ? ` · from ${when(fee.effectiveFrom)}`
                : ""}
            </li>
          ))}
        </ul>
      )}
      <form onSubmit={submit} className="grid items-end gap-3 sm:grid-cols-4">
        <FormField id={`fee-type-${plan.id}`} label="Visit">
          <NativeSelect
            id={`fee-type-${plan.id}`}
            value={visitType}
            onChange={(event) =>
              setVisitType(event.target.value as typeof visitType)
            }
          >
            <NativeSelectOption value="follow_up">Follow-up</NativeSelectOption>
            <NativeSelectOption value="report_review">
              Report review
            </NativeSelectOption>
          </NativeSelect>
        </FormField>
        <FormField
          id={`fee-amount-${plan.id}`}
          label={`Fee (${plan.currency ?? "BDT"})`}
        >
          <Input
            id={`fee-amount-${plan.id}`}
            inputMode="numeric"
            value={amount}
            onChange={(event) =>
              setAmount(event.target.value.replace(/\D/g, ""))
            }
            required
          />
        </FormField>
        {visitType === "follow_up" ? (
          <FormField id={`fee-days-${plan.id}`} label="Valid for (days)">
            <Input
              id={`fee-days-${plan.id}`}
              inputMode="numeric"
              value={validDays}
              onChange={(event) =>
                setValidDays(event.target.value.replace(/\D/g, ""))
              }
            />
          </FormField>
        ) : (
          <span />
        )}
        <Button type="submit" size="sm" disabled={busy}>
          Set fee from now
        </Button>
      </form>
      {error ? (
        <p role="alert" className="text-sm text-destructive">
          {error}
        </p>
      ) : null}
    </section>
  )
}

function RuleEndSection({
  commands,
  plan,
  run,
  busy,
}: {
  commands: PlanCommands
  plan: ControlledPlan
  run: Run
  busy: boolean
}) {
  const open = plan.rules.filter(
    (rule) => rule.validUntil === null || rule.validUntil >= today()
  )
  const [ruleId, setRuleId] = useState("")
  const [from, setFrom] = useState(today())
  const [error, setError] = useState("")
  if (open.length === 0) return null

  function submit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    const parsed = ruleEndSchema.safeParse({ ruleId, from })
    if (!parsed.success) {
      setError(parsed.error.issues[0]?.message ?? "Check the fields.")
      return
    }
    setError("")
    run(
      "Those weekly hours stop on the chosen day. Their open times from then on are cancelled.",
      () => commands.endRule(plan.id, parsed.data.ruleId, parsed.data.from)
    )
  }

  return (
    <section className="space-y-3" aria-label="Stop weekly hours">
      <p className="text-sm font-semibold">Stop weekly hours</p>
      <form onSubmit={submit} className="grid items-end gap-3 sm:grid-cols-3">
        <FormField id={`rule-end-${plan.id}`} label="Hours">
          <NativeSelect
            id={`rule-end-${plan.id}`}
            value={ruleId}
            onChange={(event) => setRuleId(event.target.value)}
          >
            <NativeSelectOption value="">Choose…</NativeSelectOption>
            {open.map((rule) => (
              <NativeSelectOption key={rule.id} value={rule.id}>
                {WEEKDAYS[rule.weekday] ?? rule.weekday}{" "}
                {rule.startsAt.slice(0, 5)}–{rule.endsAt.slice(0, 5)}
              </NativeSelectOption>
            ))}
          </NativeSelect>
        </FormField>
        <FormField
          id={`rule-end-from-${plan.id}`}
          label="First day without them"
        >
          <Input
            id={`rule-end-from-${plan.id}`}
            type="date"
            min={today()}
            value={from}
            onChange={(event) => setFrom(event.target.value)}
          />
        </FormField>
        <Button type="submit" size="sm" variant="outline" disabled={busy}>
          Stop these hours
        </Button>
      </form>
      {error ? (
        <p role="alert" className="text-sm text-destructive">
          {error}
        </p>
      ) : null}
    </section>
  )
}

function ComingTimes({
  commands,
  workspaceId,
  planId,
  run,
  busy,
}: {
  commands: PlanCommands
  workspaceId: string
  planId: string
  run: Run
  busy: boolean
}) {
  const [shown, setShown] = useState(false)
  const [from, setFrom] = useState(today())
  const slots = usePlanSlots(workspaceId, planId, from, shown)

  if (!shown) {
    return (
      <Button size="sm" variant="ghost" onClick={() => setShown(true)}>
        Manage single times this week
      </Button>
    )
  }
  return (
    <section className="space-y-3" aria-label="Coming times">
      <div className="flex flex-wrap items-end gap-3">
        <FormField id={`slots-from-${planId}`} label="Week starting">
          <Input
            id={`slots-from-${planId}`}
            type="date"
            min={today()}
            value={from}
            onChange={(event) => setFrom(event.target.value || today())}
          />
        </FormField>
      </div>
      {slots.isPending ? (
        <p className="text-sm text-muted-foreground">Loading times…</p>
      ) : slots.isError ? (
        <p role="alert" className="text-sm text-destructive">
          The times could not be loaded.
        </p>
      ) : slots.data.length === 0 ? (
        <p className="text-sm text-muted-foreground">
          No times in this week. Generate the plan to create them.
        </p>
      ) : (
        <ul className="divide-y divide-border text-sm">
          {slots.data.map((slot) => (
            <SlotRow
              key={slot.id}
              slot={slot}
              commands={commands}
              run={run}
              busy={busy}
            />
          ))}
        </ul>
      )}
    </section>
  )
}

function SlotRow({
  slot,
  commands,
  run,
  busy,
}: {
  slot: PlanSlot
  commands: PlanCommands
  run: Run
  busy: boolean
}) {
  const booked = slot.bookedCount > 0
  return (
    <li className="flex flex-wrap items-center justify-between gap-2 py-2">
      <span>
        <span className="font-medium">{when(slot.startsAt)}</span> ·{" "}
        {slot.status === "cancelled"
          ? "Cancelled"
          : slot.status === "blocked"
            ? "Blocked"
            : booked
              ? `${slot.bookedCount} of ${slot.capacity} booked`
              : "Open"}
      </span>
      {slot.status === "cancelled" ? null : (
        <span className="flex gap-2">
          {slot.status === "open" || slot.status === "full" ? (
            <Button
              size="xs"
              variant="outline"
              disabled={busy || slot.status === "full"}
              onClick={() =>
                run("Time blocked.", () =>
                  commands.block(slot.id, slot.version)
                )
              }
            >
              Block
            </Button>
          ) : null}
          {slot.status === "blocked" ? (
            <Button
              size="xs"
              variant="outline"
              disabled={busy}
              onClick={() =>
                run("Time reopened.", () =>
                  commands.open(slot.id, slot.version)
                )
              }
            >
              Reopen
            </Button>
          ) : null}
          {!booked ? (
            <Button
              size="xs"
              variant="ghost"
              disabled={busy}
              onClick={() => {
                if (window.confirm("Cancel this time for good?"))
                  run("Time cancelled.", () =>
                    commands.cancel(slot.id, slot.version)
                  )
              }}
            >
              Cancel
            </Button>
          ) : null}
        </span>
      )}
    </li>
  )
}
