import { getOwnPatientId } from "@/lib/clinical/patient-context"
import { QueryProvider } from "@/providers/query-provider"
import { getOfferings } from "../api/get-offerings"
import { NewBookingForm } from "./new-booking-form"

/**
 * The booking form needs the patient's own profile and the services on offer.
 * A patient without a profile cannot book, so the page says so.
 */
export async function NewBooking() {
  const [patientId, offerings] = await Promise.all([
    getOwnPatientId(),
    getOfferings().catch(() => null),
  ])

  if (patientId === null) {
    return (
      <p className="text-sm text-muted-foreground">
        You need an active patient profile before you can book a service.
      </p>
    )
  }

  if (offerings === null) {
    return (
      <p role="alert" className="text-sm text-destructive">
        The services on offer could not be loaded. Please try again.
      </p>
    )
  }

  return (
    <QueryProvider>
      <NewBookingForm
        patientId={patientId}
        offerings={offerings.map(({ id, name }) => ({ id, name }))}
      />
    </QueryProvider>
  )
}
