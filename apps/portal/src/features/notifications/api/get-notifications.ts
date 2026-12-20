import "server-only"
import type { AccountNotification, OffsetPage } from "@swastholink/contracts"
import { createServerApiClient } from "@/lib/api/server"
import { NOTIFICATIONS_PER_PAGE } from "../utils/notification-display"

export type NotificationsResult =
  | { readonly status: "ok"; readonly result: OffsetPage<AccountNotification> }
  | { readonly status: "error" }

/** The signed-in account's own notifications. */
export async function getNotifications(params: {
  page: number
  unread?: boolean
}): Promise<NotificationsResult> {
  try {
    const client = await createServerApiClient()
    const result = await client.sharedServices.notifications.list({
      status: params.unread ? "unread" : undefined,
      page: params.page,
      perPage: NOTIFICATIONS_PER_PAGE,
    })
    return {
      status: "ok",
      result: {
        ...result,
        data: result.data.map((notification) => ({
          ...notification,
          actionUrl: null,
        })),
      },
    }
  } catch {
    return { status: "error" }
  }
}
