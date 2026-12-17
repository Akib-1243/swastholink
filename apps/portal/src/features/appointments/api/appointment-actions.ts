import { apiClient } from "@/lib/api/client"
import type { Appointment } from "./get-appointments"

/** Cancels an appointment the patient booked. */
export function cancelAppointment(
  id: string,
  version: number
): Promise<Appointment> {
  return apiClient.careDelivery.appointments.cancel<Appointment>(id, {
    version,
  })
}

/** Confirms an appointment the patient booked. */
export function confirmAppointment(
  id: string,
  version: number
): Promise<Appointment> {
  return apiClient.careDelivery.appointments.confirm<Appointment>(id, {
    version,
  })
}
