import { useMutation } from "@tanstack/react-query"
import { createMessageThread } from "../api/messaging-actions"

export function useCreateMessageThread() {
  return useMutation({ mutationFn: createMessageThread })
}
