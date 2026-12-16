import type {
  CarePlanContent,
  CarePlanState,
  ClinicalEntryDetails,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { resourcePath } from "../resource"
import { createClinicalEntryEndpoints } from "./entries"

const BASE_PATH = "/api/v1/clinical/care-plans"

type CarePlanDetails = ClinicalEntryDetails<CarePlanState>

export function createClinicalCarePlansEndpoints(transport: Transport) {
  const change = (id: string, step: string, version: number) =>
    transport.post<CarePlanDetails>(`${resourcePath(BASE_PATH, id)}/${step}`, {
      body: { version },
    })

  return {
    ...createClinicalEntryEndpoints<
      CarePlanContent,
      CarePlanState,
      CarePlanContent,
      Record<never, never>
    >(transport, BASE_PATH),

    /** `version` is `record.version` in all four. Also ends a hold. */
    activate: (id: string, version: number) => change(id, "activate", version),
    hold: (id: string, version: number) => change(id, "hold", version),
    complete: (id: string, version: number) => change(id, "complete", version),
    cancel: (id: string, version: number) => change(id, "cancel", version),
  }
}
