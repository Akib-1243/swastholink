import "server-only"
import { resolveApplicationOrigin } from "../redirects/application-url"
import { SESSION_COOKIE_NAME, sanitizeCookieValue } from "../session/cookies"

export interface ServerRequestOptions {
  readonly apiUrl?: string | null
  readonly cookieHeader?: string | null
  readonly sessionCookieName?: string
  readonly requestId?: string | null
}

/** Narrow the browser request to one session cookie and a correlation ID. */
export function serverRequestContext(options: ServerRequestOptions) {
  const origin = resolveApplicationOrigin(options.apiUrl)
  const url = new URL(origin)
  if (
    url.protocol !== "https:" &&
    !["localhost", "127.0.0.1", "[::1]"].includes(url.hostname)
  ) {
    throw new Error("Insecure internal API origin")
  }

  const headers: Record<string, string> = {}

  const name = options.sessionCookieName || SESSION_COOKIE_NAME
  if (!/^[a-zA-Z0-9_.-]+$/.test(name))
    throw new Error("Invalid session cookie name")
  const matches = (options.cookieHeader ?? "")
    .split(";")
    .map((part) => part.trim())
    .filter((part) => part.startsWith(name + "="))
  if (matches.length === 1) {
    const value = sanitizeCookieValue(matches[0]?.slice(name.length + 1))
    if (value) headers.Cookie = name + "=" + value
  }
  if (
    options.requestId &&
    /^[a-f0-9]{8}(-[a-f0-9]{4}){3}-[a-f0-9]{12}$/i.test(options.requestId)
  ) {
    headers["X-Request-ID"] = options.requestId
  }
  return { origin, headers }
}
