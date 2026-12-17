import { apiClient } from "@/lib/api/client"
import type { AccountNotification } from "@swastholink/contracts"

/** Marks one of the signed-in account's notifications as read. */
export function markNotificationRead(id: string): Promise<AccountNotification> {
  return apiClient.sharedServices.notifications.markRead<AccountNotification>(id)
}
