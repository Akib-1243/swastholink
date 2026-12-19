import {
  Alert,
  AlertDescription,
  AlertTitle,
} from "@swastholink/ui/components/alert"
import { StatusBanner } from "@swastholink/ui/components/status-banner"
import { icons } from "@swastholink/ui/icons"
import { getOwnPatientId } from "@/lib/clinical/patient-context"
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
      <StatusBanner
        tone="info"
        title="You need an active patient profile before you can book a service."
      />
    )
  }

  if (offerings === null) {
    return (
      <Alert variant="destructive">
        <icons.alert aria-hidden="true" />
        <AlertTitle>The services on offer could not be loaded.</AlertTitle>
        <AlertDescription>Please try again.</AlertDescription>
      </Alert>
    )
  }

  return (
    <NewBookingForm
      patientId={patientId}
      offerings={offerings.map(({ id, name }) => ({ id, name }))}
    />
  )
}
