import { createBrowserClient } from "@swastholink/api-client/browser"
export function createProviderClient() {
  return createBrowserClient(
    process.env.NEXT_PUBLIC_API_URL,
    process.env.NODE_ENV === "production"
  )
}
