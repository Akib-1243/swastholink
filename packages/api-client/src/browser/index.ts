import { createClient, type ApiClient } from "../client"
import { parseApplicationOrigin, type ApiClientConfig } from "../config"

export type BrowserClientOptions = Omit<
  ApiClientConfig,
  "baseUrl" | "requireHttps"
>

export function createBrowserClient(
  origin: unknown,
  production = false,
  options: BrowserClientOptions = {}
): ApiClient {
  return createClient({
    ...options,
    baseUrl: parseApplicationOrigin(origin, production),
    requireHttps: production,
    credentials: options.credentials ?? "include",
    timeoutMs: options.timeoutMs ?? 5000,
  })
}
