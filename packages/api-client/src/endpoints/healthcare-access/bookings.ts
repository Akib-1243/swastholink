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
 * Bookings. Without `workspaceId` the signed-in patient's own; with it, the
 * bookings that workspace serves, for someone who works there.
 *
 * The provider confirms, completes and records a no-show; the patient cancels.
 * Every change names the version the caller read, so two people acting at once
 * cannot silently overwrite one another.
 */
export function createHealthcareBookingsEndpoints(transport: Transport) {
  const change = (
    id: string,
    step: "confirm" | "complete" | "cancel" | "no-show",
    version: number
  ) => transport.post<Booking>(`${path(id)}/${step}`, { body: { version } })

  return {
    list<TResult = OffsetPage<Booking>>(
      params?: PagePaginationParams & {
        status?: BookingStatus
        workspaceId?: string
      },
      options?: { readonly validate?: ResponseValidator<TResult> }
    ): Promise<TResult> {
      return transport.get<TResult>(BASE_PATH, {
        query: { ...params, perPage: clampPageSize(params?.perPage) },
        ...(options?.validate ? { validate: options.validate } : {}),
      })
    },

    getById<TResult = Booking>(
      id: string,
      options?: {
        readonly validate?: ResponseValidator<TResult>
        readonly workspaceId?: string
      }
    ): Promise<TResult> {
      return transport.get<TResult>(path(id), {
        ...(options?.workspaceId
          ? { query: { workspaceId: assertIdentifier(options.workspaceId) } }
          : {}),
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

    /** The provider accepts the booking. */
    confirm: (id: string, version: number) => change(id, "confirm", version),
    /** The visit happened. */
    complete: (id: string, version: number) => change(id, "complete", version),
    /** The booking will not go ahead. */
    cancel: (id: string, version: number) => change(id, "cancel", version),
    /** The patient did not come. */
    noShow: (id: string, version: number) => change(id, "no-show", version),
  }
}
