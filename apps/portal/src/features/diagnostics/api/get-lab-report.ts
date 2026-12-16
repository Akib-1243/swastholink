import "server-only"
import { createServerApiClient } from "@/lib/api/server"
import { getOwnPatientId } from "@/lib/clinical/patient-context"
import { parseLabReportDetail } from "../schemas/lab-report-detail"

/** Laravel decides whether the signed-in patient may open this report. */
export async function getLabReport(reportId: string) {
  const patientId = await getOwnPatientId()
  if (patientId === null) return null

  const client = await createServerApiClient()
  return client.diagnostics.results.getById(reportId, {
    validate: parseLabReportDetail,
  })
}
