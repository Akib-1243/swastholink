import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query"
import { generateScheduleSlots } from "../api/generate-schedule-slots"
import { getSchedulePlans } from "../api/get-schedule-plans"
import { saveWeeklySchedule } from "../api/save-weekly-schedule"
import type { SchedulePlan } from "../schemas/schedule-plan"
import type { WeeklyHours } from "@/lib/utils/weekly-hours"

const queryKey = ["provider-schedule-plans"]

export function useSchedulePlans(workspaceId: string) {
  return useQuery({
    queryKey: [...queryKey, workspaceId],
    queryFn: () => getSchedulePlans(workspaceId),
    enabled: Boolean(workspaceId),
  })
}

export function useSaveWeeklySchedule(workspaceId: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (input: {
      readonly plan: SchedulePlan | null
      readonly hours: WeeklyHours
      readonly slotMinutes: number
      readonly validFrom: string
    }) => saveWeeklySchedule({ ...input, workspaceId }),
    onSettled: () =>
      client.invalidateQueries({ queryKey: [...queryKey, workspaceId] }),
  })
}

export function useGenerateScheduleSlots(workspaceId: string) {
  const client = useQueryClient()
  return useMutation({
    mutationFn: (input: {
      readonly planId: string
      readonly from: string
      readonly to: string
    }) => generateScheduleSlots({ ...input, workspaceId }),
    onSuccess: () =>
      client.invalidateQueries({ queryKey: [...queryKey, workspaceId] }),
  })
}
