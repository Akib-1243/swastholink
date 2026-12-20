import { apiClient } from "@/lib/api/client"

export function listNotifications(page: number) {
  return apiClient.sharedServices.notifications.list({ page, perPage: 20 })
}

export function markNotificationRead(id: string) {
  return apiClient.sharedServices.notifications.markRead(id)
}

/** How many notifications are unread: the total of one page of unread ones. */
export async function countUnreadNotifications(): Promise<number> {
  const page = await apiClient.sharedServices.notifications.list({
    status: "unread",
    page: 1,
    perPage: 1,
  })
  return page.meta.total
}
