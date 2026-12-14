/** SwasthoLink: fixed upstream, single-origin gateway. */
export interface Env {
  PUBLIC_ORIGIN: string
  WEB_ORIGIN: string
  ACCOUNT_ORIGIN: string
  PORTAL_ORIGIN: string
  PROVIDER_ORIGIN: string
  ADMIN_ORIGIN: string
  API_ORIGIN: string
  GATEWAY_SHARED_SECRET: string
}

function upstreamFor(path: string, env: Env): string {
  switch (path.split("/")[1]) {
    case "account":
      return env.ACCOUNT_ORIGIN
    case "portal":
      return env.PORTAL_ORIGIN
    case "provider":
      return env.PROVIDER_ORIGIN
    case "admin":
      return env.ADMIN_ORIGIN
    case "api":
      return env.API_ORIGIN
    default:
      return env.WEB_ORIGIN
  }
}

function httpsOrigin(value: string): URL {
  const url = new URL(value)
  if (
    url.protocol !== "https:" ||
    url.origin !== value ||
    url.username ||
    url.password
  ) {
    throw new Error("Invalid gateway configuration")
  }
  return url
}

// Cloudflare's getAll supports Set-Cookie; modern runtimes expose getSetCookie.
function copyResponseHeaders(source: Headers): Headers {
  const result = new Headers(source)
  const extended = source as Headers & {
    getAll?: (name: string) => string[]
    getSetCookie?: () => string[]
  }
  if (source.has("set-cookie")) {
    const cookies =
      typeof extended.getSetCookie === "function"
        ? extended.getSetCookie()
        : typeof extended.getAll === "function"
          ? extended.getAll("Set-Cookie")
          : undefined
    if (!cookies?.length) throw new Error("Cookie forwarding unavailable")
    result.delete("set-cookie")
    for (const cookie of cookies) result.append("set-cookie", cookie)
  }
  return result
}

export default {
  async fetch(request: Request, env: Env): Promise<Response> {
    const id = crypto.randomUUID()
    const incoming = new URL(request.url)
    const fail = (status: number, title: string) =>
      Response.json(
        { type: "about:blank", title, status, request_id: id },
        {
          status,
          headers: {
            "cache-control": "private, no-store",
            "x-request-id": id,
            "content-type": "application/problem+json",
            "x-content-type-options": "nosniff",
          },
        }
      )

    let target: URL
    try {
      if (incoming.origin !== httpsOrigin(env.PUBLIC_ORIGIN).origin)
        return fail(403, "Invalid origin")
      if (
        !env.GATEWAY_SHARED_SECRET ||
        env.GATEWAY_SHARED_SECRET.trim().length < 32
      ) {
        return fail(503, "Gateway unavailable")
      }
      if (/^\/\/|%2f|%5c/i.test(incoming.pathname))
        return fail(400, "Invalid path")
      target = httpsOrigin(upstreamFor(incoming.pathname, env))
      if (target.origin === incoming.origin)
        return fail(503, "Gateway unavailable")
    } catch {
      return fail(503, "Gateway unavailable")
    }
    target.pathname = incoming.pathname
    target.search = incoming.search
    const headers = new Headers(request.headers)
    for (const name of [...headers.keys()]) {
      if (
        /^(host$|forwarded$|x-forwarded-|x-gateway-|x-auth-|x-real-ip$|x-middleware-|x-invoke-|x-original-url$|x-rewrite-url$|x-request-id$|cf-|true-client-ip$)/i.test(
          name
        )
      ) {
        headers.delete(name)
      }
    }
    headers.set("x-request-id", id)
    headers.set("x-forwarded-host", incoming.host)
    headers.set("x-forwarded-proto", "https")
    headers.set("x-gateway-secret", env.GATEWAY_SHARED_SECRET)
    const ip = request.headers.get("cf-connecting-ip")
    if (ip) headers.set("x-gateway-client-ip", ip)

    try {
      const response = await fetch(target, {
        method: request.method,
        headers,
        body:
          request.method === "GET" || request.method === "HEAD"
            ? undefined
            : request.body,
        redirect: "manual",
        cache: "no-store",
        signal: AbortSignal.timeout(30_000),
      })
      const outgoing = copyResponseHeaders(response.headers)
      for (const name of [...outgoing.keys()]) {
        if (/^x-gateway-/i.test(name)) outgoing.delete(name)
      }
      outgoing.set("x-request-id", id)
      outgoing.set("x-content-type-options", "nosniff")
      outgoing.set("referrer-policy", "same-origin")
      // Conservative MVP default; public caching requires separate verification.
      outgoing.set("cache-control", "private, no-store")
      outgoing.delete("cdn-cache-control")
      outgoing.delete("cloudflare-cdn-cache-control")
      outgoing.delete("vercel-cdn-cache-control")
      const location = outgoing.get("location")
      if (location) {
        const redirect = new URL(location, target)
        if (
          redirect.username ||
          redirect.password ||
          (redirect.origin !== target.origin &&
            redirect.origin !== incoming.origin)
        ) {
          return fail(502, "Invalid upstream redirect")
        }
        outgoing.set(
          "location",
          `${incoming.origin}${redirect.pathname}${redirect.search}${redirect.hash}`
        )
      }
      return new Response(response.body, {
        status: response.status,
        headers: outgoing,
      })
    } catch (error) {
      const status =
        error instanceof Error && error.name === "TimeoutError" ? 504 : 502
      console.error({
        event: "gateway.upstream.failed",
        request_id: id,
        status,
      })
      return fail(
        status,
        status === 504 ? "Upstream timed out" : "Upstream unavailable"
      )
    }
  },
}
