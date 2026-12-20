import type { DischargeSummary } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/healthcare-operations/discharge-management"

/**
 * The summaries written before a patient leaves the hospital.
 *
 * A summary is corrected while it is still a draft, then it is approved. An
 * approved summary is final.
 */
export function createDischargeSummaryEndpoints(transport: Transport) {
  return {
    ...createResourceReader<DischargeSummary>(transport, BASE_PATH),

    /** The draft is corrected. */
    update: (
      id: string,
      version: number,
      changes: { summary?: string | null; followUpText?: string | null }
    ) =>
      transport.patch<DischargeSummary>(resourcePath(BASE_PATH, id), {
        body: { version, ...changes },
      }),

    /** The summary is final and the patient may leave. */
    approve: (id: string, version: number) =>
      transport.post<DischargeSummary>(
        `${resourcePath(BASE_PATH, id)}/approve`,
        {
          body: { version },
        }
      ),
    /** Records a new one; the server checks who may and where. */
    create: <T = unknown>(body: Readonly<Record<string, unknown>>) =>
      transport.post<T>(BASE_PATH, { body }),
  }
}
