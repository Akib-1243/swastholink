import { useMutation } from "@tanstack/react-query"
import { bookAppointment } from "../api/book-appointment"
import type { BookSlotInput } from "../schemas/book-slot"

export function useBookAppointment() {
  return useMutation({
    mutationFn: ({ slotId, ...input }: BookSlotInput & { slotId: string }) =>
      bookAppointment(slotId, input),
  })
}
