import type { ProcedureContent } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createClinicalEntryEndpoints } from "./entries"

const BASE_PATH = "/api/v1/clinical/procedures"

export function createClinicalProceduresEndpoints(transport: Transport) {
  return createClinicalEntryEndpoints<
    ProcedureContent,
    ProcedureContent,
    ProcedureContent,
    { encounterId?: string }
  >(transport, BASE_PATH)
}
