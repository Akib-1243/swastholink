import type { ProcessingRecord } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader } from "../resource"

const BASE_PATH = "/api/v1/privacy/processing-records"

/** Records of processing activities (PDPO s.18–19): list, read and record. */
export function createPrivacyProcessingRecordsEndpoints(transport: Transport) {
  return {
    ...createResourceReader<ProcessingRecord>(transport, BASE_PATH),
    create(body: {
      workspaceId?: string | null
      purpose: string
      dataCategories: readonly string[]
      legalBasis: string
      retentionDays: number
      crossBorderTransfer?: boolean
    }): Promise<ProcessingRecord> {
      return transport.post<ProcessingRecord>(BASE_PATH, { body })
    },
  }
}
