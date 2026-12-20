"use client"

import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import {
  listNotifications,
  markNotificationRead,
} from "../api/notification-requests"

const inboxKey = ["notification-inbox"] as const

export function useNotifications(page: number) {
  const queryClient = useQueryClient()
  const inbox = useQuery({
    queryKey: [...inboxKey, page],
    queryFn: () => listNotifications(page),
  })
  const markRead = useMutation({
    mutationFn: markNotificationRead,
    onSuccess: () => queryClient.invalidateQueries({ queryKey: inboxKey }),
  })

  return { inbox, markRead }
}
