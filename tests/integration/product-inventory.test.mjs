import { test } from "node:test"
import assert from "node:assert/strict"
import { readdirSync, readFileSync, existsSync } from "node:fs"
import { join, relative } from "node:path"
import { fileURLToPath } from "node:url"

const root = fileURLToPath(new URL("../../", import.meta.url))
function walk(dir) {
  return readdirSync(dir, { withFileTypes: true }).flatMap((e) => {
    const p = join(dir, e.name)
    return e.isDirectory() ? walk(p) : [p]
  })
}
const read = (p) => readFileSync(join(root, p), "utf8")
const files = (p) =>
  walk(join(root, p)).map((p) => relative(root, p).replaceAll("\\", "/"))

const json = (p) => JSON.parse(read(p))
const operations = json("docs/api/registry/business-operations.json")
const active = operations.filter((o) => o.approval !== "REPLACED")

// Every registered v1.0 page file and module folder now exists, so the minimum is
// the full register. A folder may still be an empty scaffold.
test("every page file is registered and none is lost", () => {
  const minimum = {
    web: 30,
    account: 39,
    portal: 94,
    provider: 199,
    admin: 103,
  }
  const pages = files("apps").filter((p) =>
    /\/src\/app\/(.*\/)?page\.tsx$/.test(p)
  )
  let registered = 0
  for (const [app, count] of Object.entries(minimum)) {
    const register = json(`docs/applications/${app}/pages.json`).map(
      (page) => page.file
    )
    const built = pages.filter((p) => p.startsWith(`apps/${app}/`))
    registered += new Set(register).size
    assert.deepEqual(
      built.filter((p) => !register.includes(p)),
      [],
      `${app} has pages missing from its register`
    )
    assert.ok(built.length >= count, `${app} lost pages: ${built.length}`)
  }
  assert.equal(registered, 465)
})

test("modules, operations and tables match the v1.0 registers", () => {
  const dirs = (p) =>
    readdirSync(join(root, p), { withFileTypes: true })
      .filter((e) => e.isDirectory())
      .map((e) => e.name)
  const planned = new Set(operations.map((o) => `${o.domain}/${o.module}`))
  const built = dirs("services/api/app/Modules").flatMap((domain) =>
    dirs(`services/api/app/Modules/${domain}`).map((m) => `${domain}/${m}`)
  )
  assert.equal(planned.size, 215)
  assert.deepEqual(
    built.filter((m) => !planned.has(m)),
    []
  )
  assert.deepEqual(
    [...planned].filter((m) => !built.includes(m)),
    [],
    "modules were lost"
  )

  const servedSection = read("docs/api/API_CONTRACTS.md")
    .split(/^## Served operations\r?$/m)[1]
    ?.split(/^## /m, 1)[0]
  assert.ok(servedSection, "missing served operations section")
  const operationKey = (method, path) =>
    `${method} ${path.replace(/\{[^}]+\}/g, "{}")}`
  const served = new Set(
    [
      ...servedSection.matchAll(
        /\|\s*(GET|POST|PATCH|PUT|DELETE)\s*\|\s*`(\/api\/v1\/[^\x60]+)`/g
      ),
    ].map(([, method, path]) => operationKey(method, path))
  )
  for (const modulePath of built) {
    const path = `services/api/app/Modules/${modulePath}`
    const plan = json(`${path}/module-plan.json`)
    assert.equal(`${plan.domain}/${plan.module}`, modulePath)
    assert.deepEqual(
      [...plan.existingPhpFiles].sort(),
      files(path)
        .filter((file) => file.endsWith(".php"))
        .map((file) => file.slice(path.length + 1))
        .sort(),
      `${modulePath} PHP file inventory`
    )
    const moduleOperations = active.filter(
      (row) => `${row.domain}/${row.module}` === modulePath
    )
    const servedCount = moduleOperations.filter((row) =>
      served.has(operationKey(row.method, row.path))
    ).length
    const status =
      servedCount === 0
        ? "planned"
        : servedCount === moduleOperations.length
          ? "served"
          : "partial"
    assert.equal(plan.publicApiStatus, status, `${modulePath} route coverage`)
  }

  assert.equal(
    dirs("services/ai/app/features").filter((d) => d !== "__pycache__").length,
    8
  )
  assert.equal(dirs("packages").length, 6)
  assert.equal(dirs("services").length, 2)

  const documented = new Set(
    [
      ...read("docs/api/ROUTE_REGISTRY.md").matchAll(
        /\|\s*(GET|POST|PATCH|PUT|DELETE)\s*\|\s*`(\/api\/v1\/[^`]+)`/g
      ),
    ].map((m) => `${m[1]} ${m[2]}`)
  )
  assert.equal(active.length, 1055)
  assert.deepEqual(
    active
      .map((o) => `${o.method} ${o.path}`)
      .filter((operation) => !documented.has(operation)),
    []
  )

  const tables = [
    ...read("docs/database/DATABASE_SCHEMA.md").matchAll(/^#### `([^`]+)`/gm),
  ].map((m) => m[1])
  assert.equal(tables.length, 276)
  assert.deepEqual(
    tables.sort(),
    json("docs/database/data-dictionary.json")
      .map((t) => t.table)
      .sort()
  )
})

test("demo surfaces stay excluded", () => {
  assert.ok(!existsSync(join(root, "compose.demo.yaml")))
  assert.ok(
    !files("services/api/routes").some((p) =>
      read(p).includes("/demo/discovery")
    )
  )
  assert.ok(
    !read("services/api/database/seeders/DatabaseSeeder.php").includes(
      "@example.test"
    )
  )
})
