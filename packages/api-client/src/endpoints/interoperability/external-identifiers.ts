import type {
  ExternalIdentifier,
  OffsetPage,
  PagePaginationParams,
} from "@swastholink/contracts"
import { clampPageSize } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { resourcePath } from "../resource"

const BASE_PATH = "/api/v1/interoperability/external-identifiers"

type EntityType = "patient" | "encounter" | "practitioner" | "organization"

/** Partner id mappings (gap G-11): list, read and upsert. */
export function createInteroperabilityExternalIdentifiersEndpoints(
  transport: Transport
) {
  return {
    list(
      params: PagePaginationParams & {
        connectionId?: string
        entityType?: EntityType
        entityId?: string
      } = {}
    ): Promise<OffsetPage<ExternalIdentifier>> {
      return transport.get<OffsetPage<ExternalIdentifier>>(BASE_PATH, {
        query: { ...params, perPage: clampPageSize(params.perPage) },
      })
    },
    getById(id: string): Promise<ExternalIdentifier> {
      return transport.get<ExternalIdentifier>(resourcePath(BASE_PATH, id))
    },
    /** Upsert: the same value and record returns the existing mapping; a different record is 409. */
    create(body: {
      connectionId: string
      entityType: EntityType
      entityId: string
      externalValue: string
    }): Promise<ExternalIdentifier> {
      return transport.post<ExternalIdentifier>(BASE_PATH, { body })
    },
  }
}
