import { test } from "node:test"
import assert from "node:assert/strict"
import { readFileSync } from "node:fs"
import { createRequire } from "node:module"
import { fileURLToPath } from "node:url"
import { join, posix } from "node:path"
const require = createRequire(import.meta.url)
const ts = require("typescript")
const root = fileURLToPath(new URL("../../", import.meta.url))
const read = (p) => readFileSync(join(root, p), "utf8")
/** Runs one source file; its own relative imports are loaded the same way. */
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
      if (name.startsWith("."))
        return load(posix.join(posix.dirname(file), name + ".ts"), imports)
      assert.ok(name in imports, name)
      return imports[name]
    },
    mod,
    mod.exports
  )
  return mod.exports
}
const contracts = {
  ...load("packages/contracts/src/common/identifiers.ts"),
  ...load("packages/contracts/src/common/pagination.ts"),
}
const cases = JSON.parse(read("tests/integration/extension-sdk-cases.json"))
const allowed = new Set(
  JSON.parse(read("docs/api/registry/business-operations.json"))
    .filter((o) => o.approval !== "REPLACED")
    .map((o) => `${o.method} ${o.path}`)
)
for (const family of new Set(cases.map((c) => c.family))) {
  test("approved SDK paths and methods: " + family, async () => {
    const group = cases.filter((c) => c.family === family)
    const mod = load("packages/api-client/src/endpoints/" + family + ".ts", {
      "@swastholink/contracts": contracts,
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
      const ids = Array.from(
        { length: (c.path.match(/\{/g) ?? []).length },
        () => "patient_1"
      )
      const args = [...ids]
      if (c.method === "list") args.push({ page: 2, perPage: 15 })
      else if (c.http !== "GET") args.push({})
      await sdk[c.method](...args)
      const [method, path, options] = calls.pop()
      assert.equal(method, c.http)
      assert.equal(path, c.path.replace(/\{[^}]+\}/g, "patient_1"))
      if (c.method === "list")
        assert.deepEqual(options.query, { page: 2, perPage: 15 })
    }
    for (const c of group) {
      // No call may build a path from an unsafe identifier.
      if (c.path.includes("{"))
        assert.throws(
          () =>
            sdk[c.method](
              "../other",
              ...Array.from(
                { length: Math.max(0, (c.path.match(/\{/g) ?? []).length - 1) },
                () => "patient_1"
              ),
              {}
            ),
          /Invalid identifier/
        )
      if (c.method !== "list") continue
      // The server allows 1 to 50 rows, so a client refuses or corrects other sizes.
      const before = c.path.includes("{")
        ? Array.from(
            { length: (c.path.match(/\{/g) ?? []).length },
            () => "patient_1"
          )
        : []
      for (const perPage of [0, 51, 1.5]) {
        try {
          await sdk.list(...before, { perPage })
        } catch (error) {
          assert.equal(error.message, "Invalid pagination")
          continue
        }
        const size = calls.pop()[2].query.perPage
        assert.ok(Number.isInteger(size) && size >= 1 && size <= 50, size)
      }
    }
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
