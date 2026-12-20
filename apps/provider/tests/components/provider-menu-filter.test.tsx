import type { ReactNode } from "react"
import { cleanup, render, screen } from "@testing-library/react"
import { afterEach, describe, expect, it, vi } from "vitest"
import { ProviderSidebar } from "@/components/navigation/provider-sidebar"
import { buildWorkspaceNavigation } from "@/config/navigation"

vi.mock("next/navigation", () => ({
  usePathname: () => "/w/11111111-1111-4111-8111-111111111111/dashboard",
}))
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

const WORKSPACE = "11111111-1111-4111-8111-111111111111"
const OWNER = [
  "audit.read.workspace",
  "provider.enter",
  "workspace.read",
  "workspace.manage",
  "organization.manage",
  "membership.read.self",
  "membership.manage",
]
const MEMBER = ["provider.enter", "workspace.read", "membership.read.self"]

function titles(items: readonly { title: string }[]): string[] {
  return items.map((item) => item.title)
}

afterEach(cleanup)

describe("provider menu filter (gap G-23)", () => {
  it("hides the member, settings and governance entries a plain member may not use", () => {
    const nav = buildWorkspaceNavigation(WORKSPACE, MEMBER)

    expect(titles(nav.organization)).toEqual([
      "Workspace",
      "Locations",
      "Practice",
    ])
    expect(titles(nav.operations)).not.toContain("Governance")
    expect(titles(nav.main)).toContain("Dashboard")
  })

  it("shows the owner the members, governance and settings entries", () => {
    const nav = buildWorkspaceNavigation(WORKSPACE, OWNER)

    expect(titles(nav.organization)).toEqual([
      "Workspace",
      "Locations",
      "Members",
      "Practice",
      "Settings",
    ])
    expect(titles(nav.operations)).toContain("Governance")
  })

  it("renders the provider sidebar and all tools with only the allowed entries", () => {
    render(<ProviderSidebar workspaceId={WORKSPACE} capabilities={MEMBER} />)

    expect(screen.getByText("Dashboard")).toBeTruthy()
    expect(screen.getByText("Workspace")).toBeTruthy()
    expect(screen.queryByText("Members")).toBeNull()
    expect(screen.queryByText("Settings")).toBeNull()
    expect(screen.queryByText("Governance")).toBeNull()

    const allTools = screen.getByTestId("all-tools").textContent ?? ""
    expect(allTools).toContain("Organization:Workspace,Locations,Practice")
    expect(allTools).not.toContain("Settings")
    expect(allTools).not.toContain("Governance")
  })
})
