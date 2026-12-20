import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import { useMemo } from "react"
import { planActions } from "../api/plan-actions"

/** The same key the availability plan list reads, so every change refreshes it. */
const PLANS = ["provider", "availability-plan"] as const

/** The plan writes, bound to one workspace, so components never reach the API. */
export function usePlanCommands(workspaceId: string) {
  return useMemo(
    () => ({
      pause: (planId: string, version: number) =>
        planActions.pause(workspaceId, planId, version),
      resume: (planId: string, version: number) =>
        planActions.resume(workspaceId, planId, version),
      end: (planId: string, version: number) =>
        planActions.end(workspaceId, planId, version),
      setFee: (
        planId: string,
        body: Parameters<typeof planActions.setFee>[2]
      ) => planActions.setFee(workspaceId, planId, body),
      endRule: (planId: string, ruleId: string, from: string) =>
        planActions.endRule(workspaceId, planId, ruleId, from),
      block: (slotId: string, version: number) =>
        planActions.block(workspaceId, slotId, version),
      open: (slotId: string, version: number) =>
        planActions.open(workspaceId, slotId, version),
      cancel: (slotId: string, version: number) =>
        planActions.cancel(workspaceId, slotId, version),
    }),
    [workspaceId]
  )
}

export type PlanCommands = ReturnType<typeof usePlanCommands>

export function usePlanAction(workspaceId: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (run: () => Promise<unknown>) => run(),
    onSettled: () =>
      Promise.all([
        client.invalidateQueries({ queryKey: [...PLANS, workspaceId] }),
        client.invalidateQueries({
          queryKey: ["provider", "plan-slots", workspaceId],
        }),
      ]),
  })
}

export function usePlanSlots(
  workspaceId: string,
  planId: string,
  from: string,
  enabled: boolean
) {
  return useQuery({
    queryKey: ["provider", "plan-slots", workspaceId, planId, from],
    queryFn: () => planActions.listSlots(workspaceId, planId, from),
    enabled,
  })
}
