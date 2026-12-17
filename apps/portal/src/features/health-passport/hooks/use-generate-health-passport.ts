import { useMutation } from "@tanstack/react-query"
import { generateHealthPassport } from "../api/generate-health-passport"

export function useGenerateHealthPassport(patientId: string) {
  return useMutation({
    mutationFn: () => generateHealthPassport(patientId),
  })
}
