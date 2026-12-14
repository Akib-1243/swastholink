import { createBrowserClient } from "@swastholink/api-client/browser"
import { env } from "@/config/env"

const requireHttps =
  process.env.NODE_ENV === "production" &&
  !["localhost", "127.0.0.1", "[::1]"].includes(new URL(env.apiUrl).hostname)

export function createProviderClient() {
  return createBrowserClient(env.apiUrl, requireHttps)
}

export const apiClient = createProviderClient()
