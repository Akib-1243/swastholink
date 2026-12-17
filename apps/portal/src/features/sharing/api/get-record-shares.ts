import "server-only"
import type { OffsetPage, RecordShare } from "@swastholink/contracts"
import { createServerApiClient } from "@/lib/api/server"
import { SHARES_PER_PAGE } from "../utils/sharing-display"

export type ShareListResult =
  | { readonly status: "ok"; readonly result: OffsetPage<RecordShare> }
  | { readonly status: "error" }

/** The signed-in patient's own share links. */
export async function getRecordShares(params: {
  page: number
  consentId?: string
}): Promise<ShareListResult> {
  try {
    const client = await createServerApiClient()
    const result = await client.privacy.sharing.list({
      page: params.page,
      perPage: SHARES_PER_PAGE,
      consentId: params.consentId,
    })
    return { status: "ok", result }
  } catch {
    return { status: "error" }
  }
}
