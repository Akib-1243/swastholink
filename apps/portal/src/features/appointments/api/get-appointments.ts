import "server-only"
import type { OffsetPage } from "@swastholink/contracts"
import { createServerApiClient } from "@/lib/api/server"
import { getOwnPatientId } from "@/lib/clinical/patient-context"
import { APPOINTMENTS_PER_PAGE } from "../utils/appointment-display"

export interface Appointment {
  readonly id: string
  readonly version: number
  readonly patientId: string
  readonly status: "pending" | "confirmed" | "cancelled"
  readonly startsAt: string
  readonly booked: boolean
  readonly available: boolean
}

export type AppointmentListResult =
  | { readonly status: "ok"; readonly result: OffsetPage<Appointment> }
  | { readonly status: "error" }

/** The signed-in patient's own appointments. */
export async function getAppointments(params: {
  page: number
  status?: string
  upcoming?: boolean
}): Promise<AppointmentListResult> {
  try {
    const patientId = await getOwnPatientId()
    if (patientId === null) {
      return { status: "error" }
    }

    const client = await createServerApiClient()
    const result = await client.careDelivery.appointments.list<OffsetPage<Appointment>>({
      patientId,
      page: params.page,
      perPage: APPOINTMENTS_PER_PAGE,
      status: params.status,
      upcoming: params.upcoming,
    })
    return { status: "ok", result }
  } catch {
    return { status: "error" }
  }
}
