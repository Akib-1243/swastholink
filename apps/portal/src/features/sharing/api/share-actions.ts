import type { CreatedRecordShare, RecordShare } from "@swastholink/contracts"
import { apiClient } from "@/lib/api/client"

/** Creates a share link. The token is returned once and cannot be read again. */
export function createRecordShare(body: {
  readonly consentId: string
  readonly recordIds: readonly string[]
  readonly expiresAt: string
}): Promise<CreatedRecordShare> {
  return apiClient.privacy.sharing.create({
    consentId: body.consentId,
    recordIds: [...body.recordIds],
    expiresAt: body.expiresAt,
  })
}

/** Ends a share link early. */
export function revokeRecordShare(id: string): Promise<RecordShare> {
  return apiClient.privacy.sharing.revoke(id)
}
