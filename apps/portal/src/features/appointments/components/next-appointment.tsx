import { Avatar, AvatarFallback } from "@swastholink/ui/components/avatar"
import { Badge } from "@swastholink/ui/components/badge"
import { buttonVariants } from "@swastholink/ui/components/button"
import { Card, CardContent } from "@swastholink/ui/components/card"
import { icons } from "@swastholink/ui/icons"
import Link from "next/link"
import { routes } from "@/config/routes"
import { getAppointments } from "../api/get-appointments"
import {
  formatAppointmentTime,
  visitModeLabels,
} from "../utils/appointment-display"

const day = new Intl.DateTimeFormat("en-GB", {
  day: "2-digit",
  timeZone: "Asia/Dhaka",
})
const month = new Intl.DateTimeFormat("en-GB", {
  month: "short",
  timeZone: "Asia/Dhaka",
})
const weekday = new Intl.DateTimeFormat("en-GB", {
  weekday: "long",
  timeZone: "Asia/Dhaka",
})

function initials(name: string): string {
  return (
    name
      .split(/\s+/)
      .filter(Boolean)
      .slice(0, 2)
      .map((part) => part[0])
      .join("")
      .toUpperCase() || "DR"
  )
}

/** The soonest upcoming visit, large, so the patient sees when and with whom at once. */
export async function NextAppointment() {
  const outcome = await getAppointments({ page: 1, when: "upcoming" })
  if (outcome.status === "error") return null
  const next = outcome.result.data[0]
  if (!next || !next.startsAt) return null
  const doctor = next.professionalName ?? "Your clinician"
  const mode =
    visitModeLabels[next.visitMode as keyof typeof visitModeLabels] ?? null

  return (
    <Card className="overflow-hidden">
      <CardContent className="flex flex-col gap-5 py-5 sm:flex-row sm:items-center">
        <div className="flex size-20 shrink-0 flex-col items-center justify-center rounded-2xl bg-primary text-primary-foreground shadow-sm">
          <span className="text-3xl leading-none font-semibold tabular-nums">
            {day.format(new Date(next.startsAt))}
          </span>
          <span className="text-xs tracking-wide uppercase">
            {month.format(new Date(next.startsAt))}
          </span>
        </div>
        <div className="min-w-0 flex-1 space-y-2">
          <p className="text-sm font-medium text-primary">
            Your next visit · {weekday.format(new Date(next.startsAt))}
          </p>
          <div className="flex items-center gap-3">
            <Avatar>
              <AvatarFallback>{initials(doctor)}</AvatarFallback>
            </Avatar>
            <div className="min-w-0">
              <p className="truncate text-lg font-semibold">{doctor}</p>
              <p className="text-sm text-muted-foreground">
                {formatAppointmentTime(next.startsAt)}
              </p>
            </div>
          </div>
          <div className="flex flex-wrap gap-2">
            {mode ? <Badge variant="secondary">{mode}</Badge> : null}
            {next.serialNumber ? (
              <Badge variant="outline">Serial {next.serialNumber}</Badge>
            ) : null}
          </div>
        </div>
        <Link
          href={routes.appointments.detail(next.id)}
          className={buttonVariants({ size: "lg" })}
        >
          View details
          <icons.arrow aria-hidden="true" />
        </Link>
      </CardContent>
    </Card>
  )
}
