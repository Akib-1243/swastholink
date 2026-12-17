import "server-only"
import type { OpenedRecordShare } from "@swastholink/contracts"
import { ApiError } from "@swastholink/api-client"
import { createServerApiClient } from "@/lib/api/server"

export type OpenedShareResult =
  | { readonly status: "ok"; readonly result: OpenedRecordShare }
  | { readonly status: "not_found" }
  | { readonly status: "error" }

/**
 * The named provider opens the share. The token travels in the body, so it
 * stays out of server logs. The consent is checked again on every open.
 */
export async function openRecordShare(
  token: string
): Promise<OpenedShareResult> {
  try {
    const client = await createServerApiClient()
    const result = await client.privacy.sharing.resolve(token)
    return { status: "ok", result }
  } catch (error) {
    if (error instanceof ApiError && error.status === 404) {
      return { status: "not_found" }
    }
    return { status: "error" }
  }
}
