/**
 * SwasthoLink Single-Origin Edge Gateway (Cloudflare Workers)
 *
 * Enforces fixed upstream allowlist routing per docs/system-design/DEPLOYMENT_ARCHITECTURE.md:
 * - /api/*           -> Laravel API (Render)
 * - /account(/*)     -> Account App (Vercel)
 * - /portal(/*)      -> Portal App (Vercel)
 * - /provider(/*)    -> Provider App (Vercel)
 * - /admin(/*)       -> Admin App (Vercel)
 * - /*               -> Web App (Vercel)
 *
 * Security invariants:
 * - No open proxy (fixed env-bound destinations only).
 * - No public route to FastAPI AI service.
 * - Strips untrusted client forwarded/gateway identity headers.
 * - Propagates or generates a validated X-Request-ID correlation ID.
 * - Enforces private, no-store cache headers on protected routes and Set-Cookie responses.
 */

export interface Env {
  WEB_ORIGIN: string
  ACCOUNT_ORIGIN: string
  PORTAL_ORIGIN: string
  PROVIDER_ORIGIN: string
  ADMIN_ORIGIN: string
  API_ORIGIN: string
  GATEWAY_SHARED_SECRET?: string
}

const STRIPPED_REQUEST_HEADERS = [
  "x-forwarded-for",
  "x-forwarded-host",
  "x-forwarded-proto",
  "x-real-ip",
  "x-gateway-secret",
  "x-auth-user",
  "x-auth-role",
]

const UUID_PATTERN = /^[0-9a-f]{8}-[0-9a-f]{4}-[1-5][0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i

function resolveUpstream(pathname: string, env: Env): { origin: string; isProtected: boolean } {
  if (pathname === "/api" || pathname.startsWith("/api/")) {
    return { origin: env.API_ORIGIN, isProtected: true }
  }
  if (pathname === "/account" || pathname.startsWith("/account/")) {
    return { origin: env.ACCOUNT_ORIGIN, isProtected: true }
  }
  if (pathname === "/portal" || pathname.startsWith("/portal/")) {
    return { origin: env.PORTAL_ORIGIN, isProtected: true }
  }
  if (pathname === "/provider" || pathname.startsWith("/provider/")) {
    return { origin: env.PROVIDER_ORIGIN, isProtected: true }
  }
  if (pathname === "/admin" || pathname.startsWith("/admin/")) {
    return { origin: env.ADMIN_ORIGIN, isProtected: true }
  }

  return { origin: env.WEB_ORIGIN, isProtected: false }
}

const gateway = {
  async fetch(request: Request, env: Env): Promise<Response> {
    const incomingUrl = new URL(request.url)
    const { origin, isProtected } = resolveUpstream(incomingUrl.pathname, env)

    if (!origin) {
      return new Response(JSON.stringify({ status: "unavailable", message: "Upstream origin not configured." }), {
        status: 503,
        headers: {
          "content-type": "application/json",
          "cache-control": "no-store, private",
        },
      })
    }

    const upstreamUrl = new URL(incomingUrl.pathname + incomingUrl.search, origin)
    const headers = new Headers(request.headers)

    for (const headerName of STRIPPED_REQUEST_HEADERS) {
      headers.delete(headerName)
    }

    const incomingRequestId = headers.get("x-request-id")?.trim()
    const requestId = incomingRequestId && UUID_PATTERN.test(incomingRequestId) ? incomingRequestId : crypto.randomUUID()

    headers.set("x-request-id", requestId)
    headers.set("x-forwarded-host", incomingUrl.host)
    headers.set("x-forwarded-proto", incomingUrl.protocol.replace(":", ""))

    const clientIp = request.headers.get("cf-connecting-ip")
    if (clientIp) {
      headers.set("x-forwarded-for", clientIp)
    }

    if (env.GATEWAY_SHARED_SECRET) {
      headers.set("x-gateway-secret", env.GATEWAY_SHARED_SECRET)
    }

    const proxiedRequest = new Request(upstreamUrl.toString(), {
      method: request.method,
      headers,
      body: request.method === "GET" || request.method === "HEAD" ? undefined : request.body,
      redirect: "manual",
    })

    const upstreamResponse = await fetch(proxiedRequest)
    const responseHeaders = new Headers(upstreamResponse.headers)
    responseHeaders.set("x-request-id", requestId)

    const hasCookie = request.headers.has("cookie") || responseHeaders.has("set-cookie")
    if (isProtected || hasCookie) {
      responseHeaders.set("cache-control", "no-store, private")
    }

    return new Response(upstreamResponse.body, {
      status: upstreamResponse.status,
      statusText: upstreamResponse.statusText,
      headers: responseHeaders,
    })
  },
}

export default gateway
