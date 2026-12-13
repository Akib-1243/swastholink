import "server-only"
import { createServerClient } from "@swastholink/api-client/server"
export function getApiClient() {
  return createServerClient(process.env.API_INTERNAL_URL)
}
export async function isApiReachable(): Promise<boolean> {
  try {
    await getApiClient().health()
    return true
  } catch {
    return false
  }
}
