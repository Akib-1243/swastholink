import "server-only"
import { ApiError } from "@swastholink/api-client"
import { createServerApiClient } from "@/lib/api/server"
import type { PatientAppointment } from "../types/patient-appointment"

export type AppointmentResult =
  | { readonly status: "ok"; readonly appointment: PatientAppointment }
  | { readonly status: "not-found" }
  | { readonly status: "error" }

/** One of the signed-in patient's own appointments. Someone else's is not found. */
export async function getAppointment(id: string): Promise<AppointmentResult> {
  try {
    const client = await createServerApiClient()
    const appointment =
      await client.careDelivery.slots.getMine<PatientAppointment>(id)
    return { status: "ok", appointment }
  } catch (error) {
    if (error instanceof ApiError && error.status === 404) {
      return { status: "not-found" }
    }
    return { status: "error" }
  }
}
