import "server-only"
import { createServerApiClient } from "@/lib/api/server"
import { getOwnPatientId } from "@/lib/clinical/patient-context"

export async function getTimeline(page: number) {
  const patientId = await getOwnPatientId()
  if (!patientId) return null

  const client = await createServerApiClient()
  return client.personalHealth.timeline.list(patientId, { page, perPage: 20 })
}
