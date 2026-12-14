export interface ApiClientConfig {
  readonly baseUrl: string
  readonly timeoutMs?: number
  readonly csrfProtection?: boolean
  readonly requireHttps?: boolean
  readonly credentials?: RequestCredentials
  readonly allowMutations?: boolean
  readonly defaultHeaders?: Readonly<Record<string, string>>
  readonly getRequestId?: () => string | undefined
  readonly fetcher?: typeof fetch
}

export function parseApplicationOrigin(
  value: unknown,
  requireHttps = false
): string {
  if (typeof value !== "string" || value.trim().length === 0) {
    throw new Error("API origin required")
  }
  for (let i = 0; i < value.length; i++) {
    const code = value.charCodeAt(i)
    if (code <= 0x20 || code === 0x7f) {
      throw new Error("Invalid API origin")
    }
  }

  let parsed: URL
  try {
    parsed = new URL(value)
  } catch {
    throw new Error("Invalid API origin")
  }

  const allowedProtocols = requireHttps ? ["https:"] : ["http:", "https:"]
  if (
    !allowedProtocols.includes(parsed.protocol) ||
    parsed.username.length > 0 ||
    parsed.password.length > 0 ||
    parsed.pathname !== "/" ||
    parsed.search.length > 0 ||
    parsed.hash.length > 0
  ) {
    throw new Error("Invalid API origin")
  }

  return parsed.origin
}
