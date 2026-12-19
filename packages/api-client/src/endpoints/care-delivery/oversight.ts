import { assertIdentifier } from "@swastholink/contracts"
import type {
  AppointmentStatus,
  OffsetPage,
  PlatformAppointment,
  PlatformBooking,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"

export interface OversightFilters {
  readonly page?: number
  readonly status?: string
  readonly workspaceId?: string
}

function query(filters: OversightFilters) {
  return {
    page: filters.page ?? 1,
    status: filters.status,
    workspaceId:
      filters.workspaceId === undefined
        ? undefined
        : assertIdentifier(filters.workspaceId),
  }
}

/**
 * Appointments and bookings across every workspace, for platform staff with
 * `operations.read`. Read-only: staff cannot change them.
 */
export function createCareOversightEndpoints(transport: Transport) {
  return {
    appointments: (
      filters: OversightFilters & { readonly status?: AppointmentStatus } = {}
    ) =>
      transport.get<OffsetPage<PlatformAppointment>>(
        "/api/v1/platform/appointments",
        {
          query: query(filters),
        }
      ),
    bookings: (filters: OversightFilters = {}) =>
      transport.get<OffsetPage<PlatformBooking>>("/api/v1/platform/bookings", {
        query: query(filters),
      }),
  }
}
