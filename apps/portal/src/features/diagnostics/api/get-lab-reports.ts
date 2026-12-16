import "server-only"
import { createServerApiClient } from "@/lib/api/server"
import { getOwnPatientId } from "@/lib/clinical/patient-context"
import { parseLabReportList } from "../schemas/lab-report-list"

/** Always scoped to the signed-in patient's own ID, never a URL parameter. */
export async function getLabReports(page: number) {
  const patientId = await getOwnPatientId()
  if (patientId === null) return null

  const perPage = 20
  const client = await createServerApiClient()
  return client.diagnostics.results.list(
    { patientId, page, perPage },
    {
      validate: (payload) => parseLabReportList(payload, page, perPage),
    }
  )
}
