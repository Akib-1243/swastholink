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

const localPorts = {
  web: 3000,
  account: 3001,
  portal: 3002,
  provider: 3003,
  admin: 3004,
  api: 8000,
}

type PublicUrls = ApplicationUrlMap & {
  readonly app?: string
  readonly api?: string
  readonly basePath?: string
  readonly canonicalOrigin?: string
}

function validatePublicUrl(value: string, mount: string): string {
  const url = new URL(value)
  if (url.pathname.replace(/\/+$/, "") !== mount) {
    throw new Error("Unexpected public application path")
  }
  url.pathname = "/"
  const loopback = ["localhost", "127.0.0.1", "[::1]"].includes(url.hostname)
  return resolveApplicationOrigin(url.href, !loopback) + mount
}

/** Applications own env reads. Mounted builds share one public browser origin. */
export function resolvePublicUrls(app: SwasthoLinkAppKey, values: PublicUrls) {
  if (values.canonicalOrigin !== undefined) {
    const webUrl = validatePublicUrl(values.canonicalOrigin, "")
    const basePath = app === "web" ? "" : "/" + app
    return {
      appUrl: webUrl + basePath,
      webUrl,
      accountUrl: webUrl + "/account",
      portalUrl: webUrl + "/portal",
      providerUrl: webUrl + "/provider",
      adminUrl: webUrl + "/admin",
      apiUrl: webUrl,
      basePath,
    } as const
  }
  const basePath = values.basePath || ""
  const mounted =
    Boolean(basePath) ||
    Boolean(values.account?.replace(/\/+$/, "").endsWith("/account"))
  const mount = (key: keyof typeof localPorts) =>
    mounted && key !== "web" && key !== "api" ? "/" + key : ""
  if (basePath !== mount(app)) throw new Error("Incorrect public base path")

  const webUrl = validatePublicUrl(
    values.web || "http://localhost:3000",
    ""
  )
  function resolve(key: keyof typeof localPorts) {
    const expected = webUrl + mount(key)
    const fallback = mounted ? expected : "http://localhost:" + localPorts[key]
    const url = validatePublicUrl(values[key] || fallback, mount(key))
    if (mounted && url !== expected)
      throw new Error("Inconsistent gateway origins")
    return url
  }

  const appUrl = validatePublicUrl(values.app || resolve(app), basePath)
  if (mounted && appUrl !== webUrl + basePath)
    throw new Error("Inconsistent application URL")
  return {
    appUrl,
    webUrl,
    accountUrl: resolve("account"),
    portalUrl: resolve("portal"),
    providerUrl: resolve("provider"),
    adminUrl: resolve("admin"),
    apiUrl: resolve("api"),
    basePath,
  } as const
}
