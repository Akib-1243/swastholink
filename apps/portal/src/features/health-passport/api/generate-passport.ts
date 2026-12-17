import { apiClient } from "@/lib/api/client"

export function generatePassport(patientId: string) {
  return apiClient.personalHealth.passport.generate(patientId)
}
