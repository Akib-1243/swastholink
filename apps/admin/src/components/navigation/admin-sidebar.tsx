"use client"

import Link from "next/link"
import { usePathname } from "next/navigation"
import { icons, type IconName } from "@swastholink/ui/icons"
import { isHrefNavigationActive } from "@swastholink/ui/lib/navigation"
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
import type { NavigationItem } from "@/config/navigation"
import {
  adminNavigationFor,
  type AdminNavigation,
} from "@/config/navigation-access"

function pickFrom(
  items: readonly NavigationItem[],
  titles: readonly string[]
): NavigationItem[] {
  const byTitle = new Map(items.map((item) => [item.title, item]))
  return titles
    .map((title) => byTitle.get(title))
    .filter((item): item is NavigationItem => item !== undefined)
}

function firstOf(
  items: readonly NavigationItem[],
  label: string,
  icon: IconName
): NavigationItem | undefined {
  const first = items[0]
  if (!first) {
    return undefined
  }
  return { ...first, title: label, icon }
}

function buildClusters(
  navigation: AdminNavigation
): readonly (readonly NavigationItem[])[] {
  return [
    pickFrom(navigation.main, [
      "Dashboard",
      "Analytics",
      "Reports",
      "Notifications",
    ]),
    [
      ...pickFrom(navigation.security, ["Users"]),
      firstOf(navigation.organizations, "Organizations", "building"),
      firstOf(navigation.professionals, "Professionals", "stethoscope"),
      firstOf(navigation.providers, "Providers", "hospital"),
    ].filter((item): item is NavigationItem => item !== undefined),
    [
      firstOf(navigation.operations, "Operations", "activity"),
      firstOf(navigation.finance, "Finance", "wallet"),
      firstOf(navigation.support, "Support", "help"),
      firstOf(navigation.content, "Content", "file-text"),
    ].filter((item): item is NavigationItem => item !== undefined),
    [
      firstOf(navigation.governance, "Governance", "shield"),
      firstOf(navigation.integrations, "Integrations", "plug"),
      ...pickFrom(navigation.platform, ["Intelligence"]),
      firstOf(navigation.platform, "Platform", "server"),
      firstOf(navigation.security, "Security", "lock"),
      ...pickFrom(navigation.platform, ["Settings"]),
    ].filter((item): item is NavigationItem => item !== undefined),
  ]
}

export function AdminSidebar({
  capabilities,
}: {
  capabilities: readonly string[]
}) {
  const pathname = usePathname()
  const clusters = buildClusters(adminNavigationFor(capabilities))

  return (
    <Sidebar collapsible="icon" mobileTitle="Admin Console">
      <SidebarContent className="gap-4 py-2">
        {clusters.map((items, index) => (
          <SidebarGroup key={index}>
            <SidebarGroupContent>
              <SidebarMenu>
                {items.map((item) => {
                  const Icon = item.icon
                    ? icons[item.icon]
                    : icons["layout-dashboard"]
                  const active = isHrefNavigationActive(
                    pathname,
                    item.href,
                    item.match
                  )

                  return (
                    <SidebarMenuItem key={item.href}>
                      <SidebarMenuButton
                        isActive={active}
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
        ))}
      </SidebarContent>
      <SidebarFooter className="p-2">
        <SidebarMenu>
          <SidebarMenuItem>
            <AllToolsDialog capabilities={capabilities} />
          </SidebarMenuItem>
        </SidebarMenu>
      </SidebarFooter>
    </Sidebar>
  )
}
