import { assertIdentifier, clampPageSize } from "@swastholink/contracts"
import type { OffsetPage, PagePaginationParams } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import type { ResponseValidator } from "../../transport/response"

const BASE_PATH = "/api/v1/healthcare-access/offerings"

/** A service one provider offers. */
export interface ServiceOffering {
  readonly id: string
  readonly version: number
  readonly serviceId: string
  readonly workspaceId: string
  readonly status: string
  readonly name: string | null
  readonly description: string | null
}

/**
 * The services providers offer. The registry defines a create and an update
 * operation for this module too, but their field allowlists are still
 * unresolved, so the client offers the read pair only.
 */
export function createHealthcareOfferingsEndpoints(transport: Transport) {
  const path = (id: string) =>
    `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}`

  return {
    list<TResult = OffsetPage<ServiceOffering>>(
      params?: PagePaginationParams & {
        workspaceId?: string
        search?: string
      },
      options?: { readonly validate?: ResponseValidator<TResult> }
    ): Promise<TResult> {
      return transport.get<TResult>(BASE_PATH, {
        query: { ...params, perPage: clampPageSize(params?.perPage) },
        ...(options?.validate ? { validate: options.validate } : {}),
      })
    },

    getById<TResult = ServiceOffering>(
      id: string,
      options?: { readonly validate?: ResponseValidator<TResult> }
    ): Promise<TResult> {
      return transport.get<TResult>(path(id), {
        ...(options?.validate ? { validate: options.validate } : {}),
      })
    },
    /** A workspace manager offers a catalogue service; it starts as a draft. */
    create: <T = unknown>(body: Readonly<Record<string, unknown>>) =>
      transport.post<T>(BASE_PATH, { body }),
    /** Changes or publishes an offering. */
    update: <T = unknown>(
      id: string,
      version: number,
      changes: Readonly<Record<string, unknown>> = {}
    ) =>
      transport.patch<T>(
        `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}`,
        {
          body: { ...changes, version },
        }
      ),
  }
}
