import { assertIdentifier, clampPageSize } from "@swastholink/contracts"
import type {
  AccessOrder,
  OffsetPage,
  OrderStatus,
  PagePaginationParams,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import type { ResponseValidator } from "../../transport/response"

const BASE_PATH = "/api/v1/healthcare-access/orders"

function path(id: string): string {
  return `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}`
}

/** One line on an order. The line total is worked out by the server. */
export interface AccessOrderItemInput {
  readonly serviceId?: string | null
  readonly description: string
  readonly quantity: number
  readonly unitPriceMinor: number
}

/**
 * A patient's own orders. The registry defines list, read and create, so
 * there is no update call here.
 */
export function createHealthcareOrdersEndpoints(transport: Transport) {
  return {
    list<TResult = OffsetPage<AccessOrder>>(
      params?: PagePaginationParams & { status?: OrderStatus },
      options?: { readonly validate?: ResponseValidator<TResult> }
    ): Promise<TResult> {
      return transport.get<TResult>(BASE_PATH, {
        query: { ...params, perPage: clampPageSize(params?.perPage) },
        ...(options?.validate ? { validate: options.validate } : {}),
      })
    },

    getById<TResult = AccessOrder>(
      id: string,
      options?: { readonly validate?: ResponseValidator<TResult> }
    ): Promise<TResult> {
      return transport.get<TResult>(path(id), {
        ...(options?.validate ? { validate: options.validate } : {}),
      })
    },

    create(body: {
      patientId: string
      workspaceId: string
      orderedAt?: string
      items: readonly AccessOrderItemInput[]
    }): Promise<AccessOrder> {
      return transport.post<AccessOrder>(BASE_PATH, { body })
    },
  }
}
