import type { ClinicalNoteContent } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createClinicalEntryEndpoints } from "./entries"

const BASE_PATH = "/api/v1/clinical-notes"

export function createClinicalNotesEndpoints(transport: Transport) {
  return createClinicalEntryEndpoints<ClinicalNoteContent>(transport, BASE_PATH)
}
