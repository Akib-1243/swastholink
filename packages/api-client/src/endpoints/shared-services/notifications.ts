import { assertIdentifier, clampPageSize } from "@swastholink/contracts"
import type {
  Notification,
  NotificationCategory,
  OffsetPage,
  PagePaginationParams,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"

const BASE_PATH = "/api/v1/shared-services/notifications"

function path(id: string): string {
  return `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}`
}

export function createSharedNotificationsEndpoints(transport: Transport) {
  return {
    /** Newest first. The total of `status: "unread"` is the unread count. */
    list(
      params: PagePaginationParams & {
        category?: NotificationCategory
        status?: "unread" | "read"
      } = {}
    ): Promise<OffsetPage<Notification>> {
      return transport.get<OffsetPage<Notification>>(BASE_PATH, {
        query: { ...params, perPage: clampPageSize(params.perPage) },
      })
    },

    getById(id: string): Promise<Notification> {
      return transport.get<Notification>(path(id))
    },

    /** Safe to repeat. */
    markRead(id: string): Promise<Notification> {
      return transport.post<Notification>(`${path(id)}/read`)
    },
  }
}
