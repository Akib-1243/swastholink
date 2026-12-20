import "server-only"
import { ApiError } from "@swastholink/api-client"
import { createServerApiClient } from "@/lib/api/server"
import { getOwnPatientId } from "@/lib/clinical/patient-context"

export async function getPassport() {
  const patientId = await getOwnPatientId()
  if (!patientId) return null

  const client = await createServerApiClient()
  try {
    return {
      patientId,
      passport: await client.personalHealth.passport.get(patientId),
    }
  } catch (error) {
    if (error instanceof ApiError && error.status === 404)
      return { patientId, passport: null }
    throw error
  }
}
