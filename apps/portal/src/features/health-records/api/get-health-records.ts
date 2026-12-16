import "server-only"
import { createServerApiClient } from "@/lib/api/server"
import { getOwnPatientId } from "@/lib/clinical/patient-context"
import {
  parseHealthRecordList,
  type HealthRecordKind,
} from "../schemas/health-record-list"

export async function getHealthRecords(kind: HealthRecordKind, page: number) {
  const patientId = await getOwnPatientId()
  if (patientId === null) return null

  const perPage = 20
  const client = await createServerApiClient()
  const endpoint =
    kind === "diagnosis" ? client.clinical.diagnoses : client.clinical.allergies

  return endpoint.list(
    { patientId, page, perPage },
    {
      validate: (payload) =>
        parseHealthRecordList(payload, kind, page, perPage),
    }
  )
}
