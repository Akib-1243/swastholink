"use client"

import { Avatar, AvatarFallback } from "@swastholink/ui/components/avatar"
import {
  Sidebar,
  SidebarContent,
  SidebarFooter,
  SidebarGroup,
  SidebarGroupContent,
  SidebarGroupLabel,
  SidebarMenu,
  SidebarMenuButton,
  SidebarMenuItem,
} from "@swastholink/ui/components/sidebar"
import Link from "next/link"
import { usePathname } from "next/navigation"
import { icons } from "@swastholink/ui/icons"
import { isHrefNavigationActive } from "@swastholink/ui/lib/navigation"
import { SignOutButton } from "@/components/shared/sign-out-button"
import { routes } from "@/config/routes"
import {
  navigation,
  type NavigationItem,
  type PortalUser,
} from "@/config/navigation"

const allPortalItems: readonly NavigationItem[] = [
  ...navigation.main,
  ...navigation.account,
]

function pickByTitles(titles: readonly string[]): NavigationItem[] {
  const byTitle = new Map(allPortalItems.map((item) => [item.title, item]))
  return titles
    .map((title) => byTitle.get(title))
    .filter((item): item is NavigationItem => item !== undefined)
}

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
      <SidebarGroupLabel className="px-3 text-xs font-semibold tracking-wide text-sidebar-foreground/75">
        {label}
      </SidebarGroupLabel>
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
                  aria-current={active ? "page" : undefined}
                  size="lg"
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
}

export function PatientSidebar({ user }: { user?: PortalUser }) {
  const pathname = usePathname()
  const contactLabel = user?.email ?? user?.phoneNumber ?? "Patient account"
  const groups = navigation.sidebarGroups.map(({ label, items }) => ({
    label,
    items: pickByTitles(items),
  }))

  return (
    <Sidebar collapsible="icon" mobileTitle="Patient Portal">
      <SidebarContent
        role="navigation"
        aria-label="Patient portal"
        className="gap-2 py-4"
      >
        {groups.map(({ label, items }) => (
          <NavGroup key={label} label={label} items={items} pathname={pathname} />
        ))}
      </SidebarContent>

      <SidebarFooter className="gap-3 p-3">
        <Link
          href={routes.emergency.index}
          aria-label="Emergency help"
          className="flex items-center gap-3 rounded-xl border border-destructive/30 bg-destructive/10 px-3 py-2.5 text-destructive ui-feedback hover:bg-destructive/15 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-destructive group-data-[collapsible=icon]:justify-center group-data-[collapsible=icon]:px-0"
        >
          <icons.emergency className="size-5 shrink-0" aria-hidden="true" />
          <span className="min-w-0 group-data-[collapsible=icon]:hidden">
            <span className="block text-sm font-semibold">Emergency</span>
            <span className="block text-xs text-destructive/80">Get help now</span>
          </span>
        </Link>
      {user ? (
        <>
          <div className="flex items-center gap-2.5 group-data-[collapsible=icon]:justify-center">
            <Avatar size="default">
              <AvatarFallback>{getInitials(user.name)}</AvatarFallback>
            </Avatar>
            <div className="min-w-0 flex-1 group-data-[collapsible=icon]:hidden">
              <p className="truncate text-sm font-medium">{user.name}</p>
              <p className="truncate text-xs text-muted-foreground">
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
        </>
      ) : null}
      </SidebarFooter>
    </Sidebar>
  )
}
