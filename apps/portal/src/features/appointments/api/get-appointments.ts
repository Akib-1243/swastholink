import "server-only"
import type { OffsetPage } from "@swastholink/contracts"
import { createServerApiClient } from "@/lib/api/server"
import type { PatientAppointment } from "../types/patient-appointment"
import { APPOINTMENTS_PER_PAGE } from "../utils/appointment-display"

export type Appointment = PatientAppointment

export type AppointmentListResult =
  | { readonly status: "ok"; readonly result: OffsetPage<Appointment> }
  | { readonly status: "error" }

/**
 * The signed-in patient's own appointments. The server takes the patient from
 * the session, so no patient id is sent.
 */
export async function getAppointments(params: {
  page: number
  status?: string
  when?: "upcoming" | "past"
}): Promise<AppointmentListResult> {
  try {
    const client = await createServerApiClient()
    const result = await client.careDelivery.slots.mine<
      OffsetPage<Appointment>
    >({
      page: params.page,
      perPage: APPOINTMENTS_PER_PAGE,
      status: params.status,
      when: params.when,
    })
    return { status: "ok", result }
  } catch {
    return { status: "error" }
  }
}
