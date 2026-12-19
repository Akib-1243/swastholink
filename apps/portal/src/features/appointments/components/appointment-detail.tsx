import {
  Alert,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"
import { Badge } from "@swastholink/ui/components/badge"
import { Button, buttonVariants } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { Input } from "@swastholink/ui/components/input"
import { Label } from "@swastholink/ui/components/label"
import { icons } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import Link from "next/link"
import { notFound } from "next/navigation"
import { routes } from "@/config/routes"
import { getAppointment } from "../api/get-appointment"
import { getAvailableSlots } from "../api/get-available-slots"
import type { PatientAppointment } from "../types/patient-appointment"
import type { ScheduleSlot } from "../types/schedule-slot"
import {
  appointmentStatusBadge,
  appointmentStatusLabels,
  cancelReasonText,
  dhakaDay,
  formatAppointmentTime,
  isUpcoming,
  visitModeLabels,
  visitTypeLabels,
} from "../utils/appointment-display"
import { AppointmentActions } from "./appointment-actions"
import { AppointmentEditForm } from "./appointment-edit-form"
import { RescheduleSlotPicker } from "./reschedule-slot-picker"

function formatFee(
  minor: number | null,
  currency: string | null
): string | null {
  if (minor === null || currency === null) {
    return null
  }
  return new Intl.NumberFormat("en-GB", { style: "currency", currency }).format(
    minor / 100
  )
}

/** One of the patient's own appointments, with the changes they may still make. */
export async function AppointmentDetail({
  appointmentId,
  day,
}: {
  readonly appointmentId: string
  readonly day?: string
}) {
  const outcome = await getAppointment(appointmentId)

  if (outcome.status === "not-found") {
    notFound()
  }

  if (outcome.status === "error") {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>This appointment could not be loaded</AlertTitle>
        <AlertDescription className="space-y-3">
          <p>Access may be restricted or the service may be unavailable.</p>
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 sm:min-h-8"
            )}
            href={routes.appointments.detail(appointmentId)}
          >
            Try again
          </Link>
        </AlertDescription>
      </Alert>
    )
  }

  const { appointment } = outcome
  const live = isUpcoming(appointment.startsAt, appointment.status)
  const chosenDay = day ?? dhakaDay(appointment.startsAt)
  const slots = live
    ? await openSlots(appointment, chosenDay)
    : { status: "ok" as const, slots: [] }
  const fee = formatFee(appointment.feeMinor, appointment.currency)

  return (
    <div className="space-y-6">
      <Card className="border border-border/70 bg-card/90 shadow-sm">
        <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4">
          <span className="mt-0.5 flex size-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
            <icons.calendar className="size-5" aria-hidden="true" />
          </span>
          <div className="min-w-0 space-y-3">
            <div className="flex flex-wrap items-center gap-2">
              <CardTitle>
                <h2 className="break-words text-lg font-semibold leading-snug">
                  {formatAppointmentTime(appointment.startsAt)}
                </h2>
              </CardTitle>
              <Badge variant={appointmentStatusBadge[appointment.status]}>
                {appointmentStatusLabels[appointment.status]}
              </Badge>
            </div>
            <CardDescription className="break-words">
              {appointment.professionalName}
              {appointment.serialNumber !== null
                ? ` · Serial ${appointment.serialNumber}`
                : null}
            </CardDescription>
          </div>
        </CardHeader>
        <CardContent className="space-y-4">
          <dl className="grid gap-3 text-sm sm:grid-cols-2">
            <div className="min-w-0 space-y-1 rounded-xl border border-border/70 bg-muted/40 p-4">
              <dt className="text-muted-foreground">How</dt>
              <dd className="break-words font-medium">
                {visitModeLabels[appointment.visitMode]}
              </dd>
            </div>
            <div className="min-w-0 space-y-1 rounded-xl border border-border/70 bg-muted/40 p-4">
              <dt className="text-muted-foreground">Type of visit</dt>
              <dd className="break-words font-medium">
                {visitTypeLabels[appointment.visitType]}
              </dd>
            </div>
            {fee !== null ? (
              <div className="min-w-0 space-y-1 rounded-xl border border-border/70 bg-muted/40 p-4">
                <dt className="text-muted-foreground">Fee</dt>
                <dd className="break-words font-medium">{fee}</dd>
              </div>
            ) : null}
            <div className="min-w-0 space-y-1 rounded-xl border border-border/70 bg-muted/40 p-4 sm:col-span-2">
              <dt className="text-muted-foreground">Reason</dt>
              <dd className="break-words font-medium">
                {appointment.reason ?? "Not given"}
              </dd>
            </div>
            {appointment.cancelReasonCode !== null ? (
              <div className="min-w-0 space-y-1 rounded-xl border border-border/70 bg-muted/40 p-4 sm:col-span-2">
                <dt className="text-muted-foreground">Note</dt>
                <dd className="break-words font-medium">
                  {cancelReasonText(appointment.cancelReasonCode)}
                </dd>
              </div>
            ) : null}
          </dl>
          {appointment.rescheduledFromId !== null ? (
            <Link
              className={cn(
                buttonVariants({ variant: "ghost", size: "sm" }),
                "min-h-11"
              )}
              href={routes.appointments.detail(appointment.rescheduledFromId)}
            >
              See the time this replaced
            </Link>
          ) : null}
        </CardContent>
      </Card>

      {live ? (
        <>
          <Card className="border border-border/70 bg-card/90 shadow-sm">
            <CardHeader>
              <CardTitle>
                <h2>Change the details</h2>
              </CardTitle>
            </CardHeader>
            <CardContent>
              <AppointmentEditForm
                appointmentId={appointment.id}
                version={appointment.version}
                reason={appointment.reason}
                visitType={appointment.visitType}
              />
            </CardContent>
          </Card>

          <Card className="border border-border/70 bg-card/90 shadow-sm">
            <CardHeader>
              <CardTitle>
                <h2>Move to another time</h2>
              </CardTitle>
              <CardDescription>
                You can move to another free time with the same doctor until the
                visit starts.
              </CardDescription>
            </CardHeader>
            <CardContent>
              <RescheduleOptions
                appointment={appointment}
                day={chosenDay}
                outcome={slots}
              />
            </CardContent>
          </Card>

          <Card className="border border-border/70 bg-card/90 shadow-sm">
            <CardHeader>
              <CardTitle>
                <h2>Cancel</h2>
              </CardTitle>
              <CardDescription>
                The doctor is told, and the time is freed for someone else.
              </CardDescription>
            </CardHeader>
            <CardContent>
              <AppointmentActions appointmentId={appointment.id} />
            </CardContent>
          </Card>
        </>
      ) : null}
    </div>
  )
}

type SlotsOutcome =
  | { readonly status: "ok"; readonly slots: readonly ScheduleSlot[] }
  | { readonly status: "error" }

/** The professional's other free times that day which have not started. */
async function openSlots(
  appointment: PatientAppointment,
  day: string | undefined
): Promise<SlotsOutcome> {
  const outcome = await getAvailableSlots({
    professionalId: appointment.professionalId,
    day,
  })
  if (outcome.status === "error") {
    return { status: "error" }
  }
  const now = Date.now()
  return {
    status: "ok",
    slots: outcome.result.data.filter(
      (slot) =>
        slot.available > 0 &&
        slot.startsAt !== appointment.startsAt &&
        new Date(slot.startsAt).getTime() > now
    ),
  }
}

function RescheduleOptions({
  appointment,
  day,
  outcome,
}: {
  readonly appointment: PatientAppointment
  readonly day?: string
  readonly outcome: SlotsOutcome
}) {
  const chosenDay = day
  const slots = outcome.status === "ok" ? outcome.slots : []

  return (
    <div className="space-y-4">
      <form method="get" className="flex flex-wrap items-end gap-2">
        <div className="space-y-1">
          <Label htmlFor="reschedule-day">Day</Label>
          <Input
            id="reschedule-day"
            type="date"
            name="day"
            defaultValue={chosenDay}
            className="min-h-11 sm:min-h-8"
          />
        </div>
        <Button
          type="submit"
          variant="outline"
          size="sm"
          className="min-h-11 sm:min-h-8"
        >
          Show times
        </Button>
      </form>
      {outcome.status === "error" ? (
        <p role="alert" className="text-sm text-destructive">
          Free times could not be loaded. Please try again.
        </p>
      ) : slots.length === 0 ? (
        <p className="text-sm text-muted-foreground">
          No other free times on this day. Try another day.
        </p>
      ) : (
        <RescheduleSlotPicker
          appointmentId={appointment.id}
          version={appointment.version}
          slots={slots}
        />
      )}
    </div>
  )
}
