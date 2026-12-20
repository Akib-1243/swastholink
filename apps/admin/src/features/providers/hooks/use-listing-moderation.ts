import type {
  GovernanceReasonCode,
  ModeratedListingKind,
} from "@swastholink/api-client"
import {
  keepPreviousData,
  useQuery,
  useQueryClient,
} from "@tanstack/react-query"
import { useCallback } from "react"
import { listingModerationApi } from "../api/listing-moderation"

const KEY = ["admin", "listing-moderation"] as const

export function useModeratedListings(
  kind: ModeratedListingKind,
  filters: { search?: string; suspended?: boolean; page: number }
) {
  return useQuery({
    queryKey: [...KEY, kind, filters],
    queryFn: () => listingModerationApi.list(kind, filters),
    placeholderData: keepPreviousData,
  })
}

export function useRefreshListings() {
  const client = useQueryClient()
  return () => client.invalidateQueries({ queryKey: KEY })
}

/** The moderation decisions for one kind of listing, so components never reach the API. */
export function useListingModeration(kind: ModeratedListingKind) {
  const suspend = useCallback(
    (id: string, version: number, reasonCode: GovernanceReasonCode) =>
      listingModerationApi.suspend(kind, id, version, reasonCode),
    [kind]
  )
  const restore = useCallback(
    (id: string, version: number, reasonCode: GovernanceReasonCode) =>
      listingModerationApi.restore(kind, id, version, reasonCode),
    [kind]
  )

  return { suspend, restore }
}
