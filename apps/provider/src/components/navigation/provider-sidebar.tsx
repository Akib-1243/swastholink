"use client"

import Link from "next/link"
import { usePathname } from "next/navigation"
import { icons } from "@swastholink/ui/icons"
import { findActiveHrefNavigationItem } from "@swastholink/ui/lib/navigation"
import {
  Sidebar,
  SidebarContent,
  SidebarFooter,
  SidebarGroup,
  SidebarGroupContent,
  SidebarMenu,
  SidebarMenuButton,
  SidebarMenuItem,
} from "@swastholink/ui/components/sidebar"
import { AllToolsDialog } from "@/components/navigation/all-tools-dialog"
import {
  buildWorkspaceNavigation,
  type NavigationItem,
} from "@/config/navigation"

function pickByTitles(
  items: readonly NavigationItem[],
  titles: readonly string[]
): NavigationItem[] {
  const byTitle = new Map(items.map((item) => [item.title, item]))
  return titles
    .map((title) => byTitle.get(title))
    .filter((item): item is NavigationItem => item !== undefined)
}

export function ProviderSidebar({
  workspaceId,
  capabilities,
}: {
  workspaceId: string
  capabilities: readonly string[]
}) {
  const pathname = usePathname()
  const navigation = buildWorkspaceNavigation(workspaceId, capabilities)
  const allItems: readonly NavigationItem[] = [
    ...navigation.main,
    ...navigation.operations,
    ...navigation.organization,
  ]
  const activeItem = findActiveHrefNavigationItem(pathname, allItems)

  const clusters: readonly (readonly NavigationItem[])[] = [
    pickByTitles(allItems, [
      "Dashboard",
      "Appointments",
      "Patients",
      "Clinical",
      "Diagnostics",
      "Prescriptions",
      "Documents",
      "Telemedicine",
    ]),
    pickByTitles(allItems, [
      "Messages",
      "Care Programs",
      "Pharmacy",
      "Billing",
      "Finance",
      "Supply",
      "Response",
    ]),
    pickByTitles(allItems, [
      "Analytics",
      "Intelligence",
      "Integrations",
      "Workspace",
    ]),
  ]

  const utilityItems = pickByTitles(allItems, ["Settings"])

  const renderCluster = (
    items: readonly NavigationItem[],
    key: string,
    className?: string
  ) => (
    <SidebarGroup key={key} className={className}>
      <SidebarGroupContent>
        <SidebarMenu>
          {items.map((item) => {
            const Icon = item.icon
              ? icons[item.icon]
              : icons["layout-dashboard"]
            return (
              <SidebarMenuItem key={item.href}>
                <SidebarMenuButton
                  isActive={item === activeItem}
                  tooltip={item.title}
                  render={<Link href={item.href} />}
                >
                  <Icon className="shrink-0" aria-hidden="true" />
                  <span>{item.title}</span>
                </SidebarMenuButton>
              </SidebarMenuItem>
            )
          })}
        </SidebarMenu>
      </SidebarGroupContent>
    </SidebarGroup>
  )

  return (
    <Sidebar collapsible="icon" mobileTitle="Provider Workspace">
      <SidebarContent className="gap-4 py-2">
        {clusters.map((items, index) => renderCluster(items, String(index)))}
        {renderCluster(utilityItems, "utility", "mt-auto")}
      </SidebarContent>
      <SidebarFooter className="p-2">
        <SidebarMenu>
          <SidebarMenuItem>
            <AllToolsDialog workspaceId={workspaceId} capabilities={capabilities} />
          </SidebarMenuItem>
        </SidebarMenu>
      </SidebarFooter>
    </Sidebar>
  )
}
