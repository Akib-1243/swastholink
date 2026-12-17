import { apiClient } from "@/lib/api/client"

/**
 * Replaces the patient's passport with today's summary. The backend decides
 * which records the patient may include.
 */
export function generateHealthPassport(patientId: string) {
  return apiClient.personalHealth.passport.generate(patientId)
}
