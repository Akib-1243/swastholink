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

test("exact revised frontend file inventory and application counts", () => {
  const doc = read("docs/api/MVP_ROUTES.md").split("## 3.")[0]
  const expected = [
    ...new Set(
      [...doc.matchAll(/`(apps\/[^`]+\/page\.tsx)`/g)].map((m) => m[1])
    ),
  ].sort()
  const actual = files("apps")
    .filter((p) => /\/src\/app\/.*page\.tsx$/.test(p))
    .sort()
  assert.equal(expected.length, 190)
  assert.deepEqual(actual, expected)
  for (const [app, count] of Object.entries({
    web: 23,
    account: 20,
    portal: 53,
    provider: 59,
    admin: 35,
  }))
    assert.equal(
      actual.filter((p) => p.startsWith(`apps/${app}/`)).length,
      count
    )
})

test("approved business inventory and excluded demo surfaces", () => {
  const dirs = (p) =>
    readdirSync(join(root, p), { withFileTypes: true })
      .filter((e) => e.isDirectory())
      .map((e) => e.name)
  const domains = dirs("services/api/app/Modules")
  assert.equal(domains.length, 13)
  assert.equal(
    domains.reduce(
      (sum, d) => sum + dirs(`services/api/app/Modules/${d}`).length,
      0
    ),
    47
  )
  assert.equal(
    dirs("services/ai/app/features").filter((d) => d !== "__pycache__").length,
    8
  )
  assert.equal(dirs("packages").length, 6)
  assert.equal(dirs("services").length, 2)
  assert.equal(
    [...read("docs/database/MVP_SCHEMA.md").matchAll(/^#### `([^`]+)`/gm)]
      .length,
    62
  )
  const routeDocs = read("docs/api/MVP_ROUTES.md")
    .split("## 4. Proposed Laravel")[1]
    .split("## 5.")[0]
  assert.equal(
    [
      ...routeDocs.matchAll(
        /\|\s*(GET|POST|PATCH|PUT|DELETE)\s*\|\s*`(\/api\/v1\/[^`]+)`/g
      ),
    ].length,
    190
  )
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
