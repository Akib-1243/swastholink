import {
  Alert,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"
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
import { getAvailableSlots } from "../api/get-available-slots"
import { formatAppointmentTime } from "../utils/appointment-display"
import { BookAppointmentButton } from "./book-appointment-button"

export async function AvailableSlotList({
  patientId,
  day,
}: {
  readonly patientId: string | null
  readonly day?: string
}) {
  const outcome = await getAvailableSlots({ day })

  if (outcome.status === "error") {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>Available times could not be loaded</AlertTitle>
        <AlertDescription className="space-y-3">
          <p>Access may be restricted or the service may be unavailable.</p>
          <Link
            className={cn(
              buttonVariants({ variant: "outline", size: "sm" }),
              "min-h-11 sm:min-h-8"
            )}
            href={routes.appointments.book}
          >
            Try again
          </Link>
        </AlertDescription>
      </Alert>
    )
  }

  const { data } = outcome.result

  if (data.length === 0) {
    return (
      <EmptyState
        icon="calendar"
        title="No times available"
        description="There are no free appointment times yet. Please check again later."
      />
    )
  }

  return (
    <ul className="space-y-3">
      {data.map((slot) => (
        <li key={slot.id}>
          <Card size="sm">
            <CardHeader>
              <CardTitle>
                <h2 className="break-words">
                  {formatAppointmentTime(slot.startsAt)}
                </h2>
              </CardTitle>
              <CardDescription>
                {slot.booked
                  ? "This time is already taken."
                  : "Free to book."}
              </CardDescription>
              {patientId !== null && !slot.booked ? (
                <BookAppointmentButton patientId={patientId} slot={slot} />
              ) : null}
            </CardHeader>
          </Card>
        </li>
      ))}
    </ul>
  )
}
