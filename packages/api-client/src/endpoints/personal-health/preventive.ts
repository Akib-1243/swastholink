import type {
  CreatePreventiveHealthPlanRequest,
  PreventiveHealthPlan,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import {
  createCareRecordEndpoints,
  createCareStep,
} from "../care-delivery/care-record"

const BASE_PATH = "/api/v1/personal-health/preventive-health"

export function createPersonalHealthPreventiveEndpoints(transport: Transport) {
  const step = createCareStep<PreventiveHealthPlan>(transport, BASE_PATH)

  return {
    ...createCareRecordEndpoints<
      PreventiveHealthPlan,
      CreatePreventiveHealthPlanRequest
    >(transport, BASE_PATH),
    /** `recordId` is the medical record that shows it was done. */
    complete: (id: string, version: number, recordId?: string) =>
      step(id, "complete", version, { recordId }),
    /** The patient may do this too. */
    decline: (id: string, version: number) => step(id, "decline", version),
    cancel: (id: string, version: number) => step(id, "cancel", version),
  }
}
