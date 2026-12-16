import "server-only"
import type { Patient } from "@swastholink/contracts"
import { createServerApiClient } from "@/lib/api/server"
import { getOwnPatientId } from "@/lib/clinical/patient-context"

export async function getPatientProfile(): Promise<Patient | null> {
  const patientId = await getOwnPatientId()
  if (patientId === null) return null
  const client = await createServerApiClient()
  return client.healthcareNetwork.patients.getById(patientId)
}
