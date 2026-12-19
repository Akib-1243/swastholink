import "server-only"
import type { OffsetPage, PatientAppointment } from "@swastholink/contracts"
import { createServerApiClient } from "@/lib/api/server"
import type { PatientDashboardSummary } from "../types/patient-dashboard"

export type Loaded<T> =
  | { readonly status: "ok"; readonly value: T }
  | { readonly status: "error" }

async function load<T>(read: () => Promise<T>): Promise<Loaded<T>> {
  try {
    return { status: "ok", value: await read() }
  } catch {
    return { status: "error" }
  }
}

/**
 * Everything the dashboard shows, read in parallel. Each part fails on its own,
 * so one refused call does not blank the whole page.
 */
export async function getDashboard() {
  const client = await createServerApiClient()
  const [summary, upcoming, past] = await Promise.all([
    load(() =>
      client.analytics.dashboards.patient<PatientDashboardSummary>()
    ),
    load(() =>
      client.careDelivery.slots.mine<OffsetPage<PatientAppointment>>({
        when: "upcoming",
        perPage: 3,
      })
    ),
    load(() =>
      client.careDelivery.slots.mine<OffsetPage<PatientAppointment>>({
        when: "past",
        perPage: 50,
      })
    ),
  ])
  return { summary, upcoming, past }
}
