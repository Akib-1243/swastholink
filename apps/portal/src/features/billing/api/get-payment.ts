import "server-only"
import type { Payment } from "@swastholink/contracts"
import { createServerApiClient } from "@/lib/api/server"

export type PaymentResult =
  | { readonly status: "ok"; readonly payment: Payment }
  | { readonly status: "error" }

/** One of the signed-in patient's own payments. */
export async function getPayment(id: string): Promise<PaymentResult> {
  try {
    const client = await createServerApiClient()
    const payment = await client.finance.getPayment<Payment>(id)
    return { status: "ok", payment }
  } catch {
    return { status: "error" }
  }
}
