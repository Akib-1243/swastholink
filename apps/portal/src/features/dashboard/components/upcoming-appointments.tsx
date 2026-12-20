import { Avatar, AvatarFallback } from "@swastholink/ui/components/avatar"
import { buttonVariants } from "@swastholink/ui/components/button"
import {
  Card,
  CardAction,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { cn } from "@swastholink/ui/lib/utils"
import type { PatientAppointment } from "@swastholink/contracts"
import { icons } from "@swastholink/ui/icons"
import Link from "next/link"
import { formatDateTime, humanize } from "@/components/common/format"
import { StatusBadge } from "@/components/common/status-badge"
import { routes } from "@/config/routes"

function initials(name: string) {
  return name
    .replace(/^dr\.?\s+/i, "")
    .split(/\s+/)
    .slice(0, 2)
    .map((part) => part.charAt(0).toUpperCase())
    .join("")
}

/** The next few visits, the first one raised as the next visit. */
export function UpcomingAppointments({
  appointments,
}: {
  readonly appointments: readonly PatientAppointment[] | null
}) {
  return (
    <Card className="h-full">
      <CardHeader>
        <CardTitle>Coming up</CardTitle>
        <CardDescription>Your next appointments</CardDescription>
        <CardAction>
          <Link
            href={routes.appointments.upcoming}
            className={buttonVariants({ variant: "ghost", size: "sm" })}
          >
            See all
          </Link>
        </CardAction>
      </CardHeader>
      <CardContent>
        {appointments === null ? (
          <p className="text-sm text-muted-foreground">
            Your appointments could not be loaded right now.
          </p>
        ) : appointments.length === 0 ? (
          <EmptyState
            icon="calendar"
            title="No upcoming appointments"
            description="Find a doctor and book a time that suits you."
            action={
              <Link
                href={routes.appointments.book}
                className={buttonVariants()}
              >
                <icons.plus aria-hidden="true" />
                Book appointment
              </Link>
            }
          />
        ) : (
          <ul className="space-y-2">
            {appointments.map((appointment, index) => (
              <li key={appointment.id}>
                <Link
                  href={routes.appointments.detail(appointment.id)}
                  className={cn(
                    "group flex items-center gap-4 rounded-xl ui-feedback outline-none focus-visible:outline-2 focus-visible:outline-ring",
                    index === 0
                      ? "bg-primary/5 p-4 shadow-sm shadow-primary/10 hover:bg-primary/10"
                      : "p-3 hover:bg-muted"
                  )}
                >
                  <Avatar className={index === 0 ? "size-12" : "size-10"}>
                    <AvatarFallback>
                      {initials(appointment.professionalName)}
                    </AvatarFallback>
                  </Avatar>
                  <span className="min-w-0 flex-1">
                    {index === 0 ? (
                      <span className="block text-xs font-medium text-primary">
                        Next visit
                      </span>
                    ) : null}
                    <span className="block truncate font-medium">
                      {appointment.professionalName}
                    </span>
                    <span className="block text-sm text-muted-foreground">
                      {formatDateTime(appointment.startsAt) ?? "Time not set"}
                      {" · "}
                      {humanize(appointment.visitMode)}
                    </span>
                  </span>
                  <StatusBadge status={appointment.status} />
                </Link>
              </li>
            ))}
          </ul>
        )}
      </CardContent>
    </Card>
  )
}
