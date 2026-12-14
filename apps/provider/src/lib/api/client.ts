import { createBrowserClient } from "@swastholink/api-client/browser"
import { env } from "@/config/env"

const requireHttps =
  process.env.NODE_ENV === "production" &&
  !env.apiUrl.startsWith("http://localhost")

export function createProviderClient() {
  return createBrowserClient(env.apiUrl, requireHttps)
}

export const apiClient = createProviderClient()
