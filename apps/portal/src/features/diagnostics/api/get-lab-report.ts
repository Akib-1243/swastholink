import "server-only"
import { ApiError } from "@swastholink/api-client"
import { isValidIdentifier } from "@swastholink/contracts"
import { createServerApiClient } from "@/lib/api/server"
import { getOwnPatientId } from "@/lib/clinical/patient-context"
import {
  parseLabReportDetail,
  type LabReportDetailData,
} from "../schemas/lab-report-detail"

export type LabReportResult =
  | { readonly status: "ok"; readonly report: LabReportDetailData }
  | { readonly status: "not_found" }
  | { readonly status: "error" }

/** Laravel decides whether the signed-in patient may open this report. */
export async function getLabReport(reportId: string): Promise<LabReportResult> {
  if (!isValidIdentifier(reportId)) return { status: "not_found" }

  try {
    const patientId = await getOwnPatientId()
    if (patientId === null) return { status: "error" }

    const client = await createServerApiClient()
    const report = await client.diagnostics.results.getById(reportId, {
      validate: parseLabReportDetail,
    })
    // Laravel also opens reports that others share with this user; those are not their own.
    return report.record.patientId === patientId
      ? { status: "ok", report }
      : { status: "not_found" }
  } catch (error) {
    return error instanceof ApiError && error.status === 404
      ? { status: "not_found" }
      : { status: "error" }
  }
}
