import "server-only"
import type { OffsetPage } from "@swastholink/contracts"
import { createServerApiClient } from "@/lib/api/server"
import type { CareRecordKind, CareRecordRow } from "../types/care-record"

import { CARE_RECORDS_PER_PAGE } from "../utils/care-records"

export type CareRecordPage =
  | { readonly status: "ok"; readonly result: OffsetPage<CareRecordRow> }
  | { readonly status: "error" }

export type CareRecordOne =
  | { readonly status: "ok"; readonly record: CareRecordRow }
  | { readonly status: "error" }

type Client = Awaited<ReturnType<typeof createServerApiClient>>
type Query = { page: number; perPage: number }

/** Which API each kind reads. The server decides what the patient may see. */
function listOf(
  client: Client,
  kind: CareRecordKind,
  query: Query
): Promise<unknown> {
  switch (kind) {
    case "vitals":
      return client.clinical.observations.list(query)
    case "laboratory":
      return client.diagnostics.laboratory.list(query)
    case "imaging":
      return client.diagnostics.imaging.list(query)
    case "medications":
      return client.careDelivery.medicationSupport.list(query)
    case "documents":
      // Its filter type is a string-only map that cannot hold page numbers;
      // the endpoint itself accepts page and perPage like the others.
      return client.clinical.clinicalDocuments.list(query as never)
  }
}

function oneOf(
  client: Client,
  kind: CareRecordKind,
  id: string
): Promise<unknown> {
  switch (kind) {
    case "vitals":
      return client.clinical.observations.getById(id)
    case "laboratory":
      return client.diagnostics.laboratory.getById(id)
    case "imaging":
      return client.diagnostics.imaging.getById(id)
    case "medications":
      return client.careDelivery.medicationSupport.getById(id)
    case "documents":
      return client.clinical.clinicalDocuments.getById(id)
  }
}

/** One page of the signed-in patient's own records of one kind. */
export async function getCareRecords(
  kind: CareRecordKind,
  page: number,
  perPage = CARE_RECORDS_PER_PAGE
): Promise<CareRecordPage> {
  try {
    const client = await createServerApiClient()
    const result = (await listOf(client, kind, {
      page,
      perPage,
    })) as OffsetPage<CareRecordRow>
    return { status: "ok", result }
  } catch {
    return { status: "error" }
  }
}

/** One record of one kind, when the patient may read it. */
export async function getCareRecord(
  kind: CareRecordKind,
  id: string
): Promise<CareRecordOne> {
  try {
    const client = await createServerApiClient()
    const record = (await oneOf(client, kind, id)) as CareRecordRow
    return { status: "ok", record }
  } catch {
    return { status: "error" }
  }
}
