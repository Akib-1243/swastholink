import { join } from "node:path"
import { describe, expect, it } from "vitest"
import {
  declaredPaths,
  findRepoRoot,
  matches,
  navigationHrefs,
  realRoutes,
} from "../../../../tests/shared/config-test-helpers"

const REPO = findRepoRoot()
const APPS = ["web", "account", "portal", "provider", "admin"] as const

describe("application route configuration", () => {
  for (const app of APPS) {
    it(`${app} declares only routes that resolve to a page`, async () => {
      const appDir = join(REPO, "apps", app)
      const real = realRoutes(appDir)
      const { routes } = await import(
        join(appDir, "src", "lib", "routes", "index.ts")
      )

      const broken = declaredPaths(routes).filter(
        (declared) => !real.some((page) => matches(declared, page))
      )

      expect(broken).toEqual([])
    })

    it(`${app} covers every page served by the App Router`, async () => {
      const appDir = join(REPO, "apps", app)
      const real = realRoutes(appDir)
      const { routes } = await import(
        join(appDir, "src", "lib", "routes", "index.ts")
      )

      const candidates = declaredPaths(routes)

      const uncovered = real.filter((page) => {
        if (page === "/") return false
        const staticPrefix = page.replace(
          /\/\[([^\]]+)\](\/\[([^\]]+)\])?$/,
          ""
        )
        return !candidates.some(
          (candidate) =>
            candidate === page ||
            (page.includes("[") &&
              staticPrefix &&
              page.startsWith(staticPrefix))
        )
      })

      expect(uncovered).toEqual([])
    })
  }
})

describe("application navigation configuration", () => {
  // Navigation modules import `@/lib/routes`, so each app resolves the
  // alias against its own source tree and is verified by its own test suite.
  for (const app of ["web", "provider"] as const) {
    it(`${app} navigation entries resolve to a page`, async () => {
      const appDir = join(REPO, "apps", app)
      const real = realRoutes(appDir)
      const navigationConfig = await import(
        join(appDir, "src", "config", "navigation.ts")
      )

      const broken = navigationHrefs(navigationConfig.navigation).filter(
        (href) => !real.some((page) => matches(href, page))
      )

      expect(broken).toEqual([])
    })
  }
})
