// Isolated native tests only. Run a local disposable PostgreSQL database and local Mailpit.
import { fileURLToPath } from "node:url"
import test from "node:test"
import { execFileSync } from "node:child_process"
import assert from "node:assert/strict"
import { randomUUID } from "node:crypto"
import { setTimeout as delay } from "node:timers/promises"

const origin = "http://localhost:3000"
const mailbox = "http://localhost:8025/api/v1"
const emailAddress = () => randomUUID() + "@example.test"

// Check the actual local Laravel config before synthetic HTTP mutations.
execFileSync("php", ["-r", String.raw`
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
if (!app()->environment('local','testing') || !filter_var(env('ALLOW_ISOLATED_TESTS', false), FILTER_VALIDATE_BOOLEAN) || config('database.default') !== 'pgsql' || config('database.connections.pgsql.url') || !in_array(Illuminate\Support\Facades\DB::connection()->getConfig('host'), ['localhost','127.0.0.1'], true) || Illuminate\Support\Facades\DB::connection()->getDatabaseName() !== 'swastholink_test' || !in_array(config('mail.mailers.smtp.host'), ['localhost','127.0.0.1'], true) || config('app.url') !== 'http://localhost:3000') exit(2);
`], {cwd: fileURLToPath(new URL("../../services/api/", import.meta.url)), timeout:15000})


async function message(email, pattern) {
  for (let i = 0; i < 20; i++) {
    const { messages } = await (await fetch(mailbox + "/messages")).json()
    for (const item of messages.filter((m) =>
      m.To.some((to) => to.Address === email)
    )) {
      const { Text } = await (
        await fetch(mailbox + "/message/" + item.ID)
      ).json()
      const match = pattern.exec(Text)
      if (match) return match[1]
    }
    await delay(250)
  }
  assert.fail("No matching synthetic message received")
}

function browser() {
  let cookie = "",
    csrf = ""
  async function call(path, data, expected = 200, extra = {}) {
    const res = await fetch(origin + "/api/v1/" + path, {
      method: data ? "POST" : "GET",
      headers: {
        origin,
        cookie,
        accept: "application/json",
        "content-type": "application/json",
        "x-csrf-token": csrf,
        ...extra,
      },
      body: data ? JSON.stringify(data) : undefined,
      redirect: "error",
    })
    const session = res.headers
      .getSetCookie()
      .find((c) => c.startsWith("swastholink-session="))
    if (session) cookie = session.split(";")[0]
    assert.match(res.headers.get("cache-control") ?? "", /no-store/)
    assert.ok(
      [expected].flat().includes(res.status),
      path + " returned " + res.status
    )
    const body = res.status === 204 ? null : await res.json()
    return { body, status: res.status }
  }
  async function refresh() {
    csrf = (await call("auth/csrf")).body.token
  }
  return { call, refresh }
}

async function register() {
  const client = browser()
  const email = emailAddress(),
    password = randomUUID()
  await client.refresh()
  const { body } = await client.call("auth/register", {
    email,
    name: "Synthetic User",
    password,
    password_confirmation: password,
  })
  await client.refresh()
  await client.call("auth/email/resend", {}, 202)
  const link = await message(
    email,
    /(http:\/\/localhost:3000\/account\/verify-email\?[^\s)<>]+)/
  )
  const challenge = Object.fromEntries(new URL(link).searchParams)
  await client.call("auth/email/verify", challenge)
  return { ...client, email, password, id: body.identity.id }
}

test("two simultaneous registrations establish one canonical identity", async () => {
  const a = browser(),
    b = browser()
  await Promise.all([a.refresh(), b.refresh()])
  const email = emailAddress(),
    password = randomUUID()
  const attempt = (client, email) =>
    client.call(
      "auth/register",
      {
        email,
        name: "Concurrent Test",
        password,
        password_confirmation: password,
      },
      [200, 422]
    )
  const results = await Promise.all([
    attempt(a, email),
    attempt(b, email.toUpperCase()),
  ])
  assert.deepEqual(results.map((r) => r.status).sort(), [200, 422])
})

test("single-use invitations, independent tabs, workspace revocation and owner continuity", async () => {
  const owner = await register(),
    guest = await register()
  const { body: org } = await owner.call(
    "onboarding/organization",
    {
      name: "Synthetic Clinic",
      slug: "clinic-" + randomUUID(),
      organizationType: "clinic",
    },
    201
  )
  const workspaceId = org.workspaceId
  const create = () =>
    owner.call(
      "platform/organizations/" + org.id + "/workspaces",
      { name: "Second workspace" },
      201,
      { "Idempotency-Key": "branch-" + org.id }
    )
  const [a, b] = await Promise.all([create(), create()])
  assert.equal(a.body.id, b.body.id)
  await owner.call(
    "memberships/invitations",
    { email: guest.email, workspaceId },
    202
  )
  const token = await message(guest.email, /#invitation=([A-Za-z0-9]{64})/)
  const accept = () =>
    guest.call("memberships/invitations/accept", { token }, [201, 404])
  const results = await Promise.all([accept(), accept()])
  assert.deepEqual(results.map((r) => r.status).sort(), [201, 404])
  const member = results.find((r) => r.status === 201).body
  await guest.call("workspaces/" + workspaceId)
  await guest.call("workspaces/" + a.body.id, undefined, 403)
  const directory = (await owner.call("memberships?workspaceId=" + workspaceId))
    .body.data
  const original = directory.find((m) => m.userId === owner.id)
  await owner.call(
    "authorization/accounts/" + guest.id + "/roles/grant",
    { workspaceId, roleCode: "workspace_owner" },
    204
  )
  const leave = (client, id) =>
    client.call(
      "memberships/" + id + "/leave",
      { reasonCode: "user_request" },
      [200, 409]
    )
  const departures = await Promise.all([
    leave(owner, original.id),
    leave(guest, member.id),
  ])
  assert.deepEqual(departures.map((r) => r.status).sort(), [200, 409])
  const departed = departures[0].status === 200 ? owner : guest
  for (let i = 0; i < 3; i++)
    await departed.call("workspaces/" + workspaceId, undefined, 403)
  await owner.call("workspaces/" + a.body.id)
})

test("concurrent recovery consumes the broker token once and revokes prior sessions", async () => {
  const user = await register()
  const a = browser(),
    b = browser()
  await Promise.all([a.refresh(), b.refresh()])
  await a.call("auth/password/forgot", { email: user.email }, 202)
  const token = await message(
    user.email,
    /reset-password\?token=([a-zA-Z0-9]+)/
  )
  const password = randomUUID()
  const reset = (client) =>
    client.call(
      "auth/password/reset",
      { email: user.email, token, password, password_confirmation: password },
      [200, 422]
    )
  const results = await Promise.all([reset(a), reset(b)])
  assert.deepEqual(results.map((r) => r.status).sort(), [200, 422])
  await user.call("auth/session", undefined, 401)
  await a.call("auth/session", undefined, 401)
})

test("simultaneous administrator suspensions preserve one active administrator and invalidate old sessions", async () => {
  const left = await register()
  const right = await register()
  // Only the disposable local test stack may provision these two freshly registered fixtures.
  function fixture(operation) {
    execFileSync(
      "php",
      [
        "--",
        operation,
        left.email,
        right.email,
      ],
      {
        cwd: fileURLToPath(new URL("../../services/api/", import.meta.url)),
        timeout: 15000,
        input: String.raw`<?php
      require 'vendor/autoload.php';
      $app=require 'bootstrap/app.php';
      $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
      if (!app()->environment('local', 'testing') || !filter_var(env('ALLOW_ISOLATED_TESTS', false), FILTER_VALIDATE_BOOLEAN) || config('database.default') !== 'pgsql' || config('database.connections.pgsql.url') || !in_array(Illuminate\Support\Facades\DB::connection()->getConfig('host'), ['localhost','127.0.0.1'], true) || Illuminate\Support\Facades\DB::connection()->getDatabaseName() !== 'swastholink_test' || !in_array(config('mail.mailers.smtp.host'), ['localhost','127.0.0.1'], true)) exit(2);
      $role=App\Modules\Platform\Authorization\Models\Role::where('code','platform_admin')->firstOrFail();
      $users=App\Modules\Platform\Identity\Models\User::whereIn('email',array_slice($argv,2))->where('name','Synthetic User')->where('created_at','>',now()->subMinutes(5))->get();
      if ($users->count()!==2) exit(3);
      foreach ($users as $user) {
        if ($argv[1]==='setup') $user->roles()->attach($role->id);
        else $user->roles()->detach($role->id);
      }
`,
      }
    )
  }
  try {
    fixture("setup")
    const transition = (actor, subject, action) =>
      actor.call(
        "identity/accounts/" + subject.id + "/" + action,
        { reasonCode: "security_review" },
        [200, 401, 403]
      )
    const results = await Promise.all([
      transition(left, right, "suspend"),
      transition(right, left, "suspend"),
    ])
    assert.equal(results.filter((r) => r.status === 200).length, 1)
    const [winner, suspended] =
      results[0].status === 200 ? [left, right] : [right, left]
    await suspended.call("auth/session", undefined, 401)
    assert.equal((await transition(winner, suspended, "restore")).status, 200)
    await suspended.call("auth/session", undefined, 401)
    const owner = await register()
    const { body: org } = await owner.call(
      "onboarding/organization",
      {
        name: "Lifecycle Clinic",
        slug: "clinic-" + randomUUID(),
        organizationType: "clinic",
      },
      201
    )
    const resource = "platform/organizations/" + org.id
    const suspend = () =>
      winner.call(
        resource + "/suspend",
        { reasonCode: "security_review" },
        [200, 409]
      )
    const [first, second, created] = await Promise.all([
      suspend(),
      suspend(),
      owner.call(
        resource + "/workspaces",
        { name: "Concurrent creation" },
        [201, 403]
      ),
    ])
    assert.deepEqual([first.status, second.status].sort(), [200, 409])
    await owner.call(
      resource + "/workspaces",
      { name: "Blocked creation" },
      403
    )
    await owner.call("workspaces/" + org.workspaceId, undefined, 403)
    await winner.call(resource + "/restore", { reasonCode: "resolved" })
    assert.equal(
      (await owner.call("workspaces")).body.length,
      created.status === 201 ? 2 : 1
    )
    const audit = await winner.call("audit-events?action=account.suspend")
    assert.ok(audit.body.data.some((row) => row.targetId === suspended.id))
  } finally {
    fixture("cleanup")
  }
})

test("one shared throttle blocks further credential attempts on either replica", async () => {
  const guest = browser()
  await guest.refresh()
  const email = emailAddress()
  const attempt = (expected) =>
    guest.call("auth/login", { email, password: randomUUID() }, expected)
  for (let i = 0; i < 5; i++) await attempt(401)
  await attempt(429)
  await attempt(429)
})
