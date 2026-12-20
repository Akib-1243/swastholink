import type { WebhookDeliveryStatus } from "@swastholink/contracts"
import { apiClient } from "@/lib/api/client"

export function listWebhookDeliveries(params: {
  readonly status?: WebhookDeliveryStatus
  readonly page: number
  readonly perPage: number
}) {
  return apiClient.sharedServices.webhooks.deliveries.list(params)
}

export function retryWebhookDelivery(id: string) {
  return apiClient.sharedServices.webhooks.deliveries.retry(id)
}
