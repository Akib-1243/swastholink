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

export async function BookingDetail({
  id,
}: {
  readonly id: string
}) {
  const booking = await getBooking(id).catch(() => null)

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
      <Card size="sm">
        <CardHeader>
          <div className="flex flex-wrap items-center gap-2">
            <CardTitle>
              <h1 className="break-words">Booking {booking.id.slice(0, 8)}</h1>
            </CardTitle>
            <Badge variant={bookingStatusBadge[booking.status]}>
              {bookingStatusLabels[booking.status]}
            </Badge>
          </div>
          <CardDescription>
            Requested {formatBookingTime(booking.createdAt)}
          </CardDescription>
        </CardHeader>
      </Card>

      <dl className="grid gap-3 text-sm sm:grid-cols-2">
        <div>
          <dt className="text-muted-foreground">Provider</dt>
          <dd className="break-words">{booking.workspaceId}</dd>
        </div>
        <div>
          <dt className="text-muted-foreground">Service offered</dt>
          <dd className="break-words">
            {booking.serviceOfferingId ?? "Not named"}
          </dd>
        </div>
        <div>
          <dt className="text-muted-foreground">Appointment</dt>
          <dd className="break-words">
            {booking.appointmentId ?? "Not named"}
          </dd>
        </div>
        {booking.patientNote ? (
          <div>
            <dt className="text-muted-foreground">Your note</dt>
            <dd>{booking.patientNote}</dd>
          </div>
        ) : null}
      </dl>

      <Link
        className={cn(
          buttonVariants({ variant: "outline", size: "sm" }),
          "min-h-11 sm:min-h-8"
        )}
        href={routes.bookings.index}
      >
        Back to the list
      </Link>
    </div>
  )
}
