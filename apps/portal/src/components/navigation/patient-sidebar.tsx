"use client"

import { Avatar, AvatarFallback } from "@swastholink/ui/components/avatar"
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
import Link from "next/link"
import { usePathname } from "next/navigation"
import { icons } from "@swastholink/ui/icons"
import { isHrefNavigationActive } from "@swastholink/ui/lib/navigation"
import { SignOutButton } from "@/components/shared/sign-out-button"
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

const clusters: readonly (readonly NavigationItem[])[] = [
  pickByTitles([
    "Dashboard",
    "Providers",
    "Appointments",
    "Bookings",
    "Consultations",
  ]),
  pickByTitles([
    "Health",
    "Health Tracking",
    "My Records",
    "Documents",
    "Health Insights",
  ]),
  pickByTitles(["Messages", "Billing", "Family"]),
]

const utilityItems = pickByTitles(["Emergency", "Support", "Settings"])

function getInitials(name: string): string {
  const parts = name.trim().split(/\s+/).filter(Boolean)
  const first = parts[0] ?? ""
  const second = parts[1] ?? ""
  if (first && second) {
    return `${first.charAt(0)}${second.charAt(0)}`.toUpperCase()
  }
  return first.slice(0, 2).toUpperCase() || "SL"
}

function NavCluster({
  items,
  pathname,
  className,
}: {
  items: readonly NavigationItem[]
  pathname: string
  className?: string
}) {
  return (
    <SidebarGroup className={className}>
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
  )
}

export function PatientSidebar({ user }: { user?: PortalUser }) {
  const pathname = usePathname()
  const contactLabel = user?.email ?? user?.phoneNumber ?? "Patient account"

  return (
    <Sidebar
      className="[--sidebar:var(--background)] group-data-[side=left]:border-r-0"
      collapsible="icon"
      mobileTitle="Patient Portal"
    >
      <SidebarContent className="gap-4 py-2">
        {clusters.map((items, index) => (
          <NavCluster key={index} items={items} pathname={pathname} />
        ))}
        <NavCluster
          items={utilityItems}
          pathname={pathname}
          className="mt-auto"
        />
      </SidebarContent>

      {user ? (
        <SidebarFooter className="p-3">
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
        </SidebarFooter>
      ) : null}
    </Sidebar>
  )
}
