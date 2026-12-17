import { apiClient } from "@/lib/api/client"

export function listNotifications(page: number) {
  return apiClient.sharedServices.notifications.list({ page, perPage: 20 })
}

export function markNotificationRead(id: string) {
  return apiClient.sharedServices.notifications.markRead(id)
}
