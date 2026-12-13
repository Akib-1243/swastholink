import "server-only"
import { createClient, type ApiClient } from "../client"
import { parseApplicationOrigin, type ApiClientConfig } from "../config"

export type ServerClientOptions = Omit<
  ApiClientConfig,
  "baseUrl" | "credentials"
>

export function createServerClient(
  origin: unknown,
  options: ServerClientOptions = {}
): ApiClient {
  return createClient({
    ...options,
    baseUrl: parseApplicationOrigin(origin, options.requireHttps ?? false),
    credentials: "omit",
    allowMutations: options.allowMutations ?? false,
    timeoutMs: options.timeoutMs ?? 3000,
  })
}
