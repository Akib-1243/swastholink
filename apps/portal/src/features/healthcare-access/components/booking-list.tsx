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
import { icons } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import Link from "next/link"
import { routes } from "@/config/routes"
import { getBookings } from "../api/get-bookings"
import {
  bookingStatusBadge,
  bookingStatusLabels,
  formatBookingTime,
} from "../utils/booking-display"

export async function BookingList({ page }: { readonly page: number }) {
  const result = await getBookings(page).catch(() => null)

  if (result === null) {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>Your bookings could not be loaded</AlertTitle>
        <AlertDescription className="space-y-3">
          <p>Access may be restricted or the service may be unavailable.</p>
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 sm:min-h-8"
            )}
            href={
              page > 1
                ? `${routes.bookings.index}?page=${page}`
                : routes.bookings.index
            }
          >
            Try again
          </Link>
        </AlertDescription>
      </Alert>
    )
  }

  if (result.data.length === 0 && page > 1) {
    return (
      <EmptyState
        icon="calendar"
        title="Nothing on this page"
        description="There are no bookings at this page number."
        action={
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 sm:min-h-8"
            )}
            href={routes.bookings.index}
          >
            Return to first page
          </Link>
        }
      />
    )
  }

  if (result.data.length === 0) {
    return (
      <EmptyState
        icon="calendar"
        title="No bookings yet"
        description="Book a service and it will appear here."
        action={
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 sm:min-h-8"
            )}
            href={routes.bookings.new}
          >
            Make a booking
          </Link>
        }
      />
    )
  }

  return (
    <div className="space-y-4">
      <ul className="space-y-3">
        {result.data.map((booking) => (
          <li key={booking.id}>
            <Link
              href={routes.bookings.detail(booking.id)}
              className="block rounded-2xl outline-none focus-visible:outline-2 focus-visible:outline-ring"
            >
              <Card className="ui-feedback">
                <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4">
                  <span className="mt-0.5 flex size-11 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary">
                    <icons.calendar className="size-5" aria-hidden="true" />
                  </span>
                  <div className="min-w-0 space-y-2">
                    <div className="flex flex-wrap items-center gap-2">
                      <CardTitle>
                        <h2 className="text-base leading-snug font-semibold break-words">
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
                    {booking.patientNote ? (
                      <p className="rounded-lg bg-muted/40 px-3 py-2 text-sm text-muted-foreground">
                        {booking.patientNote}
                      </p>
                    ) : null}
                  </div>
                </CardHeader>
              </Card>
            </Link>
          </li>
        ))}
      </ul>
      {(page > 1 || result.hasNext) && (
        <nav
          aria-label="Bookings pages"
          className="flex items-center justify-between gap-3 rounded-xl border border-border bg-muted/20 px-4 py-3"
        >
          {page > 1 ? (
            <Link
              className={cn(
                buttonVariants({ variant: "outline", size: "sm" }),
                "min-h-11 sm:min-h-8"
              )}
              href={`${routes.bookings.index}?page=${page - 1}`}
            >
              Previous
            </Link>
          ) : (
            <span />
          )}
          <span className="text-sm text-muted-foreground tabular-nums">
            Page {page}
          </span>
          {result.hasNext ? (
            <Link
              className={cn(
                buttonVariants({ variant: "outline", size: "sm" }),
                "min-h-11 sm:min-h-8"
              )}
              href={`${routes.bookings.index}?page=${page + 1}`}
            >
              Next
            </Link>
          ) : (
            <span />
          )}
        </nav>
      )}
    </div>
  )
}
