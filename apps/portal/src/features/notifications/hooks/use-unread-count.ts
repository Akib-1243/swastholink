"use client"

import { useQuery } from "@tanstack/react-query"
import { countUnreadNotifications } from "../api/notification-requests"

/** The unread count, refreshed every minute while the page is open. */
export function useUnreadCount() {
  return useQuery({
    queryKey: ["notification-unread-count"],
    queryFn: countUnreadNotifications,
    refetchInterval: 60_000,
  })
}
