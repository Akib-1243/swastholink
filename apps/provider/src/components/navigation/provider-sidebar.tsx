"use client"

import Link from "next/link"
import { usePathname } from "next/navigation"
import { BrandLockup } from "@swastholink/ui/components/brand"
import { icons } from "@swastholink/ui/icons"
import { findActiveHrefNavigationItem } from "@swastholink/ui/lib/navigation"
import {
  Sidebar,
  SidebarContent,
  SidebarGroup,
  SidebarGroupContent,
  SidebarGroupLabel,
  SidebarHeader,
  SidebarMenu,
  SidebarMenuButton,
  SidebarMenuItem,
} from "@swastholink/ui/components/sidebar"
import {
  buildWorkspaceNavigation,
  type NavigationItem,
} from "@/config/navigation"
import { siteConfig } from "@/config/site"
import { routes } from "@/lib/routes"

function NavigationGroup({
  label,
  items,
  activeItem,
}: {
  label: string
  items: readonly NavigationItem[]
  activeItem: NavigationItem | undefined
}) {
  return (
    <SidebarGroup>
      <SidebarGroupLabel>{label}</SidebarGroupLabel>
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
                  <Icon className="size-4 shrink-0" aria-hidden="true" />
                  <span>{item.title}</span>
                </SidebarMenuButton>
              </SidebarMenuItem>
            )
          })}
        </SidebarMenu>
      </SidebarGroupContent>
    </SidebarGroup>
  )
}

export function ProviderSidebar({ workspaceId }: { workspaceId: string }) {
  const pathname = usePathname()
  const navigation = buildWorkspaceNavigation(workspaceId)
  const activeItem = findActiveHrefNavigationItem(pathname, [
    ...navigation.main,
    ...navigation.operations,
    ...navigation.organization,
  ])

  return (
    <Sidebar collapsible="icon">
      <SidebarHeader className="border-b border-sidebar-border px-3 py-3">
        <Link
          href={routes.workspaceScoped.dashboard(workspaceId)}
          className="flex items-center gap-2.5 text-sm font-semibold tracking-tight"
        >
          <BrandLockup
            brand={siteConfig.name}
            product="Provider Workspace"
            markClassName="size-7"
            textClassName="group-data-[collapsible=icon]:hidden"
          />
        </Link>
      </SidebarHeader>
      <SidebarContent>
        <NavigationGroup
          label="Care"
          items={navigation.main}
          activeItem={activeItem}
        />
        <NavigationGroup
          label="Operations"
          items={navigation.operations}
          activeItem={activeItem}
        />
        <NavigationGroup
          label="Organization"
          items={navigation.organization}
          activeItem={activeItem}
        />
      </SidebarContent>
    </Sidebar>
  )
}
