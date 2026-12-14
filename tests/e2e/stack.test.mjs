import { test } from "node:test"
import assert from "node:assert/strict"

const origin = process.env.TEST_ORIGIN || "http://localhost:3000"
if (!["http://localhost:3000"].includes(origin)) {
  throw new Error("Use only a disposable local synthetic-data test stack")
}
const api = origin + "/api/v1"
const headers = {
  accept: "application/json",
  origin,
  "content-type": "application/json",
}

test("routes each frontend's static resources, retains prefixes and checks API readiness", async () => {
  for (const path of ["", "/account", "/admin", "/provider", "/portal"]) {
    const res = await fetch(origin + path + "/robots.txt", {
      redirect: "error",
    })
    assert.equal(res.status, 200, path + " robots")
    assert.match(res.headers.get("content-type"), /^text\/plain/)
    await res.body.cancel()
  }
  const ready = await fetch(origin + "/api/health/ready")
  assert.equal(ready.status, 200)
  assert.equal((await ready.json()).status, "ready")
})

test("synthetic browser session survives repeated reads and is rejected after logout", async () => {
  let cookie = ""
  const call = async (route, status, data, token, requestOrigin = origin) => {
    const res = await fetch(api + "/auth/" + route, {
      method: data ? "POST" : "GET",
      redirect: "error",
      headers: {
        ...headers,
        cookie,
        origin: requestOrigin,
        ...(token ? { "x-csrf-token": token } : {}),
      },
      body: JSON.stringify(data),
    })
    assert.equal(res.status, status, route + " returned " + res.status)
    assert.match(res.headers.get("cache-control"), /no-store/)
    assert.match(res.headers.get("x-request-id") || "", /^[a-f0-9-]{36}$/i)
    const cookies = res.headers.getSetCookie()
    const session = cookies.find((c) => c.startsWith("swastholink-session="))
    if (route === "csrf" && status === 200) {
      const csrfCookie = cookies.find((c) => c.startsWith("XSRF-TOKEN="))
      assert.ok(session, "session Set-Cookie was not forwarded")
      assert.ok(csrfCookie, "CSRF Set-Cookie was not forwarded")
      assert.doesNotMatch(csrfCookie, /HttpOnly|domain=/i)
      assert.match(csrfCookie, /path=\//i)
    }
    if (session) {
      assert.match(session, /HttpOnly/i)
      assert.match(session, /SameSite=Lax/i)
      assert.match(session, /path=\//i)
      assert.doesNotMatch(session, /domain=/i)
      cookie = session.split(";")[0]
    }
    return res.json()
  }
  const { token } = await call("csrf", 200)
  assert.ok(token && cookie)
  await call("register", 419, {})
  await call("register", 403, {}, token, "https://other.test")
  const email = crypto.randomUUID() + "@example.test"
  const password = crypto.randomUUID()
  const profile = await call(
    "register",
    200,
    {
      name: "Synthetic Test",
      email,
      password,
      password_confirmation: password,
    },
    token
  )
  assert.equal(profile.identity.email, email)
  const loginCookie = cookie
  for (let i = 0; i < 4; i++) {
    const session = await call("session", 200)
    assert.equal(session.identity.id, profile.identity.id)
    assert.equal(session.sessionId, profile.sessionId)
  }
  const csrf = await call("csrf", 200)
  await call("logout", 200, {}, csrf.token)
  cookie = loginCookie
  await call("session", 401)
})
