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
    breaking(
      ({ path, code }) =>
        /["']@\/features\/[^/"']+\//.test(code) ||
        // "../../" from a feature's own folder leads into another feature.
        (/\/src\/features\/[^/]+\/[^/]+\/[^/]+$/.test(path) &&
          /["']\.\.\/\.\.\//.test(code))
    ),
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

test("feature files sit in a known folder and carry its name", () => {
  const folders = {
    api: /^[a-z0-9-]+\.ts$/,
    components: /^[a-z0-9-]+\.tsx$/,
    hooks: /^use-[a-z0-9-]+\.ts$/,
    schemas: /^[a-z0-9-]+\.ts$/,
    types: /^[a-z0-9-]+\.ts$/,
    utils: /^[a-z0-9-]+\.ts$/,
  }
  assert.deepEqual(
    breaking(({ path }) => {
      const file = path.match(/\/src\/features\/[^/]+\/(.+)$/)?.[1]
      if (!file || file === "index.ts") return false
      const [folder, ...name] = file.split("/")
      return !folders[folder]?.test(name.join("/"))
    }),
    []
  )
})

test("a feature's index never exposes its api/ or schemas/", () => {
  assert.deepEqual(
    breaking(
      ({ path, code }) =>
        /\/src\/features\/[^/]+\/index\.ts$/.test(path) &&
        /["']\.\/(api|schemas)\//.test(code)
    ),
    []
  )
})

test("api/ holds requests only, without React", () => {
  assert.deepEqual(
    breaking(
      ({ path, code }) =>
        /\/src\/features\/[^/]+\/api\//.test(path) &&
        /from\s+["'](react|@tanstack\/react-query|\.\.\/(components|hooks)\/[^"']+)["']/.test(
          code
        )
    ),
    []
  )
})

test("components use hooks, never api/", () => {
  const serverOnly = new Set(
    breaking(({ code }) => /^import ["']server-only["']/m.test(code))
  )
  assert.deepEqual(
    breaking(({ path, code }) => {
      const feature = path.match(/^(.*\/features\/[^/]+)\/components\//)?.[1]
      if (!feature) return false
      return [...code.matchAll(/["']\.\.\/api\/([^"']+)["']/g)].some(
        // A server component has no hooks; it reads through a server-only file.
        ([, file]) => !serverOnly.has(`${feature}/api/${file}.ts`)
      )
    }),
    []
  )
})

test("schemas are written with Zod", () => {
  assert.deepEqual(
    breaking(
      ({ path, code }) =>
        /\/src\/features\/[^/]+\/schemas\//.test(path) &&
        !/from\s+["']zod["']/.test(code)
    ),
    []
  )
})

test("cards and rows show data and never request it", () => {
  assert.deepEqual(
    breaking(
      ({ path, code }) =>
        /-(card|row)\.tsx$/.test(path) && /["']\.\.\/api\//.test(code)
    ),
    []
  )
})

const colours =
  "slate|gray|zinc|neutral|stone|red|orange|amber|yellow|lime|green|emerald|teal|cyan|sky|blue|indigo|violet|purple|fuchsia|pink|rose"
const fixedColour = new RegExp(
  `\\b(bg|text|border|ring|from|via|to|fill|stroke|divide)-((${colours})-\\d+|(white|black)\\b|\\[#)`
)
const rawControl = /<(button|input|select|textarea)[\s>]/
const vagueName =
  /\/src\/features\/.*\/([a-z0-9-]+-)?(parts|subpages|page|common|helpers|data)\.tsx?$/

// global-error.tsx replaces the whole document, so it cannot use packages/ui.
const breaksDesign = ({ path, code }) =>
  !path.endsWith("/global-error.tsx") &&
  (fixedColour.test(code) || rawControl.test(code) || vagueName.test(path))

test("screens use theme colours, packages/ui controls and clear names", () => {
  assert.deepEqual(breaking(breaksDesign), [])
})

test("only a shell or a state page adds <main>", () => {
  assert.deepEqual(
    breaking(
      ({ path, code }) =>
        /<main[\s>]/.test(code) &&
        !/\/src\/(components\/layout\/[a-z-]+|app\/(error|global-error|not-found|loading))\.tsx$/.test(
          path
        )
    ),
    []
  )
})
