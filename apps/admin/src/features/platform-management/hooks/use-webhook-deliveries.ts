"use client"

import type { WebhookDeliveryStatus } from "@swastholink/contracts"
import {
  keepPreviousData,
  useMutation,
  useQuery,
  useQueryClient,
} from "@tanstack/react-query"
import {
  listWebhookDeliveries,
  retryWebhookDelivery,
} from "../api/webhook-deliveries"

const KEY = ["admin", "webhook-deliveries"] as const

export function useWebhookDeliveries(
  status: "" | WebhookDeliveryStatus,
  page: number,
  perPage: number
) {
  return useQuery({
    queryKey: [...KEY, status, page, perPage],
    queryFn: () =>
      listWebhookDeliveries({ ...(status ? { status } : {}), page, perPage }),
    placeholderData: keepPreviousData,
  })
}

export function useRetryWebhookDelivery() {
  const client = useQueryClient()
  return useMutation({
    mutationFn: retryWebhookDelivery,
    onSuccess: () => {
      void client.invalidateQueries({ queryKey: KEY })
    },
  })
}
