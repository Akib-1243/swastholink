"use client"

import {
  Avatar,
  AvatarFallback,
  AvatarImage,
} from "@swastholink/ui/components/avatar"
import { BrandLockup } from "@swastholink/ui/components/brand"
import {
  Sidebar,
  SidebarContent,
  SidebarFooter,
  SidebarGroup,
  SidebarGroupContent,
  SidebarGroupLabel,
  SidebarHeader,
  SidebarMenu,
  SidebarMenuButton,
  SidebarMenuItem,
} from "@swastholink/ui/components/sidebar"
import Link from "next/link"
import { usePathname } from "next/navigation"
import { icons } from "@swastholink/ui/icons"
import { isHrefNavigationActive } from "@swastholink/ui/lib/navigation"
import { SignOutButton } from "@/components/shared"
import {
  navigation,
  type AccountUser,
  type NavigationItem,
} from "@/config/navigation"
import { routes } from "@/lib/routes"
import { siteConfig } from "@/config/site"

const groups: readonly { label: string; items: readonly NavigationItem[] }[] = [
  { label: "Account", items: navigation.main },
  { label: "Security", items: navigation.security },
]

function getInitials(name: string): string {
  const parts = name.trim().split(/\s+/).filter(Boolean)
  const first = parts[0] ?? ""
  const second = parts[1] ?? ""
  if (first && second) {
    return `${first.charAt(0)}${second.charAt(0)}`.toUpperCase()
  }
  return first.slice(0, 2).toUpperCase() || "SL"
}

export function AccountSidebar({ user }: { user?: AccountUser }) {
  const pathname = usePathname()
  const contactLabel = user?.email ?? "No email linked"

  return (
    <Sidebar collapsible="icon">
      <SidebarHeader className="border-b border-sidebar-border px-3 py-3">
        <Link
          href={routes.home}
          className="flex items-center gap-2.5 text-sm font-semibold tracking-tight"
        >
          <BrandLockup
            brand={siteConfig.name}
            product="Account"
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
                  const Icon = icons[item.icon]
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

      {user ? (
        <SidebarFooter className="border-t border-sidebar-border p-3">
          <div className="flex items-center gap-2.5 group-data-[collapsible=icon]:justify-center">
            <Avatar size="default">
              {user.image ? (
                <AvatarImage src={user.image} alt={user.name} />
              ) : null}
              <AvatarFallback>{getInitials(user.name)}</AvatarFallback>
            </Avatar>
            <div className="min-w-0 flex-1 group-data-[collapsible=icon]:hidden">
              <p className="truncate text-xs font-medium">{user.name}</p>
              <p className="truncate text-[11px] text-muted-foreground">
                {contactLabel}
              </p>
            </div>
          </div>
          <div className="group-data-[collapsible=icon]:hidden">
            <SignOutButton className="w-full" />
          </div>
          <div className="hidden justify-center group-data-[collapsible=icon]:flex">
            <SignOutButton iconOnly />
          </div>
        </SidebarFooter>
      ) : null}
    </Sidebar>
  )
}
