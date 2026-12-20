import { useMutation } from "@tanstack/react-query"
import { changeDose, type DoseStep } from "../api/dose-actions"

export function useChangeDose(id: string, version: number) {
  return useMutation({
    mutationFn: (step: DoseStep) => changeDose(id, version, step),
  })
}
