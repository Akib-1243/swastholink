import { useMutation } from "@tanstack/react-query"
import { replyToSupportTicket } from "../api/support-actions"

export function useReplyToSupportTicket() {
  return useMutation({
    mutationFn: ({ id, body }: { id: string; body: string }) =>
      replyToSupportTicket(id, { body }),
  })
}
