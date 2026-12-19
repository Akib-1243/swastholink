import { apiClient } from "@/lib/api/client"
import {
  bookSlotSchema,
  bookedSlotSchema,
  type BookSlotInput,
  type BookedSlot,
} from "../schemas/book-slot"

/**
 * Books a slot for the signed-in patient. The server takes the patient from the
 * session, so no patient id is sent.
 */
export async function bookAppointment(
  slotId: string,
  input: BookSlotInput
): Promise<BookedSlot> {
  const body = bookSlotSchema.parse(input)
  const answer = await apiClient.careDelivery.slots.book<unknown>(slotId, body)
  return bookedSlotSchema.parse(answer)
}
