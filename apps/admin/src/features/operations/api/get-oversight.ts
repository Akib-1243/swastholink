import { apiClient } from "@/lib/api/client"

/** Appointments across every workspace. Read-only; Laravel checks `operations.read`. */
export function getAppointments(page: number, status?: string) {
  return apiClient.careDelivery.oversight.appointments({
    page,
    ...(status ? { status: status as never } : {}),
  })
}

/** Service and package bookings across every workspace. Read-only. */
export function getBookings(page: number, status?: string) {
  return apiClient.careDelivery.oversight.bookings({
    page,
    ...(status ? { status } : {}),
  })
}
