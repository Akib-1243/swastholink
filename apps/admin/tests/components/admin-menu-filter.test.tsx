import type { ReactNode } from "react"
import { cleanup, render, screen } from "@testing-library/react"
import { afterEach, describe, expect, it, vi } from "vitest"
import { AdminSidebar } from "@/components/navigation/admin-sidebar"
import { adminNavigationFor } from "@/config/navigation-access"

vi.mock("next/navigation", () => ({ usePathname: () => "/dashboard" }))
vi.mock("next/link", () => ({
  default: ({ href, children }: { href: string; children?: ReactNode }) => (
    <a href={href}>{children}</a>
  ),
}))
vi.mock("@swastholink/ui/components/sidebar", () => {
  const Box = ({ children }: { children?: ReactNode }) => <div>{children}</div>
  return {
    Sidebar: Box,
    SidebarContent: Box,
    SidebarFooter: Box,
    SidebarGroup: Box,
    SidebarGroupContent: Box,
    SidebarMenu: Box,
    SidebarMenuItem: Box,
    SidebarMenuButton: ({ children }: { children?: ReactNode }) => (
      <button type="button">{children}</button>
    ),
  }
})
vi.mock("@swastholink/ui/components/all-tools-dialog", () => ({
  AllToolsDialog: ({
    groups,
  }: {
    groups: readonly { label: string; items: readonly { title: string }[] }[]
  }) => (
    <div data-testid="all-tools">
      {groups
        .map(
          (group) =>
            `${group.label}:${group.items.map((item) => item.title).join(",")}`
        )
        .join("|")}
    </div>
  ),
}))

const PLATFORM_ADMIN = [
  "ai.manage",
  "role.manage",
  "organization.lifecycle",
  "account.manage",
  "account.read",
  "catalog.manage",
  "retention.manage",
  "support.manage",
  "admin.enter",
  "verification.review",
  "verification.read.scoped",
  "audit.read.scoped",
  "operations.read",
]
const REVIEWER = [
  "admin.enter",
  "verification.review",
  "verification.read.scoped",
]

function titles(items: readonly { title: string }[]): string[] {
  return items.map((item) => item.title)
}

afterEach(cleanup)

describe("admin menu filter (gap G-23)", () => {
  it("hides every group the reviewer's capabilities do not name", () => {
    const reviewer = adminNavigationFor(REVIEWER)

    expect(titles(reviewer.main)).toEqual(["Dashboard", "Notifications"])
    expect(reviewer.organizations).toHaveLength(7)
    expect(reviewer.professionals).toHaveLength(6)
    expect(reviewer.providers).toHaveLength(6)
    expect(titles(reviewer.providers)).toContain("Listing review")
    expect(reviewer.governance).toEqual([])
    expect(reviewer.operations).toEqual([])
    expect(reviewer.finance).toEqual([])
    expect(reviewer.content).toEqual([])
    expect(reviewer.integrations).toEqual([])
    expect(reviewer.support).toEqual([])
    // The reviewer holds verification.read.scoped: only the user verification screen of Security shows.
    expect(titles(reviewer.security)).toEqual(["Overview", "User Verification"])
    expect(titles(reviewer.platform)).toEqual([
      "Overview",
      "Applications",
      "Configuration",
      "Features",
      "Maintenance",
      "System Health",
    ])
  })

  it("shows the whole console to the platform administrator", () => {
    const admin = adminNavigationFor(PLATFORM_ADMIN)

    expect(titles(admin.main)).toEqual([
      "Dashboard",
      "Analytics",
      "Reports",
      "Notifications",
    ])
    expect(titles(admin.governance)).toContain("Policies")
    expect(titles(admin.operations)).toContain("Appointments")
    expect(titles(admin.integrations)).toContain("Webhook Deliveries")
    expect(titles(admin.platform)).toContain("Intelligence")
    expect(titles(admin.security)).toContain("Roles")
    expect(admin.support).toHaveLength(5)
  })

  it("gives the audit reader only the audit screens of Security", () => {
    const reader = adminNavigationFor(["admin.enter", "audit.read.scoped"])

    expect(titles(reader.security)).toEqual([
      "Overview",
      "Audit Logs",
      "Login Activity",
      "Data Access",
      "Compliance",
    ])
    expect(titles(reader.main)).toEqual(["Dashboard", "Notifications"])
    expect(reader.organizations).toEqual([])
  })

  it("renders the sidebar and the all-tools dialog with only the allowed entries", () => {
    render(<AdminSidebar capabilities={REVIEWER} />)

    expect(screen.getByText("Dashboard")).toBeTruthy()
    expect(screen.getByText("Organizations")).toBeTruthy()
    expect(screen.queryByText("Governance")).toBeNull()
    expect(screen.queryByText("Finance")).toBeNull()
    expect(screen.queryByText("Operations")).toBeNull()
    expect(screen.queryByText("Users")).toBeNull()

    const allTools = screen.getByTestId("all-tools").textContent ?? ""
    expect(allTools).toContain(
      "Organizations:Overview,Pending,Verification,Verified,Rejected,Locations,Members"
    )
    expect(allTools).not.toContain("Policies")
    expect(allTools).not.toContain("Audit Logs")
  })
})
