import { useMutation } from "@tanstack/react-query"
import { createSupportTicket } from "../api/support-actions"

export function useCreateSupportTicket() {
  return useMutation({ mutationFn: createSupportTicket })
}
