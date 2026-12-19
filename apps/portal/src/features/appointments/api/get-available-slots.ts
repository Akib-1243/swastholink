import "server-only"
import type { OffsetPage } from "@swastholink/contracts"
import { createServerApiClient } from "@/lib/api/server"
import type { ScheduleSlot } from "../types/schedule-slot"

export type { ScheduleSlot }

export type ScheduleListResult =
  | { readonly status: "ok"; readonly result: OffsetPage<ScheduleSlot> }
  | { readonly status: "error" }

/** One professional's open times on one day (Bangladesh time), nearest first. */
export async function getAvailableSlots(params: {
  professionalId: string
  day?: string
}): Promise<ScheduleListResult> {
  try {
    const client = await createServerApiClient()
    const result = await client.careDelivery.slots.listForProfessional<
      OffsetPage<ScheduleSlot>
    >(params.professionalId, { date: params.day, perPage: 50 })
    return { status: "ok", result }
  } catch {
    return { status: "error" }
  }
}
