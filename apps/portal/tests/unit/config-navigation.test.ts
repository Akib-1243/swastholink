import { join } from "node:path"
import { describe, expect, it } from "vitest"
import { navigation } from "@/config/navigation"
import { routes } from "@/lib/routes"
import {
  matches,
  navigationHrefs,
  realRoutes,
} from "../../../../tests/shared/config-test-helpers"

const APP_DIR = join(process.cwd())

describe("portal navigation configuration", () => {
  it("declares only navigation entries that resolve to a page", () => {
    const real = realRoutes(APP_DIR)
    const broken = navigationHrefs(navigation).filter(
      (href) => !real.some((page) => matches(href, page))
    )

    expect(broken).toEqual([])
  })

  it("exposes the routes used by the portal chrome", () => {
    expect(routes.dashboard).toBe("/dashboard")
    expect(routes.health.overview).toBe("/health/overview")
  })

  it("keeps every current sidebar destination in exactly one labeled group", () => {
    const grouped = navigation.sidebarGroups.flatMap((group) => group.items)
    const currentSidebarItems = [
      "Dashboard",
      "Appointments",
      "Bookings",
      "Consultations",
      "Health",
      "Health Tracking",
      "My Records",
      "Documents",
      "Health Insights",
      "Providers",
      "Family",
      "Messages",
      "Billing",
      "Payments",
      "Lab Reports",
      "Prescriptions",
      "Medications",
      "Vitals",
      "Healthcare",
      "Privacy & Consent",
      "Access Grants",
      "Notifications",
      "Support",
      "Settings",
    ]

    expect(new Set(grouped).size).toBe(grouped.length)
    expect([...grouped].sort()).toEqual(currentSidebarItems.sort())
  })

  it("keeps Emergency reachable from the chrome outside the groups", () => {
    expect(
      navigation.main.some((item) => item.href === routes.emergency.index)
    ).toBe(true)
  })
})

it("exposes approved v1.2 section entries", () => {
  const hrefs = navigationHrefs(navigation)
  expect(hrefs).toContain(routes.health.index)
  expect(hrefs).toContain(routes.consultations.index)
  expect(hrefs).toContain(routes.appointments.index)
  expect(hrefs).toContain(routes.providers.index)
  expect(hrefs).toContain(routes.healthcare.index)
})
