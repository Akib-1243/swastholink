import { apiClient } from "@/lib/api/client"
import type { PlanFeeVisitType, PlanSlot } from "../types/plan-controls"

const slots = apiClient.careDelivery.slots

export const planActions = {
  pause: (workspaceId: string, planId: string, version: number) =>
    slots.pausePlan(workspaceId, planId, version),
  resume: (workspaceId: string, planId: string, version: number) =>
    slots.resumePlan(workspaceId, planId, version),
  end: (workspaceId: string, planId: string, version: number) =>
    slots.endPlan(workspaceId, planId, version),
  setFee: (
    workspaceId: string,
    planId: string,
    body: {
      version: number
      visitType: PlanFeeVisitType
      amountMinor: number
      followUpValidDays: number | null
    }
  ) => slots.setPlanFee(workspaceId, planId, body),
  endRule: (
    workspaceId: string,
    planId: string,
    ruleId: string,
    from: string
  ) => slots.endRule(workspaceId, planId, ruleId, from),
  listSlots: (workspaceId: string, planId: string, from: string) =>
    slots
      .listPlanSlots<{ data: readonly PlanSlot[] }>(workspaceId, planId, {
        from,
        days: 7,
      })
      .then((page) => page.data),
  block: (workspaceId: string, slotId: string, version: number) =>
    slots.blockSlot(workspaceId, slotId, version),
  open: (workspaceId: string, slotId: string, version: number) =>
    slots.openSlot(workspaceId, slotId, version),
  cancel: (workspaceId: string, slotId: string, version: number) =>
    slots.cancelSlot(workspaceId, slotId, version),
}
