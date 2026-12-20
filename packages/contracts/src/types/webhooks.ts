export type WebhookDeliveryStatus = "pending" | "delivered" | "failed"

/** One delivery of one outbox event to one webhook subscription. */
export interface WebhookDelivery {
  readonly id: string
  readonly subscriptionId: string
  readonly outboxEventId: string
  readonly eventType: string | null
  readonly targetUrl: string | null
  readonly status: WebhookDeliveryStatus
  readonly attempts: number
  readonly responseCode: number | null
  readonly nextAttemptAt: string | null
  readonly deliveredAt: string | null
  readonly createdAt: string | null
}
