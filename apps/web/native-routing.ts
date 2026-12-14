/** Build-time native zone mapping. No request-controlled destinations. */
const zones = [
  ["account", "ACCOUNT_ORIGIN", 3001],
  ["portal", "PORTAL_ORIGIN", 3002],
  ["provider", "PROVIDER_ORIGIN", 3003],
  ["admin", "ADMIN_ORIGIN", 3004],
  ["api", "API_ORIGIN", 8000],
] as const

type Environment = Record<string, string | undefined>

const loopbackHosts = ["localhost", "127.0.0.1", "[::1]"]

function isLoopbackOrigin(value: string | undefined): boolean {
  try {
    return loopbackHosts.includes(new URL(value || "").hostname)
  } catch {
    return false
  }
}

function origin(value: string, key: string, allowLoopback: boolean): string {
  let url: URL
  try {
    url = new URL(value)
  } catch {
    throw new Error(`Invalid ${key}: expected an absolute origin`)
  }
  const local = loopbackHosts.includes(url.hostname)
  if (
    url.username ||
    url.password ||
    url.pathname !== "/" ||
    url.search ||
    url.hash ||
    (!allowLoopback && local) ||
    !(
      url.protocol === "https:" ||
      (allowLoopback && local && url.protocol === "http:")
    )
  )
    throw new Error(`Invalid ${key}: expected a trusted origin without a path`)
  return url.origin
}

export function nativeRewrites(env: Environment) {
  // A local `next build` also sets NODE_ENV=production. Only allow loopback
  // there when the canonical URL explicitly selects local development.
  const hosted =
    env.VERCEL === "1" ||
    Boolean(env.VERCEL_ENV && env.VERCEL_ENV !== "development")
  const local =
    !hosted &&
    (env.NODE_ENV !== "production" ||
      isLoopbackOrigin(env.NEXT_PUBLIC_APP_URL?.trim()))
  const canonical = origin(
    env.NEXT_PUBLIC_APP_URL?.trim() ||
      (local ? "http://localhost:3000" : "https://swastholink.vercel.app"),
    "NEXT_PUBLIC_APP_URL",
    local
  )
  const seen = new Set([canonical])
  const rewrites: { source: string; destination: string }[] = []
  for (const [zone, key, port] of zones) {
    const configured = env[key]?.trim()
    if (!configured && !local) continue
    const destination = origin(
      configured || `http://localhost:${port}`,
      key,
      local
    )
    if (seen.has(destination))
      throw new Error(`Duplicate or self-referencing ${key}`)
    seen.add(destination)
    rewrites.push({
      source: `/${zone}/:path*`,
      destination: `${destination}/${zone}/:path*`,
    })
  }
  return rewrites
}
