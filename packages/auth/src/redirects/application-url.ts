export type SwasthoLinkAppKey =
  "web" | "account" | "portal" | "provider" | "admin"

export interface ApplicationUrlMap {
  readonly web?: string
  readonly account?: string
  readonly portal?: string
  readonly provider?: string
  readonly admin?: string
}

export function resolveApplicationOrigin(
  value: unknown,
  requireHttps = false
): string {
  if (typeof value !== "string" || value.trim().length === 0) {
    throw new Error("Application URL required")
  }
  const parsed = new URL(value)
  const allowedProtocols = requireHttps ? ["https:"] : ["http:", "https:"]
  if (
    !allowedProtocols.includes(parsed.protocol) ||
    parsed.username.length > 0 ||
    parsed.password.length > 0 ||
    parsed.pathname !== "/" ||
    parsed.search.length > 0 ||
    parsed.hash.length > 0
  ) {
    throw new Error("Invalid application origin")
  }
  return parsed.origin
}
