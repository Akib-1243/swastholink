import { apiClient } from "@/lib/api/client"

export function generateScheduleSlots(input: {
  readonly workspaceId: string
  readonly planId: string
  readonly from: string
  readonly to: string
}) {
  return apiClient.careDelivery.slots.generateSlots<{ created: number }>(
    input.planId,
    { from: input.from, to: input.to },
    { query: { workspaceId: input.workspaceId } }
  )
}
