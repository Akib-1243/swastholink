import { assertIdentifier, clampPageSize } from "@swastholink/contracts"
import type {
  OffsetPage,
  PagePaginationParams,
  Reservation,
  ReservationStatus,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import type { ResponseValidator } from "../../transport/response"

const BASE_PATH = "/api/v1/healthcare-access/reservations"

function path(id: string): string {
  return `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}`
}

/**
 * The place a patient holds for a short time while they pay.
 *
 * The provider uses the hold once a booking has taken the place; the holder
 * may release it before then. Every change names the version the caller read.
 */
export function createHealthcareReservationsEndpoints(transport: Transport) {
  const change = (id: string, step: "use" | "release", version: number) =>
    transport.post<Reservation>(`${path(id)}/${step}`, { body: { version } })

  return {
    list<TResult = OffsetPage<Reservation>>(
      params?: PagePaginationParams & { status?: ReservationStatus },
      options?: { readonly validate?: ResponseValidator<TResult> }
    ): Promise<TResult> {
      return transport.get<TResult>(BASE_PATH, {
        query: { ...params, perPage: clampPageSize(params?.perPage) },
        ...(options?.validate ? { validate: options.validate } : {}),
      })
    },

    getById<TResult = Reservation>(
      id: string,
      options?: { readonly validate?: ResponseValidator<TResult> }
    ): Promise<TResult> {
      return transport.get<TResult>(path(id), {
        ...(options?.validate ? { validate: options.validate } : {}),
      })
    },

    /** A booking took the held place. */
    use: (id: string, version: number) => change(id, "use", version),
    /** The hold was given up before it was used. */
    release: (id: string, version: number) => change(id, "release", version),
    /** Holds places in an open window for a few minutes. */
    create: <T = unknown>(body: {
      availabilityId: string
      quantity?: number
    }) => transport.post<T>(BASE_PATH, { body }),
  }
}
