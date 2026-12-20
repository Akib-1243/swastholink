import { join } from "node:path"
import { describe, expect, it } from "vitest"
import { findActiveHrefNavigationItem } from "@swastholink/ui/lib/navigation"
import { buildWorkspaceNavigation } from "@/config/navigation"
import { routes } from "@/lib/routes"
import {
  matches,
  navigationHrefs,
  realRoutes,
} from "../../../../tests/shared/config-test-helpers"

const APP_DIR = join(process.cwd())

describe("provider navigation configuration", () => {
  it("routes the workspace root into the workspace dashboard", () => {
    expect(routes.workspace("ws_1") + "/dashboard").toBe(
      routes.workspaceScoped.dashboard("ws_1")
    )
  })

  it("declares only navigation entries that resolve to a page", () => {
    const real = realRoutes(APP_DIR)
    const broken = navigationHrefs(
      buildWorkspaceNavigation("ws_1", [
        "audit.read.workspace",
        "provider.enter",
        "workspace.read",
        "workspace.manage",
        "organization.manage",
        "membership.read.self",
        "membership.manage",
      ])
    ).filter((href) => !real.some((page) => matches(href, page)))

    expect(broken).toEqual([])
  })

  it("scopes every workspace route under the workspace path", () => {
    expect(routes.workspace("ws_1")).toBe("/w/ws_1")
    expect(routes.workspaceScoped.dashboard("ws_1")).toBe("/w/ws_1/dashboard")
  })
})

it("exposes approved v1.2 section entries", () => {
  const hrefs = navigationHrefs(
    buildWorkspaceNavigation("ws_1", [
      "audit.read.workspace",
      "provider.enter",
      "workspace.read",
      "workspace.manage",
      "organization.manage",
      "membership.read.self",
      "membership.manage",
    ])
  )
  expect(hrefs).toContain(routes.workspaceScoped.patients.index("ws_1"))
  expect(hrefs).toContain(routes.workspaceScoped.appointments.index("ws_1"))
  expect(hrefs).toContain(routes.workspaceScoped.clinical.index("ws_1"))
  expect(hrefs).toContain(routes.workspaceScoped.diagnostics.index("ws_1"))
})

it.each([
  ["workspace", "Workspace"],
  ["workspace/profile", "Workspace"],
  ["workspace/locations", "Locations"],
  ["practice/schedule", "Practice"],
  ["practice/credentials", "Practice"],
])("marks one entry active on %s", (path, title) => {
  const { main, organization } = buildWorkspaceNavigation("ws_1", [
    "audit.read.workspace",
    "provider.enter",
    "workspace.read",
    "workspace.manage",
    "organization.manage",
    "membership.read.self",
    "membership.manage",
  ])
  const active = findActiveHrefNavigationItem(`/w/ws_1/${path}`, [
    ...main,
    ...organization,
  ])
  expect(active?.title).toBe(title)
})
