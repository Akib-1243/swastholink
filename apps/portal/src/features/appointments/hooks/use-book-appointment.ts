import { useMutation } from "@tanstack/react-query"
import { bookAppointment } from "../api/book-appointment"

export function useBookAppointment() {
  return useMutation({
    mutationFn: ({ patientId, slotId }: { patientId: string; slotId: string }) =>
      bookAppointment(patientId, slotId),
  })
}
