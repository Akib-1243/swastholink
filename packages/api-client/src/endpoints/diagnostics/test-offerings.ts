import { assertIdentifier, clampPageSize } from "@swastholink/contracts"
import type {
  Money,
  OffsetPage,
  PagePaginationParams,
  TestOffering,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"

const BASE_PATH = "/api/v1/test-offerings"

function path(id: string): string {
  return `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}`
}

type OfferingFields = {
  facilityId?: string | null
  turnaroundHours?: number | null
  preparation?: string | null
  homeCollection?: boolean
  /** A new price starts now and ends the old one; null ends it. */
  price?: Money | null
}

/** Tests a workspace offers, with place, turnaround, preparation, home collection and price. */
export function createDiagnosticsTestOfferingsEndpoints(transport: Transport) {
  return {
    list(
      params: PagePaginationParams & {
        workspaceId?: string
        testId?: string
        publicationStatus?: TestOffering["publicationStatus"]
      } = {}
    ): Promise<OffsetPage<TestOffering>> {
      return transport.get<OffsetPage<TestOffering>>(BASE_PATH, {
        query: { ...params, perPage: clampPageSize(params.perPage) },
      })
    },

    getById(id: string): Promise<TestOffering> {
      return transport.get<TestOffering>(path(id))
    },

    create(
      body: { workspaceId: string; testId: string } & OfferingFields
    ): Promise<TestOffering> {
      return transport.post<TestOffering>(BASE_PATH, { body })
    },

    /** Fails with 409 when `version` is not the current one. */
    update(
      id: string,
      body: OfferingFields & {
        publicationStatus?: TestOffering["publicationStatus"]
        version: number
      }
    ): Promise<TestOffering> {
      return transport.patch<TestOffering>(path(id), { body })
    },
  }
}
