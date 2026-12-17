import { apiClient } from "@/lib/api/client"

/** Asks a provider for a service. */
export function createBooking(body: {
  patientId: string
  serviceOfferingId: string
  patientNote?: string | null
}): Promise<{ readonly id: string }> {
  return apiClient.healthcareAccess.bookings.create(body)
}
