import "server-only"
import { createServerApiClient } from "@/lib/api/server"
import { getOwnPatientId } from "@/lib/clinical/patient-context"
import {
  parseBookingDetail,
  parseBookingList,
  type BookingItem,
} from "../schemas/bookings"

const PER_PAGE = 20

/**
 * The signed-in patient's own bookings. A patient with no profile has nothing
 * to list, so the page shows its empty state.
 */
export async function getBookings(page: number): Promise<{
  readonly data: readonly BookingItem[]
  readonly hasNext: boolean
} | null> {
  const patientId = await getOwnPatientId()
  if (patientId === null) return null

  const client = await createServerApiClient()

  return client.healthcareAccess.bookings.list(
    { page, perPage: PER_PAGE },
    { validate: (payload) => parseBookingList(payload, page, PER_PAGE) }
  )
}

/** One booking of the signed-in patient. */
export async function getBooking(id: string): Promise<BookingItem | null> {
  const patientId = await getOwnPatientId()
  if (patientId === null) return null

  const client = await createServerApiClient()

  return client.healthcareAccess.bookings.getById(id, {
    validate: parseBookingDetail,
  })
}
