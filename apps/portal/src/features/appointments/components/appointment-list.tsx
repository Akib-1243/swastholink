import {
  Alert,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"
import { Badge } from "@swastholink/ui/components/badge"
import { buttonVariants } from "@swastholink/ui/components/button"
import {
  Card,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import {
  Pagination,
  PaginationContent,
  PaginationItem,
} from "@swastholink/ui/components/pagination"
import { icons } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import Link from "next/link"
import { routes } from "@/config/routes"
import { getAppointments } from "../api/get-appointments"
import {
  appointmentStatusBadge,
  appointmentStatusLabels,
  cancelReasonText,
  formatAppointmentTime,
  isUpcoming,
  visitModeLabels,
} from "../utils/appointment-display"
import { AppointmentActions } from "./appointment-actions"

export async function AppointmentList({
  page,
  status,
  upcoming,
  past,
  basePath = routes.appointments.index,
}: {
  readonly page: number
  readonly status?: string
  readonly upcoming?: boolean
  readonly past?: boolean
  readonly basePath?: string
}) {
  const when = upcoming ? "upcoming" : past ? "past" : undefined
  const outcome = await getAppointments({ page, status, when })

  if (outcome.status === "error") {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>Your appointments could not be loaded</AlertTitle>
        <AlertDescription className="space-y-3">
          <p>Access may be restricted or the service may be unavailable.</p>
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 sm:min-h-8"
            )}
            href={basePath}
          >
            Try again
          </Link>
        </AlertDescription>
      </Alert>
    )
  }

  const { data, meta } = outcome.result

  if (data.length === 0) {
    if (page > 1) {
      return (
        <EmptyState
          icon="calendar"
          title="Nothing on this page"
          description="There are no appointments at this page number."
          action={
            <Link
              className={cn(
                buttonVariants({ variant: "outline", size: "sm" }),
                "min-h-11 sm:min-h-8"
              )}
              href={basePath}
            >
              Return to first page
            </Link>
          }
        />
      )
    }

    if (past) {
      return (
        <EmptyState
          icon="calendar"
          title="No past appointments"
          description="Visits that have taken place, been cancelled or been moved will appear here."
        />
      )
    }

    if (upcoming) {
      return (
        <EmptyState
          icon="calendar"
          title="No upcoming appointments"
          description="Visits that are still ahead will appear here, soonest first."
          action={
            <Link
              className={cn(
                buttonVariants({ variant: "outline", size: "sm" }),
                "min-h-11 sm:min-h-8"
              )}
              href={routes.appointments.book}
            >
              Book an appointment
            </Link>
          }
        />
      )
    }

    return (
      <EmptyState
        icon="calendar"
        title="No appointments yet"
        description="Book a visit with a clinician and it will appear here."
        action={
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 sm:min-h-8"
            )}
            href={routes.appointments.book}
          >
            Book an appointment
          </Link>
        }
      />
    )
  }

  const totalPages = Math.max(1, Math.ceil(meta.total / meta.perPage))
  const PreviousIcon = icons["chevron-left"]
  const NextIcon = icons["chevron-right"]

  return (
    <div className="space-y-4">
      <ul className="space-y-3">
        {data.map((appointment) => {
          const live = isUpcoming(appointment.startsAt, appointment.status)

          return (
            <li key={appointment.id}>
              <Card
                size="sm"
                className="border border-border/70 bg-card/90 shadow-sm transition-shadow duration-200 hover:shadow-md motion-reduce:transition-none"
              >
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
                      <Badge
                        variant={appointmentStatusBadge[appointment.status]}
                      >
                        {appointmentStatusLabels[appointment.status]}
                      </Badge>
                    </div>
                    <CardDescription className="break-words">
                      {appointment.professionalName} ·{" "}
                      {visitModeLabels[appointment.visitMode]}
                      {live
                        ? null
                        : ` · ${cancelReasonText(appointment.cancelReasonCode) ?? "This visit has passed."}`}
                    </CardDescription>
                    <div className="flex flex-wrap items-start gap-2">
                      <Link
                        className={cn(
                          buttonVariants({ variant: "outline", size: "sm" }),
                          "min-h-11 sm:min-h-8"
                        )}
                        href={routes.appointments.detail(appointment.id)}
                      >
                        {live ? "View or change" : "View details"}
                      </Link>
                      {live ? (
                        <AppointmentActions appointmentId={appointment.id} />
                      ) : null}
                    </div>
                  </div>
                </CardHeader>
              </Card>
            </li>
          )
        })}
      </ul>

      {totalPages > 1 ? (
        <Pagination>
          <PaginationContent>
            {meta.page > 1 ? (
              <PaginationItem>
                <Link
                  href={`${basePath}?page=${meta.page - 1}`}
                  aria-label="Go to previous page"
                  className={cn(
                    buttonVariants({ variant: "outline", size: "sm" }),
                    "min-h-11 sm:min-h-8"
                  )}
                >
                  <PreviousIcon aria-hidden="true" />
                  <span>Previous</span>
                </Link>
              </PaginationItem>
            ) : null}

            <PaginationItem>
              <span className="px-3 text-sm text-muted-foreground">
                Page {meta.page} of {totalPages}
              </span>
            </PaginationItem>

            {meta.page < totalPages ? (
              <PaginationItem>
                <Link
                  href={`${basePath}?page=${meta.page + 1}`}
                  aria-label="Go to next page"
                  className={cn(
                    buttonVariants({ variant: "outline", size: "sm" }),
                    "min-h-11 sm:min-h-8"
                  )}
                >
                  <span>Next</span>
                  <NextIcon aria-hidden="true" />
                </Link>
              </PaginationItem>
            ) : null}
          </PaginationContent>
        </Pagination>
      ) : null}
    </div>
  )
}
