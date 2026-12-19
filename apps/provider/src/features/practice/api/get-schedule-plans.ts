import { apiClient } from "@/lib/api/client"
import { schedulePlansResponseSchema } from "../schemas/schedule-plan"

export async function getSchedulePlans(workspaceId: string) {
  const response =
    await apiClient.careDelivery.slots.listPlans<unknown>({
      query: { workspaceId },
    })
  return schedulePlansResponseSchema.parse(response).data
}
