"use client"

import { AppBar, AppSearch } from "@swastholink/ui/components/app-bar"
import { Avatar, AvatarFallback } from "@swastholink/ui/components/avatar"
import { BrandLockup } from "@swastholink/ui/components/brand"
import { ButtonLink } from "@swastholink/ui/components/button"
import { SidebarTrigger } from "@swastholink/ui/components/sidebar"
import { ThemeToggle } from "@swastholink/ui/components/theme-toggle"
import { icons } from "@swastholink/ui/icons"
import Link from "next/link"
import { useRouter } from "next/navigation"
import { navigation, type PortalUser } from "@/config/navigation"
import { routes } from "@/lib/routes"
import { siteConfig } from "@/config/site"

const searchGroups = [
  { label: "Care", items: navigation.main },
  { label: "Account", items: navigation.account },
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

export function PatientHeader({ user }: { user?: PortalUser }) {
  const router = useRouter()
  const HelpIcon = icons.help

  return (
    <AppBar
      leading={
        <>
          <SidebarTrigger />
          <Link
            href={routes.dashboard}
            className="flex min-w-0 items-center rounded-full px-2 outline-none focus-visible:outline-2 focus-visible:outline-ring focus-visible:outline-solid"
          >
            <BrandLockup
              brand={siteConfig.name}
              product="Patient Portal"
              markClassName="size-7"
              textClassName="max-md:[&>span:nth-child(2)]:hidden max-sm:hidden"
            />
          </Link>
        </>
      }
      search={
        <AppSearch
          groups={searchGroups}
          onNavigate={(href) => router.push(href)}
          placeholder="Search the portal"
          storageKey="sl-recent-portal"
        />
      }
      trailing={
        <>
          <ThemeToggle />
          <ButtonLink
            variant="ghost"
            size="icon"
            href={routes.support.index}
            aria-label="Help and support"
            className="max-sm:hidden"
          >
            <HelpIcon aria-hidden="true" />
          </ButtonLink>
          {user ? (
            <Avatar size="default" className="ml-1" title={user.name}>
              <AvatarFallback>{getInitials(user.name)}</AvatarFallback>
            </Avatar>
          ) : null}
        </>
      }
    />
  )
}
