import { useMutation } from "@tanstack/react-query"
import { markNotificationRead } from "../api/notification-actions"

export function useMarkNotificationRead() {
  return useMutation({ mutationFn: markNotificationRead })
}
