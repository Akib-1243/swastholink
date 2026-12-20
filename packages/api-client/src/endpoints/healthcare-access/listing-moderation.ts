import {
  assertIdentifier,
  clampPageSize,
  type OffsetPage,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import type { GovernanceReasonCode } from "../healthcare-network/professionals"

/** The listing kinds platform reviewers can take off the public site. */
export type ModeratedListingKind =
  "testOffering" | "serviceOffering" | "package"

export interface ListingModerationResult {
  readonly id: string
  readonly platformSuspended: boolean
  readonly platformSuspensionReason: GovernanceReasonCode | null
  readonly version: number
}

/** One provider listing as reviewers see it. */
export interface ModeratedListing {
  readonly id: string
  readonly kind: "test_offering" | "service_offering" | "package"
  readonly name: string | null
  readonly provider: string | null
  readonly workspaceId: string
  readonly publicationStatus: string | null
  readonly platformSuspended: boolean
  readonly platformSuspensionReason: GovernanceReasonCode | null
  readonly version: number
}

const KIND_CODES: Record<ModeratedListingKind, ModeratedListing["kind"]> = {
  testOffering: "test_offering",
  serviceOffering: "service_offering",
  package: "package",
}

const PATHS: Record<ModeratedListingKind, string> = {
  testOffering: "/api/v1/test-offerings",
  serviceOffering: "/api/v1/healthcare-access/offerings",
  package: "/api/v1/healthcare-packages",
}

/** Platform reviewers only. The owner's own status is left alone. */
export function createListingModerationEndpoints(transport: Transport) {
  const path = (
    kind: ModeratedListingKind,
    id: string,
    action: "suspend" | "restore"
  ) => `${PATHS[kind]}/${encodeURIComponent(assertIdentifier(id))}/${action}`

  return {
    list(
      kind: ModeratedListingKind,
      params: {
        search?: string
        suspended?: boolean
        page?: number
        perPage?: number
      } = {}
    ) {
      return transport.get<OffsetPage<ModeratedListing>>(
        "/api/v1/listing-moderation",
        {
          query: {
            kind: KIND_CODES[kind],
            search: params.search,
            suspended:
              params.suspended === undefined
                ? undefined
                : params.suspended
                  ? 1
                  : 0,
            page: params.page,
            perPage: clampPageSize(params.perPage),
          },
        }
      )
    },
    suspend(
      kind: ModeratedListingKind,
      id: string,
      body: { version: number; reasonCode: GovernanceReasonCode }
    ) {
      return transport.post<ListingModerationResult>(
        path(kind, id, "suspend"),
        { body }
      )
    },
    restore(
      kind: ModeratedListingKind,
      id: string,
      body: { version: number; reasonCode: GovernanceReasonCode }
    ) {
      return transport.post<ListingModerationResult>(
        path(kind, id, "restore"),
        { body }
      )
    },
  }
}
