import "server-only"
import { createServerApiClient } from "@/lib/api/server"
import { getOwnPatientId } from "@/lib/clinical/patient-context"
import {
  parseOrderDetail,
  parseOrderList,
  type OrderItem,
} from "../schemas/orders"

const PER_PAGE = 20

/**
 * The signed-in patient's own orders. A patient with no profile has nothing to
 * list, so the page shows its empty state.
 */
export async function getOrders(page: number): Promise<{
  readonly data: readonly OrderItem[]
  readonly hasNext: boolean
} | null> {
  const patientId = await getOwnPatientId()
  if (patientId === null) return null

  const client = await createServerApiClient()

  return client.healthcareAccess.orders.list(
    { page, perPage: PER_PAGE },
    { validate: (payload) => parseOrderList(payload, page, PER_PAGE) }
  )
}

/** One order of the signed-in patient, with its lines. */
export async function getOrder(id: string): Promise<OrderItem | null> {
  const patientId = await getOwnPatientId()
  if (patientId === null) return null

  const client = await createServerApiClient()

  return client.healthcareAccess.orders.getById(id, {
    validate: parseOrderDetail,
  })
}
