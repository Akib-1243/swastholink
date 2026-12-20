import assert from "node:assert/strict"
import { test } from "node:test"
import { nativeRewrites } from "../../apps/web/native-routing.ts"
import { resolvePublicUrls } from "../../packages/auth/src/redirects/application-url.ts"

const production = {
  NODE_ENV: "production",
  NEXT_PUBLIC_APP_URL: "https://public.example",
  ACCOUNT_ORIGIN: "https://account.example",
  PORTAL_ORIGIN: "https://portal.example",
  PROVIDER_ORIGIN: "https://provider.example",
  ADMIN_ORIGIN: "https://admin.example",
  API_ORIGIN: "https://api.example",
}

test("native local routes use fixed mounts and preserve API prefix", () => {
  assert.deepEqual(
    nativeRewrites({}).map((r) => r.destination),
    [
      "http://localhost:3001/account/:path*",
      "http://localhost:3002/portal/:path*",
      "http://localhost:3003/provider/:path*",
      "http://localhost:3004/admin/:path*",
      "http://localhost:8000/api/:path*",
    ]
  )
})
test("production uses exact fixed origins and segments, no AI or wildcard root", () => {
  assert.equal(nativeRewrites(production).length, 5)
  assert.deepEqual(nativeRewrites(production)[0], {
    source: "/account/:path*",
    destination: "https://account.example/account/:path*",
  })
})
test("Web builds independently with no configured upstreams; only configured zones are routed", () => {
  assert.deepEqual(nativeRewrites({ NODE_ENV: "production" }), [])
  assert.deepEqual(
    nativeRewrites({
      NODE_ENV: "production",
      NEXT_PUBLIC_APP_URL: "",
      ACCOUNT_ORIGIN: " ",
      API_ORIGIN: "https://api.example",
    }),
    [{ source: "/api/:path*", destination: "https://api.example/api/:path*" }]
  )
  assert.equal(nativeRewrites({ ...production, ACCOUNT_ORIGIN: "" }).length, 4)
})
test("explicit loopback canonical URL supports local next build", () => {
  const localBuild = {
    NODE_ENV: "production",
    NEXT_PUBLIC_APP_URL: "http://localhost:3000",
  }
  assert.deepEqual(nativeRewrites(localBuild), nativeRewrites({}))
  assert.equal(
    nativeRewrites({ ...localBuild, API_ORIGIN: "http://127.0.0.1:8000" }).at(
      -1
    ).destination,
    "http://127.0.0.1:8000/api/:path*"
  )
})
test("Vercel builds reject local origins and omit missing upstreams", () => {
  for (const mode of [{ VERCEL: "1" }, { VERCEL_ENV: "preview" }]) {
    assert.throws(
      () =>
        nativeRewrites({
          NODE_ENV: "production",
          ...mode,
          NEXT_PUBLIC_APP_URL: "http://localhost:3000",
        }),
      /NEXT_PUBLIC_APP_URL/
    )
    assert.throws(
      () =>
        nativeRewrites({
          ...production,
          ...mode,
          ACCOUNT_ORIGIN: "http://localhost:3001",
        }),
      /ACCOUNT_ORIGIN/
    )
    assert.deepEqual(nativeRewrites({ NODE_ENV: "production", ...mode }), [])
  }
})
test("reject malformed, insecure, credential-bearing, path-bearing and self-loop origins", () => {
  for (const value of [
    "not-a-url",
    "http://account.example",
    "https://localhost:3001",
    "https://user:secret@account.example",
    "https://account.example/account",
    "https://public.example",
    "https://account.example?x=1",
    "https://account.example#x",
  ]) {
    assert.throws(
      () => nativeRewrites({ ...production, ACCOUNT_ORIGIN: value }),
      /ACCOUNT_ORIGIN/
    )
  }
  assert.throws(
    () =>
      nativeRewrites({
        ...production,
        ACCOUNT_ORIGIN: "https://portal.example",
      }),
    /Duplicate or self-referencing PORTAL_ORIGIN/
  )
  assert.throws(
    () => nativeRewrites({ ...production, NEXT_PUBLIC_APP_URL: "not-a-url" }),
    /NEXT_PUBLIC_APP_URL/
  )
  assert.throws(
    () =>
      nativeRewrites({
        NODE_ENV: "production",
        ACCOUNT_ORIGIN: "https://swastholink.vercel.app",
      }),
    /ACCOUNT_ORIGIN/
  )
})
test("native public URLs derive one origin, preserving API client's origin-only contract", () => {
  for (const app of ["web", "account", "portal", "provider", "admin"]) {
    const urls = resolvePublicUrls(app, {
      canonicalOrigin: "https://public.example",
    })
    assert.equal(urls.basePath, app === "web" ? "" : "/" + app)
    assert.equal(urls.appUrl, "https://public.example" + urls.basePath)
    assert.equal(urls.apiUrl, "https://public.example")
    assert.equal(urls.accountUrl, "https://public.example/account")
  }
  assert.throws(() =>
    resolvePublicUrls("web", {
      canonicalOrigin: "https://public.example/account",
    })
  )
})
test("legacy mounted and direct URLs remain compatible for rollback", () => {
  assert.equal(resolvePublicUrls("portal", {}).appUrl, "http://localhost:3002")
  assert.equal(
    resolvePublicUrls("portal", {
      web: "https://legacy.example",
      basePath: "/portal",
    }).appUrl,
    "https://legacy.example/portal"
  )
})

test("native candidate has fixed app mounts and no legacy deployment files", async () => {
  const { existsSync, readFileSync } = await import("node:fs")
  const root = new URL("../../", import.meta.url)
  const read = (path) => readFileSync(new URL(path, root), "utf8")
  for (const path of [
    "gateway.ts",
    "wrangler.jsonc",
    "Caddyfile",
    "compose.dev.yaml",
    ".dev.vars.example",
  ]) {
    assert.equal(existsSync(new URL(path, root)), false, path)
  }
  for (const app of ["account", "portal", "provider", "admin"]) {
    assert.match(
      read(`apps/${app}/next.config.ts`),
      new RegExp(`basePath: "/${app}"`)
    )
    assert.doesNotMatch(
      read(`apps/${app}/next.config.ts`),
      /NEXT_PUBLIC_ROUTING_MODE|NEXT_PUBLIC_BASE_PATH/
    )
  }
  for (const app of ["web", "account", "portal", "provider", "admin"]) {
    assert.equal(existsSync(new URL(`apps/${app}/Dockerfile`, root)), false)
    assert.doesNotMatch(
      read(`apps/${app}/src/config/env.ts`),
      /NEXT_PUBLIC_ROUTING_MODE|NEXT_PUBLIC_BASE_PATH/
    )
  }
  assert.equal(existsSync(new URL("services/api/Dockerfile", root)), true)
  assert.equal(existsSync(new URL("services/ai/Dockerfile", root)), true)
  const startHttp = read("services/api/docker/start-http.sh")
  assert.match(startHttp, /mkdir -p \/tmp\/nginx/)
  assert.doesNotMatch(startHttp, /\r/)
  assert.equal(existsSync(new URL("compose.yaml", root)), true)
  const rootCompose = read("compose.yaml")
  assert.match(rootCompose, /dockerfile:\s*services\/api\/Dockerfile/)
  assert.match(rootCompose, /dockerfile:\s*services\/ai\/Dockerfile/)
  assert.match(
    rootCompose,
    /DB_SSLROOTCERT:\s*\/etc\/ssl\/certs\/ca-certificates\.crt/
  )
  assert.doesNotMatch(rootCompose, /DB_HOST:\s*postgres/)
  assert.doesNotMatch(rootCompose, /DB_SSLMODE:\s*disable/)
  assert.doesNotMatch(rootCompose, /\bapps\//)
  const portLines = [
    ...rootCompose.matchAll(/^\s*-\s*["']?([^"'\r\n]+)["']?/gm),
  ].map((m) => m[1])
  assert.ok(portLines.length >= 4)
  for (const mapping of portLines) {
    if (/^\d|^0\.0\.0\.0:|^127\.0\.0\.1:/.test(mapping)) {
      assert.match(mapping, /^127\.0\.0\.1:\d+:\d+$/)
    }
  }
  const manifest = JSON.parse(read("package.json"))
  assert.ok(!Object.hasOwn(manifest.devDependencies, "wrangler"))
  assert.ok(
    !Object.keys(manifest.scripts).some(
      (k) => k.startsWith("docker:") || k.includes(":gateway")
    )
  )
  assert.doesNotMatch(read("pnpm-lock.yaml"), /^\s+wrangler(?:@|:)/m)
})

test("native candidate has no legacy origin credentials and retains application security", async () => {
  const { readFileSync, existsSync } = await import("node:fs")
  const root = new URL("../../", import.meta.url)
  const read = (path) => readFileSync(new URL(path, root), "utf8")
  const forbidden =
    /REQUIRE_GATEWAY|GATEWAY_SHARED_SECRET|VerifyGateway|acceptsGatewayRequest|X-Gateway-Secret|X-Gateway-Client-IP/i
  for (const path of [
    "render.yaml",
    "turbo.json",
    ".github/workflows/ci.yml",
    "services/api/config/app.php",
    "services/api/bootstrap/app.php",
    "services/api/.env.example",
    "services/api/phpunit.xml",
    "services/api/app/Http/Controllers/HealthCheckController.php",
    "packages/auth/src/server/request-context.ts",
  ]) {
    assert.doesNotMatch(read(path), forbidden, path)
  }
  for (const app of ["web", "account", "portal", "provider", "admin"]) {
    if (app === "web")
      assert.equal(existsSync(new URL(`apps/${app}/src/proxy.ts`, root)), false)
    for (const file of [".env.example", "src/lib/api/server.ts"])
      assert.doesNotMatch(read(`apps/${app}/${file}`), forbidden)
  }
  // A signed-in app's proxy only passes the page address on; it never decides access.
  for (const app of ["account", "portal", "provider", "admin"]) {
    const proxy = read(`apps/${app}/src/proxy.ts`)
    assert.match(proxy, /headers\.set\(RETURN_PATH_HEADER,/)
    assert.doesNotMatch(proxy, forbidden)
    assert.doesNotMatch(
      proxy,
      /redirect|rewrite|fetch\(|cookie|authorization|process\.env/i
    )
  }
  assert.match(read("services/api/bootstrap/app.php"), /ValidateOrigin::class/)
  assert.match(
    read("services/api/bootstrap/app.php"),
    /AddSecurityHeaders::class/
  )
  assert.match(
    read("services/api/routes/modules/platform.php"),
    /auth:web.*account.active.*throttle:api/
  )
  assert.match(
    read("services/api/app/Http/Middleware/AddSecurityHeaders.php"),
    /no-store, private/
  )
  assert.match(read("services/api/routes/api.php"), /bearerToken/)
  assert.match(
    read("services/api/app/Http/Controllers/HealthCheckController.php"),
    /verify-full/
  )
})

test("optional developer database tooling is absent", async () => {
  const { existsSync, readFileSync } = await import("node:fs")
  const root = new URL("../../", import.meta.url)
  for (const path of [".mcp.json", "docs/development/NEON_AGENT_SETUP.md"]) {
    assert.equal(existsSync(new URL(path, root)), false, path)
  }
  const roles = readFileSync(
    new URL("services/api/database/neon-roles.sql", root),
    "utf8"
  )
  assert.deepEqual(
    [...roles.matchAll(/^CREATE ROLE (\w+) /gm)].map((m) => m[1]),
    ["swastholink_api", "swastholink_ai"]
  )
})

test("Neon hosted database uses the restricted runtime identity and verified TLS", async () => {
  const { readFileSync } = await import("node:fs")
  const read = (path) =>
    readFileSync(new URL("../../" + path, import.meta.url), "utf8")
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
    assert.match(
      roles,
      new RegExp(
        `CREATE ROLE ${role} LOGIN NOSUPERUSER NOCREATEDB NOCREATEROLE NOREPLICATION NOBYPASSRLS;`
      )
    )
  }
  assert.doesNotMatch(roles, /^GRANT\s+neon_superuser/im)
  assert.doesNotMatch(roles, /PASSWORD\s+['"]/i)
  const check = read("services/api/database/neon-runtime-check.sql")
  assert.match(check, /BEGIN READ ONLY;/)
  assert.match(check, /pg_auth_members/)
  assert.match(check, /OPERATOR\(public\.<=>\)/)
  assert.match(
    read("services/ai/scripts/pgvector-runtime-grants.sql"),
    /GRANT USAGE ON SCHEMA public/
  )
})

test("native hosted session settings share one browser origin and explicit proxy trust", async () => {
  const { readFileSync } = await import("node:fs")
  const read = (path) =>
    readFileSync(new URL("../../" + path, import.meta.url), "utf8")
  const blueprint = read("render.yaml")
  for (const [name, value] of Object.entries({
    APP_URL: "https://swastholink.vercel.app",
    ACCOUNT_APP_URL: "https://swastholink.vercel.app/account",
    CORS_ALLOWED_ORIGINS: "https://swastholink.vercel.app",
    SESSION_COOKIE: "swastholink-session",
    SESSION_DRIVER: "database",
    SESSION_ENCRYPT: '"true"',
    SESSION_SECURE_COOKIE: '"true"',
    SESSION_HTTP_ONLY: '"true"',
    SESSION_PATH: "/",
    SESSION_SAME_SITE: "lax",
    SESSION_PARTITIONED_COOKIE: '"false"',
  })) {
    assert.match(
      blueprint,
      new RegExp(
        `key: ${name}\\s+value: ${value.replaceAll(".", "\\.")}(?:\\s|$)`
      )
    )
  }
  assert.doesNotMatch(blueprint, /key: SESSION_DOMAIN|key: TRUSTED_PROXY_IPS/)
  assert.match(blueprint, /key: MAIL_MAILER\s+value: resend/)
  assert.match(blueprint, /key: RESEND_API_KEY\s+sync: false/)
  assert.match(blueprint, /key: MAIL_FROM_ADDRESS\s+sync: false/)
  assert.match(blueprint, /key: MAIL_FROM_NAME\s+value: SwasthoLink/)
  assert.match(blueprint, /key: PAYMENT_WEBHOOK_SECRET\s+sync: false/)
  assert.match(
    read("services/api/bootstrap/app.php"),
    /trustProxies\(headers: Request::HEADER_X_FORWARDED_FOR \| Request::HEADER_X_FORWARDED_PROTO\)/
  )
  assert.match(
    read("services/api/config/trustedproxy.php"),
    /env\('TRUSTED_PROXY_IPS', ''\)/
  )
  assert.match(
    read("packages/api-client/src/browser/index.ts"),
    /credentials: options.credentials \?\? "include"/
  )
  assert.match(
    read("packages/api-client/src/browser/index.ts"),
    /csrfProtection: true/
  )
  assert.match(
    read("packages/api-client/src/transport/csrf.ts"),
    /\/api\/v1\/auth\/csrf/
  )
  assert.match(
    read("packages/auth/src/server/request-context.ts"),
    /matches.length === 1/
  )
  assert.match(read("services/api/routes/web.php"), /modules\/platform\.php/)
})
