import { apiClient } from "@/lib/api/client"
import type { Appointment } from "./get-appointments"

/** Books a slot for the signed-in patient. */
export function bookAppointment(
  patientId: string,
  scheduleId: string
): Promise<Appointment> {
  return apiClient.careDelivery.appointments.create<Appointment>({
    patientId,
    scheduleId,
  })
}
