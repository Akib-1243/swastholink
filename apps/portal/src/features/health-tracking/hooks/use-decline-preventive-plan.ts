import { useMutation } from "@tanstack/react-query"
import { declinePreventivePlan } from "../api/preventive-actions"

export function useDeclinePreventivePlan() {
  return useMutation({
    mutationFn: ({
      id,
      version,
    }: {
      readonly id: string
      readonly version: number
    }) => declinePreventivePlan(id, version),
  })
}
