import {
  appointmentStatuses,
  appointmentVisitTypes,
  recordSharingOutcomes,
} from "@swastholink/contracts"
import { z } from "zod"

/**
 * What the booking form sends. `shareRecord` is the "share my health record"
 * box: it starts unticked, and only the patient's own tick turns it on.
 */
export const bookSlotSchema = z.object({
  shareRecord: z.boolean(),
  reason: z.string().trim().max(1000).optional(),
  visitType: z.enum(appointmentVisitTypes).optional(),
})

export type BookSlotInput = z.infer<typeof bookSlotSchema>

export const bookedSlotSchema = z.object({
  id: z.guid(),
  status: z.enum(appointmentStatuses),
  recordSharing: z.enum(recordSharingOutcomes),
})

export type BookedSlot = z.infer<typeof bookedSlotSchema>
