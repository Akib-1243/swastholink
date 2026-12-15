import { assertIdentifier, clampPageSize } from "@swastholink/contracts"
import type {
  ClinicalCorrection,
  ClinicalEntry,
  ClinicalEntryDetails,
  ClinicalEntryTarget,
  NewClinicalContent,
  OffsetPage,
  PagePaginationParams,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"

/**
 * The four calls every clinical module has. `TState` is what the server returns,
 * `TContent` what a new entry takes, `TChange` what a correction may change.
 */
export function createClinicalEntryEndpoints<
  TContent,
  TState = TContent,
  TChange = TContent,
  TFilter extends Record<string, string | undefined> = {
    encounterId?: string
  },
>(transport: Transport, basePath: string) {
  const path = (id: string) =>
    `${basePath}/${encodeURIComponent(assertIdentifier(id))}`

  return {
    list(
      params?: PagePaginationParams & { patientId?: string } & TFilter
    ): Promise<OffsetPage<ClinicalEntry<TState>>> {
      return transport.get<OffsetPage<ClinicalEntry<TState>>>(basePath, {
        query: { ...params, perPage: clampPageSize(params?.perPage) },
      })
    },

    getById(id: string): Promise<ClinicalEntryDetails<TState>> {
      return transport.get<ClinicalEntryDetails<TState>>(path(id))
    },

    create(
      body: ClinicalEntryTarget & NewClinicalContent<TContent>
    ): Promise<ClinicalEntryDetails<TState>> {
      return transport.post<ClinicalEntryDetails<TState>>(basePath, { body })
    },

    /** Earlier values are kept in `record.amendments`. */
    amend(
      id: string,
      body: ClinicalCorrection<TChange>
    ): Promise<ClinicalEntryDetails<TState>> {
      return transport.post<ClinicalEntryDetails<TState>>(
        `${path(id)}/amendments`,
        { body }
      )
    },
  }
}
