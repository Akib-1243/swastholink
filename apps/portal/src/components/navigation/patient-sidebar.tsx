"use client"

import { Avatar, AvatarFallback } from "@swastholink/ui/components/avatar"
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
import { SignOutButton } from "@/components/shared/sign-out-button"
import {
  navigation,
  type NavigationItem,
  type PortalUser,
} from "@/components/navigation/navigation"
import { routes } from "@/lib/routes"
import { siteConfig } from "@/config/site"

function getInitials(name: string): string {
  const parts = name.trim().split(/\s+/).filter(Boolean)
  const first = parts[0] ?? ""
  const second = parts[1] ?? ""
  if (first && second) {
    return `${first.charAt(0)}${second.charAt(0)}`.toUpperCase()
  }
  return first.slice(0, 2).toUpperCase() || "SL"
}

function NavGroup({
  label,
  items,
  pathname,
}: {
  label: string
  items: readonly NavigationItem[]
  pathname: string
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
            const active = isHrefNavigationActive(pathname, item.href)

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
  )
}

export function PatientSidebar({ user }: { user?: PortalUser }) {
  const pathname = usePathname()
  const contactLabel = user?.email ?? user?.phoneNumber ?? "Patient account"

  return (
    <Sidebar collapsible="icon">
      <SidebarHeader className="border-b border-sidebar-border px-3 py-3">
        <Link
          href={routes.dashboard}
          className="flex items-center gap-2.5 text-sm font-semibold tracking-tight"
        >
          <div className="flex size-7 shrink-0 items-center justify-center bg-primary text-xs font-bold text-primary-foreground">
            SL
          </div>
          <div className="min-w-0 truncate group-data-[collapsible=icon]:hidden">
            <p className="truncate leading-tight">{siteConfig.name}</p>
            <p className="truncate text-[11px] font-normal text-muted-foreground">
              Patient Portal
            </p>
          </div>
        </Link>
      </SidebarHeader>

      <SidebarContent>
        <NavGroup label="Care" items={navigation.main} pathname={pathname} />
        <NavGroup
          label="Account"
          items={navigation.account}
          pathname={pathname}
        />
      </SidebarContent>

      {user ? (
        <SidebarFooter className="border-t border-sidebar-border p-3">
          <div className="flex items-center gap-2.5 group-data-[collapsible=icon]:justify-center">
            <Avatar size="default">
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
