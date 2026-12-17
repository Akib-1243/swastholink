import "server-only"
import { createServerApiClient } from "@/lib/api/server"
import { getOwnPatientId } from "@/lib/clinical/patient-context"

export async function getHealthOverview() {
  const patientId = await getOwnPatientId()
  if (!patientId) return null
  const client = await createServerApiClient()
  return client.personalHealth.profile.get(patientId)
}
