import { test } from "node:test"
import assert from "node:assert/strict"
import { readdirSync, readFileSync } from "node:fs"
import { join, relative } from "node:path"
import { fileURLToPath } from "node:url"

const root = fileURLToPath(new URL("../../", import.meta.url))
const apps = ["web", "account", "portal", "provider", "admin"]

const sources = apps.flatMap((app) =>
  readdirSync(join(root, "apps", app, "src"), {
    recursive: true,
    withFileTypes: true,
  })
    .filter((entry) => entry.isFile() && /\.tsx?$/.test(entry.name))
    .map((entry) => {
      const path = join(entry.parentPath, entry.name)
      return {
        path: relative(root, path).replaceAll("\\", "/"),
        code: readFileSync(path, "utf8"),
      }
    })
)

/** Paths of the files that break a rule; the expected result is an empty list. */
const breaking = (rule) => sources.filter(rule).map(({ path }) => path)

test("only api/ and lib/ use the API client", () => {
  const usesClient =
    /import\s+(?!type\b)[^;"']*from\s+["']@\/lib\/api\/(client|server)["']/
  assert.deepEqual(
    breaking(
      ({ path, code }) =>
        !/\/src\/(lib|features\/[^/]+\/api)\//.test(path) &&
        usesClient.test(code)
    ),
    []
  )
})

test("features are imported only through their index", () => {
  assert.deepEqual(
    breaking(({ code }) => /["']@\/features\/[^/"']+\//.test(code)),
    []
  )
})

test("pages stay server components", () => {
  assert.deepEqual(
    breaking(
      ({ path, code }) =>
        path.endsWith("/page.tsx") && /^\s*["']use client["']/.test(code)
    ),
    []
  )
})
