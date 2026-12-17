import "server-only"
import type { OffsetPage } from "@swastholink/contracts"
import { createServerApiClient } from "@/lib/api/server"
import type { ScheduleSlot } from "../types/schedule-slot"

export type { ScheduleSlot }

export type ScheduleListResult =
  | { readonly status: "ok"; readonly result: OffsetPage<ScheduleSlot> }
  | { readonly status: "error" }

/** The available slots a patient may book, nearest first. */
export async function getAvailableSlots(params: {
  day?: string
  workspaceId?: string
}): Promise<ScheduleListResult> {
  try {
    const client = await createServerApiClient()
    const result = await client.careDelivery.scheduling.list<
      OffsetPage<ScheduleSlot>
    >({
      available: true,
      day: params.day,
      workspaceId: params.workspaceId,
      perPage: 50,
    })
    return { status: "ok", result }
  } catch {
    return { status: "error" }
  }
}
