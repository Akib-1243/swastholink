import "server-only"
import { ApiError } from "@swastholink/api-client"
import { isValidIdentifier } from "@swastholink/contracts"
import { createServerApiClient } from "@/lib/api/server"
import { getOwnPatientId } from "@/lib/clinical/patient-context"

export async function getConsultation(id: string) {
  if (!isValidIdentifier(id)) return null
  const patientId = await getOwnPatientId()
  if (!patientId) return null

  const client = await createServerApiClient()
  try {
    const result = await client.careDelivery.consultations.getById(id)
    return result.patientId === patientId ? result : null
  } catch (error) {
    if (error instanceof ApiError && [403, 404].includes(error.status))
      return null
    throw error
  }
}
