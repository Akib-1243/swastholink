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
import type { ResponseValidator } from "../../transport/response"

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
  TDetails = ClinicalEntryDetails<TState>,
>(transport: Transport, basePath: string) {
  const path = (id: string) =>
    `${basePath}/${encodeURIComponent(assertIdentifier(id))}`

  return {
    list<TResult = OffsetPage<ClinicalEntry<TState>>>(
      params?: PagePaginationParams & {
        patientId?: string
        workspaceId?: string
      } & TFilter,
      options?: { readonly validate?: ResponseValidator<TResult> }
    ): Promise<TResult> {
      return transport.get<TResult>(basePath, {
        query: { ...params, perPage: clampPageSize(params?.perPage) },
        ...(options?.validate ? { validate: options.validate } : {}),
      })
    },

    getById<TResult = TDetails>(
      id: string,
      options?: { readonly validate?: ResponseValidator<TResult> }
    ): Promise<TResult> {
      return transport.get<TResult>(path(id), {
        ...(options?.validate ? { validate: options.validate } : {}),
      })
    },

    create(
      body: ClinicalEntryTarget & NewClinicalContent<TContent>
    ): Promise<TDetails> {
      return transport.post<TDetails>(basePath, { body })
    },

    /** Earlier values are kept in `record.amendments`. */
    amend(id: string, body: ClinicalCorrection<TChange>): Promise<TDetails> {
      return transport.post<TDetails>(`${path(id)}/amendments`, { body })
    },
  }
}
