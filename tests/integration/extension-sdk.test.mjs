import { test } from "node:test"
import assert from "node:assert/strict"
import { readFileSync } from "node:fs"
import { createRequire } from "node:module"
import { fileURLToPath } from "node:url"
import { join } from "node:path"
const require = createRequire(import.meta.url)
const ts = require("typescript")
const root = fileURLToPath(new URL("../../", import.meta.url))
const read = (p) => readFileSync(join(root, p), "utf8")
function load(file, imports = {}) {
  const result = ts.transpileModule(read(file), {
    compilerOptions: {
      module: ts.ModuleKind.CommonJS,
      target: ts.ScriptTarget.ES2022,
    },
    reportDiagnostics: true,
  })
  assert.equal(
    result.diagnostics.filter((d) => d.category === ts.DiagnosticCategory.Error)
      .length,
    0,
    file
  )
  const mod = { exports: {} }
  new Function("require", "module", "exports", result.outputText)(
    (name) => {
      assert.ok(name in imports, name)
      return imports[name]
    },
    mod,
    mod.exports
  )
  return mod.exports
}
const identifiers = load("packages/contracts/src/common/identifiers.ts")
const cases = JSON.parse(read("tests/integration/extension-sdk-cases.json"))
const baseline = read("docs/api/MVP_ROUTES.md")
  .split("## 4. Proposed Laravel")[1]
  .split("## 5.")[0]
const allowed = new Set(
  [
    ...baseline.matchAll(
      /\|\s*(GET|POST|PATCH|PUT|DELETE)\s*\|\s*`(\/api\/v1\/[^`]+)`/g
    ),
  ].map((m) => m[1] + " " + m[2])
)
for (const family of new Set(cases.map((c) => c.family))) {
  test("approved SDK paths and methods: " + family, async () => {
    const group = cases.filter((c) => c.family === family)
    const mod = load("packages/api-client/src/endpoints/" + family + ".ts", {
      "@swastholink/contracts": identifiers,
    })
    const calls = []
    const transport = Object.fromEntries(
      ["get", "post", "patch", "put", "delete"].map((m) => [
        m,
        async (path, options) => {
          calls.push([m.toUpperCase(), path, options])
          return { ok: true }
        },
      ])
    )
    const sdk = Object.values(mod)[0](transport)
    assert.deepEqual(Object.keys(sdk).sort(), group.map((c) => c.method).sort())
    for (const c of group) {
      assert.ok(allowed.has(c.http + " " + c.path))
      const hasId = c.path.includes("{")
      const args = hasId ? ["patient_1"] : []
      if (c.method === "list") args.push({ page: 2, perPage: 15 })
      else if (c.http !== "GET") args.push({})
      await sdk[c.method](...args)
      const [method, path, options] = calls.pop()
      assert.equal(method, c.http)
      assert.equal(path, c.path.replace(/\{[^}]+\}/g, "patient_1"))
      if (c.method === "list")
        assert.deepEqual(options.query, { page: 2, per_page: 15 })
    }
    if (sdk.list) assert.throws(() => sdk.list({ page: 0 }))
    if (sdk.getById) assert.throws(() => sdk.getById("../other"))
  })
}

test("standard auth headers survive while caller-supplied forwarding and identity headers are rejected", () => {
  const { buildRequestHeaders } = load(
    "packages/api-client/src/transport/headers.ts"
  )
  const headers = buildRequestHeaders({
    headers: {
      Cookie: "swastholink-session=synthetic",
      Authorization: "Bearer synthetic",
      "X-CSRF-TOKEN": "synthetic",
      "X-XSRF-TOKEN": "synthetic",
    },
  })
  for (const name of [
    "Cookie",
    "Authorization",
    "X-CSRF-TOKEN",
    "X-XSRF-TOKEN",
  ])
    assert.ok(headers.get(name))
  for (const name of [
    "X-Forwarded-For",
    "X-Forwarded-Proto",
    "X-Forwarded-Host",
    "X-Auth-Role",
    "X-User-ID",
  ])
    assert.throws(
      () => buildRequestHeaders({ headers: { [name]: "synthetic" } }),
      /Disallowed HTTP header/
    )
})
