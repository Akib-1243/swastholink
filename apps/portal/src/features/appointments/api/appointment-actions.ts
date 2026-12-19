import { apiClient } from "@/lib/api/client"
import {
  cancelAppointmentSchema,
  changedAppointmentSchema,
  editAppointmentSchema,
  rescheduleAppointmentSchema,
  type ChangedAppointment,
  type EditAppointmentInput,
  type RescheduleAppointmentInput,
} from "../schemas/change-appointment"

/** Cancels the patient's own appointment. The record stays, marked cancelled. */
export async function cancelAppointment(
  id: string,
  reasonCode?: string
): Promise<ChangedAppointment> {
  const body = cancelAppointmentSchema.parse({ reasonCode })
  const answer = await apiClient.careDelivery.slots.cancelMine<unknown>(
    id,
    body
  )
  return changedAppointmentSchema.parse(answer)
}

/** Changes the reason or visit type of the patient's own appointment. */
export async function updateAppointment(
  id: string,
  input: EditAppointmentInput
): Promise<ChangedAppointment> {
  const body = editAppointmentSchema.parse(input)
  const answer = await apiClient.careDelivery.slots.updateMine<unknown>(id, {
    ...body,
    reason: body.reason === "" ? null : body.reason,
  })
  return changedAppointmentSchema.parse(answer)
}

/** Moves the patient's own appointment to another open time. Returns the new appointment. */
export async function rescheduleAppointment(
  id: string,
  input: RescheduleAppointmentInput
): Promise<ChangedAppointment> {
  const body = rescheduleAppointmentSchema.parse(input)
  const answer = await apiClient.careDelivery.slots.rescheduleMine<unknown>(
    id,
    body
  )
  return changedAppointmentSchema.parse(answer)
}
