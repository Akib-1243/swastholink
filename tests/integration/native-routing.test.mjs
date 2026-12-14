import assert from "node:assert/strict"
import { test } from "node:test"
import { nativeRewrites } from "../../apps/web/native-routing.ts"
import { resolvePublicUrls } from "../../packages/auth/src/redirects/application-url.ts"

const production = {
  NODE_ENV: "production", NEXT_PUBLIC_APP_URL: "https://public.example",
  ACCOUNT_ORIGIN: "https://account.example", PORTAL_ORIGIN: "https://portal.example",
  PROVIDER_ORIGIN: "https://provider.example", ADMIN_ORIGIN: "https://admin.example",
  API_ORIGIN: "https://api.example",
}

test("native local routes use fixed mounts and preserve API prefix", () => {
  assert.deepEqual(nativeRewrites({}).map(r => r.destination), [
    "http://localhost:3001/account/:path*", "http://localhost:3002/portal/:path*",
    "http://localhost:3003/provider/:path*", "http://localhost:3004/admin/:path*",
    "http://localhost:8000/api/:path*",
  ])
})
test("production uses exact fixed origins and segments, no AI or wildcard root", () => {
  assert.equal(nativeRewrites(production).length, 5)
  assert.deepEqual(nativeRewrites(production)[0], {
    source: "/account/:path*", destination: "https://account.example/account/:path*",
  })
})
test("reject missing, insecure, credential-bearing, path-bearing and self-loop origins", () => {
  for (const value of ["", "http://account.example", "https://user:secret@account.example", "https://account.example/account", "https://public.example", "https://portal.example", "https://account.example?x=1", "https://account.example#x"]) {
    assert.throws(() => nativeRewrites({...production, ACCOUNT_ORIGIN: value}))
  }
  assert.throws(() => nativeRewrites({ ...production, NEXT_PUBLIC_APP_URL: "" }))
})
test("native public URLs derive one origin, preserving API client's origin-only contract", () => {
  for (const app of ["web", "account", "portal", "provider", "admin"]) {
    const urls = resolvePublicUrls(app, {canonicalOrigin: "https://public.example"})
    assert.equal(urls.basePath, app === "web" ? "" : "/" + app)
    assert.equal(urls.appUrl, "https://public.example" + urls.basePath)
    assert.equal(urls.apiUrl, "https://public.example")
    assert.equal(urls.accountUrl, "https://public.example/account")
  }
  assert.throws(() => resolvePublicUrls("web", {canonicalOrigin: "https://public.example/account"}))
})
test("legacy mounted and direct URLs remain compatible for rollback", () => {
  assert.equal(resolvePublicUrls("portal", {}).appUrl, "http://localhost:3002")
  assert.equal(resolvePublicUrls("portal", {web:"https://legacy.example",basePath:"/portal"}).appUrl,"https://legacy.example/portal")
})

test("native candidate has fixed app mounts and no legacy deployment files", async () => {
  const { existsSync, readFileSync } = await import("node:fs")
  const root = new URL("../../", import.meta.url)
  const read = path => readFileSync(new URL(path, root), "utf8")
  for (const path of ["gateway.ts", "wrangler.jsonc", "Caddyfile", "compose.yaml", "compose.dev.yaml", ".dev.vars.example"]) {
    assert.equal(existsSync(new URL(path, root)), false, path)
  }
  for (const app of ["account", "portal", "provider", "admin"]) {
    assert.match(read(`apps/${app}/next.config.ts`), new RegExp(`basePath: "/${app}"`))
    assert.doesNotMatch(read(`apps/${app}/next.config.ts`), /NEXT_PUBLIC_ROUTING_MODE|NEXT_PUBLIC_BASE_PATH/)
  }
  for (const app of ["web", "account", "portal", "provider", "admin"]) {
    assert.equal(existsSync(new URL(`apps/${app}/Dockerfile`, root)), false)
    assert.doesNotMatch(read(`apps/${app}/src/config/env.ts`), /NEXT_PUBLIC_ROUTING_MODE|NEXT_PUBLIC_BASE_PATH/)
  }
  assert.equal(existsSync(new URL("services/api/Dockerfile", root)), true)
  assert.equal(existsSync(new URL("services/ai/Dockerfile", root)), true)
  const manifest = JSON.parse(read("package.json"))
  assert.ok(!Object.hasOwn(manifest.devDependencies, "wrangler"))
  assert.ok(!Object.keys(manifest.scripts).some(k => k.startsWith("docker:") || k.includes(":gateway")))
  assert.doesNotMatch(read("pnpm-lock.yaml"), /^\s+wrangler(?:@|:)/m)
})

test("unverified production origin protection is retained", async () => {
  const { readFileSync } = await import("node:fs")
  const read = path => readFileSync(new URL("../../" + path, import.meta.url), "utf8")
  assert.match(read("services/api/config/app.php"), /env\('APP_ENV', 'production'\) === 'production' \|\| env\('REQUIRE_GATEWAY', false\)/)
  assert.match(read("services/api/bootstrap/app.php"), /VerifyGateway::class/)
  assert.match(read("render.yaml"), /key: REQUIRE_GATEWAY\s+value: "true"/)
  assert.doesNotMatch(read("services/api/app/Http/Controllers/HealthCheckController.php"), /localDemo|localhost:8080/)
})

test("optional developer database tooling is absent from the MVP", async () => {
  const { existsSync, readFileSync } = await import("node:fs")
  const root = new URL("../../", import.meta.url)
  for (const path of [".mcp.json", "docs/development/NEON_AGENT_SETUP.md"]) {
    assert.equal(existsSync(new URL(path, root)), false, path)
  }
  const roles = readFileSync(new URL("services/api/database/neon-roles.sql", root), "utf8")
  assert.deepEqual([...roles.matchAll(/^CREATE ROLE (\w+) /gm)].map(m => m[1]), ["swastholink_api", "swastholink_ai"])
})

test("Neon hosted database uses the restricted runtime identity and verified TLS", async () => {
  const { readFileSync } = await import("node:fs")
  const read = path => readFileSync(new URL("../../" + path, import.meta.url), "utf8")
  const blueprint = read("render.yaml")
  assert.match(blueprint, /key: DB_DATABASE\s+value: neondb/)
  assert.match(blueprint, /key: DB_USERNAME\s+value: swastholink_api/)
  assert.match(blueprint, /key: DB_SSLMODE\s+value: verify-full/)
  assert.match(blueprint, /key: DB_PASSWORD\s+sync: false/)
  assert.match(blueprint, /key: DB_HOST\s+sync: false/)
  assert.doesNotMatch(blueprint, /key: DB_USERNAME\s+value: neondb_owner/)
  assert.match(read("services/api/.env.example"), /^DB_DATABASE=swastholink$/m)
  const roles = read("services/api/database/neon-roles.sql")
  for (const role of ["swastholink_api", "swastholink_ai"]) {
    assert.match(roles, new RegExp(`CREATE ROLE ${role} LOGIN NOSUPERUSER NOCREATEDB NOCREATEROLE NOREPLICATION NOBYPASSRLS;`))
  }
  assert.doesNotMatch(roles, /^GRANT\s+neon_superuser/im)
  assert.doesNotMatch(roles, /PASSWORD\s+['"]/i)
  const check = read("services/api/database/neon-runtime-check.sql")
  assert.match(check, /BEGIN READ ONLY;/)
  assert.match(check, /pg_auth_members/)
  assert.match(check, /OPERATOR\(public\.<=>\)/)
  assert.match(read("services/ai/scripts/pgvector-runtime-grants.sql"), /GRANT USAGE ON SCHEMA public/)
})
