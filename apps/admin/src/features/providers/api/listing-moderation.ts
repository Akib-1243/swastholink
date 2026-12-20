import type {
  GovernanceReasonCode,
  ModeratedListingKind,
} from "@swastholink/api-client"
import { apiClient } from "@/lib/api/client"

const moderation = apiClient.healthcareAccess.listingModeration

export const listingModerationApi = {
  list: (
    kind: ModeratedListingKind,
    filters: { search?: string; suspended?: boolean; page: number }
  ) => moderation.list(kind, { ...filters, perPage: 25 }),
  suspend: (
    kind: ModeratedListingKind,
    id: string,
    version: number,
    reasonCode: GovernanceReasonCode
  ) => moderation.suspend(kind, id, { version, reasonCode }),
  restore: (
    kind: ModeratedListingKind,
    id: string,
    version: number,
    reasonCode: GovernanceReasonCode
  ) => moderation.restore(kind, id, { version, reasonCode }),
}
