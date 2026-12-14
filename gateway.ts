/** The public Worker never looks up a destination from a request header or URL. */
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

function upstreamFor(path: string, env: Env) {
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

function httpsOrigin(value: string) {
  const url = new URL(value)
  if (url.protocol !== "https:" || url.origin !== value) {
    throw new Error("Invalid gateway configuration")
  }
  return url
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
        body: request.body,
        redirect: "manual",
        signal: AbortSignal.timeout(30_000),
      })
      const outgoing = new Headers(response.headers)
      outgoing.delete("x-gateway-secret")
      outgoing.set("x-request-id", id)
      outgoing.set("x-content-type-options", "nosniff")
      outgoing.set("referrer-policy", "same-origin")
      if (
        target.origin !== env.WEB_ORIGIN ||
        headers.has("cookie") ||
        headers.has("authorization") ||
        outgoing.has("set-cookie")
      ) {
        outgoing.set("cache-control", "private, no-store")
        outgoing.delete("cdn-cache-control")
        outgoing.delete("cloudflare-cdn-cache-control")
      }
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
        redirect.host = incoming.host
        outgoing.set("location", redirect.href)
      }
      return new Response(response.body, {
        status: response.status,
        headers: outgoing,
      })
    } catch (error) {
      return error instanceof Error && error.name === "TimeoutError"
        ? fail(504, "Upstream timed out")
        : fail(502, "Upstream unavailable")
    }
  },
}
