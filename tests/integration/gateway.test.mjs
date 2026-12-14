import assert from "node:assert/strict"
import { test } from "node:test"
import gateway from "../../gateway.ts"

const env = {
  PUBLIC_ORIGIN: "https://public.test",
  GATEWAY_SHARED_SECRET: crypto.randomUUID(),
}
for (const app of ["web", "account", "portal", "provider", "admin", "api"]) {
  env[app.toUpperCase() + "_ORIGIN"] = "https://" + app + ".test"
}
const request = (path, init, overrides) =>
  gateway.fetch(new Request(env.PUBLIC_ORIGIN + path, init), {
    ...env,
    ...overrides,
  })

test("routes exact segments, retains paths and query, has no AI destination", async (t) => {
  const upstream = t.mock.method(
    globalThis,
    "fetch",
    async () => new Response("ok")
  )
  for (const [path, app] of Object.entries({
    "/": "web",
    "/portalx": "web",
    "/account": "account",
    "/admin/app": "admin",
    "/provider/w": "provider",
    "/portal/_next/file": "portal",
    "/api/v1/auth/csrf?a=1": "api",
    "/ai": "web",
  })) {
    const response = await request(path)
    assert.equal(
      upstream.mock.calls.at(-1).arguments[0].href,
      "https://" + app + ".test" + path
    )
    if (app !== "web")
      assert.match(response.headers.get("cache-control"), /no-store/)
  }
})

test("replaces edge identity, preserves CSRF, body and independent cookies", async (t) => {
  const spoof = crypto.randomUUID()
  const upstream = t.mock.method(
    globalThis,
    "fetch",
    async () =>
      new Response(null, {
        status: 302,
        headers: [
          ["set-cookie", "a=1; HttpOnly"],
          ["set-cookie", "b=2"],
          ["location", "https://api.test/account?ok=1"],
          ["cdn-cache-control", "public"],
          ["x-gateway-secret", "secret"],
        ],
      })
  )
  const res = await request("/api/v1/auth/login", {
    method: "POST",
    body: "{}",
    headers: {
      "x-request-id": spoof,
      "x-gateway-secret": "bad",
      "x-auth-role": "admin",
      forwarded: "for=bad",
      "x-forwarded-host": "bogus",
      "x-csrf-token": "csrf",
      cookie: "a=1",
      "x-gateway-client-ip": "bad",
      "cf-connecting-ip": "192.0.2.3",
    },
  })
  const { headers, body, redirect } = upstream.mock.calls[0].arguments[1]
  assert.equal(await new Response(body).text(), "{}")
  assert.equal(redirect, "manual")
  assert.equal(headers.get("x-gateway-secret"), env.GATEWAY_SHARED_SECRET)
  assert.equal(headers.get("x-forwarded-host"), "public.test")
  assert.equal(headers.get("x-gateway-client-ip"), "192.0.2.3")
  assert.equal(headers.get("x-csrf-token"), "csrf")
  assert.equal(headers.get("cookie"), "a=1")
  assert(!headers.has("x-auth-role") && !headers.has("forwarded"))
  assert.notEqual(headers.get("x-request-id"), spoof)
  assert.equal(res.headers.get("x-request-id"), headers.get("x-request-id"))
  assert.deepEqual(res.headers.getSetCookie(), ["a=1; HttpOnly", "b=2"])
  assert.equal(res.headers.get("location"), "https://public.test/account?ok=1")
  assert(
    !res.headers.has("x-gateway-secret") &&
      !res.headers.has("cdn-cache-control")
  )
})

test("rejects ambiguous paths and unsafe configuration before dispatch", async (t) => {
  const upstream = t.mock.method(globalThis, "fetch", () => new Response())
  for (const path of ["//other.test", "/api%2Fv1", "/account%5cfoo"])
    assert.equal((await request(path)).status, 400)
  for (const WEB_ORIGIN of [
    "http://web.test",
    "https://user@web.test",
    "https://web.test/other",
    env.PUBLIC_ORIGIN,
  ]) {
    assert.equal((await request("/", {}, { WEB_ORIGIN })).status, 503)
  }
  assert.equal(
    (await request("/", {}, { GATEWAY_SHARED_SECRET: "" })).status,
    503
  )
  assert.equal(
    (await request("/", {}, { PUBLIC_ORIGIN: "https://other.test" })).status,
    403
  )
  assert.equal(upstream.mock.callCount(), 0)
})
test("external redirects, transport errors and timeouts are private and sanitized", async (t) => {
  const upstream = t.mock.method(globalThis, "fetch", () =>
    Response.redirect("https://other.test/")
  )
  for (const status of [502, 502, 504]) {
    const res = await request("/")
    assert.equal(res.status, status)
    assert.match(res.headers.get("cache-control"), /no-store/)
    assert.doesNotMatch(await res.text(), /secret/)
    upstream.mock.mockImplementation(() => {
      throw new DOMException(
        "secret",
        upstream.mock.callCount() === 2 ? "TimeoutError" : "Error"
      )
    })
  }
})
