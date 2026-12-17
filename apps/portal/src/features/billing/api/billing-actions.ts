import { apiClient } from "@/lib/api/client"
import type { Payment } from "@swastholink/contracts"

/** Starts a payment against one of the signed-in patient's own invoices. */
export function createPaymentIntent(payload: {
  invoiceId: string
  amountMinor: number
  currency: string
  idempotencyKey: string
}): Promise<Payment> {
  return apiClient.finance.createPaymentIntent<Payment>(payload)
}
