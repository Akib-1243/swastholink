import { join } from "node:path"
import { describe, expect, it } from "vitest"
import { navigation } from "@/components/navigation/navigation"
import { routes } from "@/lib/routes"
import {
  matches,
  navigationHrefs,
  realRoutes,
} from "../../../web/tests/unit/config-test-helpers"

const APP_DIR = join(process.cwd())

describe("admin navigation configuration", () => {
  it("declares only navigation entries that resolve to a page", () => {
    const real = realRoutes(APP_DIR)
    const broken = navigationHrefs(navigation).filter(
      (href) => !real.some((page) => matches(href, page))
    )

    expect(broken).toEqual([])
  })

  it("exposes the routes used by the admin console", () => {
    expect(routes.dashboard).toBe("/dashboard")
    expect(routes.security.auditLogs).toBe("/security/audit-logs")
  })
})
