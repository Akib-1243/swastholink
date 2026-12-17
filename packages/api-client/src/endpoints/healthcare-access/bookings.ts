import { assertIdentifier, clampPageSize } from "@swastholink/contracts"
import type {
  Booking,
  BookingStatus,
  OffsetPage,
  PagePaginationParams,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import type { ResponseValidator } from "../../transport/response"

const BASE_PATH = "/api/v1/healthcare-access/bookings"

function path(id: string): string {
  return `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}`
}

/**
 * A patient's own bookings. The registry defines list, read and create, so
 * there is no amend call here.
 */
export function createHealthcareBookingsEndpoints(transport: Transport) {
  return {
    list<TResult = OffsetPage<Booking>>(
      params?: PagePaginationParams & { status?: BookingStatus },
      options?: { readonly validate?: ResponseValidator<TResult> }
    ): Promise<TResult> {
      return transport.get<TResult>(BASE_PATH, {
        query: { ...params, perPage: clampPageSize(params?.perPage) },
        ...(options?.validate ? { validate: options.validate } : {}),
      })
    },

    getById<TResult = Booking>(
      id: string,
      options?: { readonly validate?: ResponseValidator<TResult> }
    ): Promise<TResult> {
      return transport.get<TResult>(path(id), {
        ...(options?.validate ? { validate: options.validate } : {}),
      })
    },

    create(body: {
      patientId: string
      serviceOfferingId?: string | null
      appointmentId?: string | null
      patientNote?: string | null
    }): Promise<Booking> {
      return transport.post<Booking>(BASE_PATH, { body })
    },
  }
}
