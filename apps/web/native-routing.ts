/** Build-time native zone mapping. No request-controlled destinations. */
const zones = [
  ["account", "ACCOUNT_ORIGIN", 3001],
  ["portal", "PORTAL_ORIGIN", 3002],
  ["provider", "PROVIDER_ORIGIN", 3003],
  ["admin", "ADMIN_ORIGIN", 3004],
  ["api", "API_ORIGIN", 8000],
] as const

type Environment = Record<string, string | undefined>

function origin(value: string, allowLoopback: boolean): string {
  const url = new URL(value)
  const local = ["localhost", "127.0.0.1", "[::1]"].includes(url.hostname)
  if (
    url.username || url.password || url.pathname !== "/" || url.search ||
    url.hash || !(url.protocol === "https:" ||
      (allowLoopback && local && url.protocol === "http:"))
  ) throw new Error("Invalid native routing origin")
  return url.origin
}

export function nativeRewrites(env: Environment) {
  const local = env.NODE_ENV !== "production"
  const canonical = origin(env.NEXT_PUBLIC_APP_URL || (local ? "http://localhost:3000" : ""), local)
  const seen = new Set([canonical])
  return zones.map(([zone, key, port]) => {
    const destination = origin(env[key] || (local ? `http://localhost:${port}` : ""), local)
    if (seen.has(destination)) throw new Error(`Duplicate or self-referencing ${key}`)
    seen.add(destination)
    return {
      source: `/${zone}/:path*`,
      destination: `${destination}/${zone}/:path*`,
    }
  })
}
