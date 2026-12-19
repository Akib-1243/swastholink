import {
  Alert,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"
import { Badge } from "@swastholink/ui/components/badge"
import { buttonVariants } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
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
      <Card>
        <CardHeader>
          <div className="flex flex-wrap items-center gap-2">
            <CardTitle>
              <h2>{formatAppointmentTime(appointment.startsAt)}</h2>
            </CardTitle>
            <Badge variant={appointmentStatusBadge[appointment.status]}>
              {appointmentStatusLabels[appointment.status]}
            </Badge>
          </div>
          <CardDescription>
            {appointment.professionalName}
            {appointment.serialNumber !== null
              ? ` · Serial ${appointment.serialNumber}`
              : null}
          </CardDescription>
        </CardHeader>
        <CardContent>
          <dl className="grid gap-3 text-sm sm:grid-cols-2">
            <div>
              <dt className="text-muted-foreground">How</dt>
              <dd>{visitModeLabels[appointment.visitMode]}</dd>
            </div>
            <div>
              <dt className="text-muted-foreground">Type of visit</dt>
              <dd>{visitTypeLabels[appointment.visitType]}</dd>
            </div>
            {fee !== null ? (
              <div>
                <dt className="text-muted-foreground">Fee</dt>
                <dd>{fee}</dd>
              </div>
            ) : null}
            <div className="sm:col-span-2">
              <dt className="text-muted-foreground">Reason</dt>
              <dd className="break-words">
                {appointment.reason ?? "Not given"}
              </dd>
            </div>
            {appointment.cancelReasonCode !== null ? (
              <div className="sm:col-span-2">
                <dt className="text-muted-foreground">Note</dt>
                <dd>{cancelReasonText(appointment.cancelReasonCode)}</dd>
              </div>
            ) : null}
          </dl>
          {appointment.rescheduledFromId !== null ? (
            <Link
              className="mt-4 inline-block text-sm underline"
              href={routes.appointments.detail(appointment.rescheduledFromId)}
            >
              See the time this replaced
            </Link>
          ) : null}
        </CardContent>
      </Card>

      {live ? (
        <>
          <Card>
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

          <Card>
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

          <Card>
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
          <label htmlFor="reschedule-day" className="text-sm font-medium">
            Day
          </label>
          <input
            id="reschedule-day"
            type="date"
            name="day"
            defaultValue={chosenDay}
            className="block h-11 rounded-md border bg-transparent px-3 text-sm sm:h-9"
          />
        </div>
        <button
          type="submit"
          className={cn(
            buttonVariants({ variant: "outline", size: "sm" }),
            "min-h-11 sm:min-h-8"
          )}
        >
          Show times
        </button>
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
