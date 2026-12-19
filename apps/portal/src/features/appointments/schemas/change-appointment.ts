import { appointmentVisitTypes } from "@swastholink/contracts"
import { z } from "zod"

/** What a patient may change on their own appointment. The time moves by rescheduling. */
export const editAppointmentSchema = z.object({
  version: z.number().int().min(1),
  reason: z.string().trim().max(1000).nullable(),
  visitType: z.enum(appointmentVisitTypes),
})

export type EditAppointmentInput = z.infer<typeof editAppointmentSchema>

export const rescheduleAppointmentSchema = z.object({
  version: z.number().int().min(1),
  slotId: z.guid(),
})

export type RescheduleAppointmentInput = z.infer<
  typeof rescheduleAppointmentSchema
>

export const cancelAppointmentSchema = z.object({
  reasonCode: z.string().max(64).optional(),
})

export const changedAppointmentSchema = z.object({
  id: z.guid(),
  version: z.number().int(),
  status: z.string(),
})

export type ChangedAppointment = z.infer<typeof changedAppointmentSchema>
