import { apiClient } from "@/lib/api/client"
import type { AccountNotification } from "@swastholink/contracts"

/** Marks one of the signed-in account's notifications as read. */
export async function markNotificationRead(
  id: string
): Promise<AccountNotification> {
  const notification = await apiClient.sharedServices.notifications.markRead(id)
  return { ...notification, actionUrl: null }
}
