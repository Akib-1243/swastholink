import { assertIdentifier, clampPageSize } from "@swastholink/contracts"
import type {
  ClinicalEntry,
  ClinicalEntryDetails,
  ClinicalEntryTarget,
  NewClinicalContent,
  OffsetPage,
  PagePaginationParams,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import type { ResponseValidator } from "../../transport/response"
import type { CarePlanContent } from "@swastholink/contracts"

const BASE_PATH = "/api/v1/clinical/care-plans"

/**
 * A care plan is read and created, but not corrected: the registry defines no
 * amendment operation for it, so the client offers none.
 */
export function createClinicalCarePlansEndpoints(transport: Transport) {
  const path = (id: string) =>
    `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}`

  return {
    list<TResult = OffsetPage<ClinicalEntry<CarePlanContent>>>(
      params?: PagePaginationParams & { patientId?: string },
      options?: { readonly validate?: ResponseValidator<TResult> }
    ): Promise<TResult> {
      return transport.get<TResult>(BASE_PATH, {
        query: { ...params, perPage: clampPageSize(params?.perPage) },
        ...(options?.validate ? { validate: options.validate } : {}),
      })
    },

    getById<TResult = ClinicalEntryDetails<CarePlanContent>>(
      id: string,
      options?: { readonly validate?: ResponseValidator<TResult> }
    ): Promise<TResult> {
      return transport.get<TResult>(path(id), {
        ...(options?.validate ? { validate: options.validate } : {}),
      })
    },

    create(
      body: ClinicalEntryTarget & NewClinicalContent<CarePlanContent>
    ): Promise<ClinicalEntryDetails<CarePlanContent>> {
      return transport.post<ClinicalEntryDetails<CarePlanContent>>(BASE_PATH, {
        body,
      })
    },
  }
}
