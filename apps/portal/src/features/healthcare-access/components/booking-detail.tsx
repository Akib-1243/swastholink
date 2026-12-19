import type { ReactNode } from "react"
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
import { routes } from "@/config/routes"
import { getBooking } from "../api/get-bookings"
import {
  bookingStatusBadge,
  bookingStatusLabels,
  formatBookingTime,
} from "../utils/booking-display"

/** One labelled fact of the booking, as a muted tile. */
function Fact({
  label,
  children,
}: {
  readonly label: string
  readonly children: ReactNode
}) {
  return (
    <div className="min-w-0 space-y-1 rounded-xl border border-border bg-muted/30 p-4">
      <dt className="text-xs font-medium tracking-wide text-muted-foreground uppercase">
        {label}
      </dt>
      <dd className="font-medium break-words">{children}</dd>
    </div>
  )
}

export async function BookingDetail({ id }: { readonly id: string }) {
  const booking = await getBooking(id).catch(() => null)
  const BackIcon = icons["arrow-left"]

  if (booking === null) {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>This booking could not be loaded</AlertTitle>
        <AlertDescription className="space-y-3">
          <p>Access may be restricted or the service may be unavailable.</p>
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 sm:min-h-8"
            )}
            href={routes.bookings.index}
          >
            Back to the list
          </Link>
        </AlertDescription>
      </Alert>
    )
  }

  return (
    <div className="space-y-4">
      <Card>
        <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4">
          <span className="mt-0.5 flex size-12 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary">
            <icons.calendar className="size-6" aria-hidden="true" />
          </span>
          <div className="min-w-0 space-y-2">
            <div className="flex flex-wrap items-center gap-2">
              <CardTitle>
                <h2 className="text-xl font-semibold break-words">
                  Booking {booking.id.slice(0, 8)}
                </h2>
              </CardTitle>
              <Badge variant={bookingStatusBadge[booking.status]}>
                {bookingStatusLabels[booking.status]}
              </Badge>
            </div>
            <CardDescription>
              Requested {formatBookingTime(booking.createdAt)}
            </CardDescription>
          </div>
        </CardHeader>
      </Card>

      <Card>
        <CardHeader>
          <CardTitle>
            <h2>Booking details</h2>
          </CardTitle>
        </CardHeader>
        <CardContent>
          <dl className="grid gap-3 text-sm sm:grid-cols-2">
            <Fact label="Provider">{booking.workspaceId}</Fact>
            <Fact label="Service offered">
              {booking.serviceOfferingId ?? "Not named"}
            </Fact>
            <Fact label="Appointment">
              {booking.appointmentId ?? "Not named"}
            </Fact>
            {booking.patientNote ? (
              <Fact label="Your note">{booking.patientNote}</Fact>
            ) : null}
          </dl>
        </CardContent>
      </Card>

      <Link
        className={cn(
          buttonVariants({ variant: "ghost", size: "sm" }),
          "min-h-11 sm:min-h-8"
        )}
        href={routes.bookings.index}
      >
        <BackIcon aria-hidden="true" />
        Back to the list
      </Link>
    </div>
  )
}
