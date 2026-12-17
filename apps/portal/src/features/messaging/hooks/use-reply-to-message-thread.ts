import { useMutation } from "@tanstack/react-query"
import { replyToMessageThread } from "../api/messaging-actions"

export function useReplyToMessageThread() {
  return useMutation({
    mutationFn: ({ id, body }: { id: string; body: string }) =>
      replyToMessageThread(id, { body }),
  })
}
