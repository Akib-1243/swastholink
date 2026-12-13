import { createBrowserClient } from "@swastholink/api-client/browser"
import { env } from "@/config/env"
export function createPortalClient() {
  return createBrowserClient(env.apiUrl, process.env.NODE_ENV === "production")
}
