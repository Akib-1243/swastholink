import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

type CareFilters = {
  workspaceId?: string
  patientId?: string
  status?: string
}

/** Work inside an episode can also be listed by episode. */
export type EpisodeFilters = CareFilters & { episodeId?: string }

/** List, read and create for one care module. */
export function createCareRecordEndpoints<
  TRow,
  TCreate extends object,
  TFilters extends Record<string, string | undefined> = CareFilters,
>(transport: Transport, basePath: string) {
  return {
    ...createResourceReader<TRow, TFilters>(transport, basePath),

    create(payload: TCreate): Promise<TRow> {
      return transport.post<TRow>(basePath, { body: payload })
    },
  }
}

/** Work on a prescription can also be listed by prescription. */
export type PrescriptionFilters = CareFilters & { prescriptionId?: string }

/** Work on a diagnostic order can also be listed by order or by one of its tests. */
export type DiagnosticWorkFilters = CareFilters & {
  orderId?: string
  orderItemId?: string
}

/** One status change, for example `complete`. `version` is the one last read. */
export function createCareStep<TRow>(transport: Transport, basePath: string) {
  return (
    id: string,
    step: string,
    version: number,
    extra: Readonly<Record<string, string | undefined>> = {}
  ): Promise<TRow> =>
    transport.post<TRow>(`${resourcePath(basePath, id)}/${step}`, {
      body: { version, ...extra },
    })
}
