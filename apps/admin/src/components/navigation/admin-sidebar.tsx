"use client"

import Link from "next/link"
import { usePathname } from "next/navigation"
import { BrandLockup } from "@swastholink/ui/components/brand"
import { icons } from "@swastholink/ui/icons"
import { isHrefNavigationActive } from "@swastholink/ui/lib/navigation"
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
import { navigation, type NavigationItem } from "@/config/navigation"
import { siteConfig } from "@/config/site"
import { routes } from "@/lib/routes"

const groups: readonly { label: string; items: readonly NavigationItem[] }[] = [
  { label: "Overview", items: navigation.main },
  { label: "Organizations", items: navigation.organizations },
  { label: "Professionals", items: navigation.professionals },
  { label: "Providers", items: navigation.providers },
  { label: "Governance", items: navigation.governance },
  { label: "Operations", items: navigation.operations },
  { label: "Finance", items: navigation.finance },
  { label: "Content", items: navigation.content },
  { label: "Integrations", items: navigation.integrations },
  { label: "Platform", items: navigation.platform },
  { label: "Support", items: navigation.support },
  { label: "Security", items: navigation.security },
]

export function AdminSidebar() {
  const pathname = usePathname()

  return (
    <Sidebar collapsible="icon">
      <SidebarHeader className="border-b border-sidebar-border px-3 py-3">
        <Link
          href={routes.home}
          className="flex items-center gap-2.5 text-sm font-semibold tracking-tight"
        >
          <BrandLockup
            brand={siteConfig.name}
            product="Admin Console"
            markClassName="size-7"
            textClassName="group-data-[collapsible=icon]:hidden"
          />
        </Link>
      </SidebarHeader>
      <SidebarContent>
        {groups.map((group) => (
          <SidebarGroup key={group.label}>
            <SidebarGroupLabel>{group.label}</SidebarGroupLabel>
            <SidebarGroupContent>
              <SidebarMenu>
                {group.items.map((item) => {
                  const Icon = item.icon
                    ? icons[item.icon]
                    : icons["layout-dashboard"]

                  return (
                    <SidebarMenuItem key={item.href}>
                      <SidebarMenuButton
                        isActive={isHrefNavigationActive(
                          pathname,
                          item.href,
                          item.match
                        )}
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
        ))}
      </SidebarContent>
    </Sidebar>
  )
}
