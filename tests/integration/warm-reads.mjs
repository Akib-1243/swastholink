// Run only on the disposable local stack after a quiet minute for registration limits.
import assert from "node:assert/strict"
import { setTimeout as delay } from "node:timers/promises"

const origin = process.env.TEST_ORIGIN || "http://localhost:3000"
if (!["http://localhost:3000"].includes(origin)) {
  throw new Error("Use only a disposable local synthetic-data test stack")
}
const headers = {
  accept: "application/json",
  origin,
  "content-type": "application/json",
}
const api = origin + "/api/v1"
function sessionCookie(response) {
  const session = response.headers
    .getSetCookie()
    .find((c) => c.startsWith("swastholink-session="))
  assert.ok(session)
  return session.split(";")[0]
}

async function syntheticUser() {
  const csrf = await fetch(api + "/auth/csrf", { headers })
  const password = crypto.randomUUID()
  const email = crypto.randomUUID() + "@example.test"
  const signup = await fetch(api + "/auth/register", {
    method: "POST",
    headers: {
      ...headers,
      cookie: sessionCookie(csrf),
      "x-csrf-token": (await csrf.json()).token,
    },
    body: JSON.stringify({
      name: "Synthetic Read",
      email,
      password,
      password_confirmation: password,
    }),
  })
  assert.equal(
    signup.status,
    200,
    "Registration failed with status " + signup.status
  )
  await signup.body.cancel()
  return { email, cookie: sessionCookie(signup) }
}

const users = await Promise.all(Array.from({ length: 10 }, syntheticUser))
const elapsed = []
let failures = 0
const start = performance.now()
await Promise.all(
  users.map(async (user) => {
    while (performance.now() - start < 120000) {
      const before = performance.now()
      try {
        const response = await fetch(api + "/identity/me", {
          headers: { ...headers, cookie: user.cookie },
          signal: AbortSignal.timeout(15000),
        })
        if (
          response.status !== 200 ||
          (await response.json()).email !== user.email
        )
          failures++
      } catch {
        failures++
      }
      elapsed.push(performance.now() - before)
      await delay(1000)
    }
  })
)
elapsed.sort((a, b) => a - b)
const p95 = elapsed[Math.ceil(0.95 * elapsed.length) - 1]
console.log(
  JSON.stringify({
    users: users.length,
    seconds: (performance.now() - start) / 1000,
    reads: elapsed.length,
    failures,
    p95ms: p95,
  })
)
assert.ok(p95 <= 1500 && failures / elapsed.length < 0.01)
