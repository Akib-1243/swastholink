import {
  Alert,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"
import { buttonVariants } from "@swastholink/ui/components/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { icons } from "@swastholink/ui/icons"
import { cn } from "@swastholink/ui/lib/utils"
import Link from "next/link"
import { routes } from "@/config/routes"
import { siteConfig } from "@/config/site"
import { getAvailableSlots } from "../api/get-available-slots"
import { formatAppointmentTime } from "../utils/appointment-display"
import { BookAppointmentButton } from "./book-appointment-button"

export async function AvailableSlotList({
  patientId,
  professionalId,
  day,
}: {
  readonly patientId: string | null
  readonly professionalId: string | null
  readonly day?: string
}) {
  if (professionalId === null) {
    return (
      <EmptyState
        icon="calendar"
        title="Choose a doctor first"
        description="Find a doctor in the public directory and press Book a visit. Their free times will show here."
        action={
          <a
            className={cn(
              buttonVariants({ size: "sm" }),
              "min-h-11 sm:min-h-8"
            )}
            href={`${siteConfig.webUrl}/professionals`}
          >
            Find a doctor
          </a>
        }
      />
    )
  }

  const outcome = await getAvailableSlots({ professionalId, day })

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
        description="This doctor has no free times on this day. Try another day from their profile."
      />
    )
  }

  return (
    <ul className="space-y-3">
      {data.map((slot) => (
        <li key={slot.id}>
          <Card
            size="sm"
            className="border border-border/70 bg-card/90 shadow-sm"
          >
            <CardHeader className="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4">
              <span className="mt-0.5 flex size-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                <icons.calendar className="size-5" aria-hidden="true" />
              </span>
              <div className="min-w-0 space-y-2">
                <CardTitle>
                  <h2 className="break-words text-lg font-semibold leading-snug">
                    {formatAppointmentTime(slot.startsAt)}
                  </h2>
                </CardTitle>
                <CardDescription>
                  {slot.available === 0
                    ? "This time is already taken."
                    : "Free to book."}
                </CardDescription>
              </div>
            </CardHeader>
            {patientId !== null && slot.available > 0 ? (
              <CardContent className="border-t border-border/70 pt-4">
                <BookAppointmentButton slot={slot} />
              </CardContent>
            ) : null}
          </Card>
        </li>
      ))}
    </ul>
  )
}
