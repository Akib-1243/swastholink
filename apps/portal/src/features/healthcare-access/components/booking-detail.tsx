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
      <Card
        size="sm"
        className="border-border/70 bg-card/90 shadow-sm"
      >
        <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4">
          <span className="flex size-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
            <icons.calendar className="size-5" aria-hidden="true" />
          </span>
          <div className="min-w-0 space-y-2">
            <div className="flex flex-wrap items-center gap-2">
              <CardTitle>
                <h2 className="break-words text-xl font-semibold">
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

      <Card className="border-border/70 bg-card/90 shadow-sm">
        <CardContent>
          <dl className="grid gap-3 text-sm sm:grid-cols-2">
            <div className="space-y-1 rounded-xl border border-border/70 bg-muted/40 p-4">
              <dt className="text-muted-foreground">Provider</dt>
              <dd className="break-words">{booking.workspaceId}</dd>
            </div>
            <div className="space-y-1 rounded-xl border border-border/70 bg-muted/40 p-4">
              <dt className="text-muted-foreground">Service offered</dt>
              <dd className="break-words">
                {booking.serviceOfferingId ?? "Not named"}
              </dd>
            </div>
            <div className="space-y-1 rounded-xl border border-border/70 bg-muted/40 p-4">
              <dt className="text-muted-foreground">Appointment</dt>
              <dd className="break-words">
                {booking.appointmentId ?? "Not named"}
              </dd>
            </div>
            {booking.patientNote ? (
              <div className="space-y-1 rounded-xl border border-border/70 bg-muted/40 p-4">
                <dt className="text-muted-foreground">Your note</dt>
                <dd className="break-words">{booking.patientNote}</dd>
              </div>
            ) : null}
          </dl>
        </CardContent>
      </Card>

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
