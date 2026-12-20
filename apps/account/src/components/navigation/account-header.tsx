"use client"

import { AppBar, AppSearch } from "@swastholink/ui/components/app-bar"
import {
  Avatar,
  AvatarFallback,
  AvatarImage,
} from "@swastholink/ui/components/avatar"
import { BrandLockup } from "@swastholink/ui/components/brand"
import { ButtonLink } from "@swastholink/ui/components/button"
import { SidebarTrigger } from "@swastholink/ui/components/sidebar"
import { ThemeToggle } from "@swastholink/ui/components/theme-toggle"
import { icons } from "@swastholink/ui/icons"
import Link from "next/link"
// This router starts the top loading bar on push and replace.
import { useRouter } from "nextjs-toploader/app"
import { navigation, type AccountUser } from "@/config/navigation"
import { routes } from "@/lib/routes"
import { siteConfig } from "@/config/site"

const searchGroups = [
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

export function AccountHeader({ user }: { user?: AccountUser }) {
  const router = useRouter()
  const HelpIcon = icons.help

  return (
    <AppBar
      className="border-b-0"
      leading={
        <>
          <SidebarTrigger />
          <Link
            href={routes.home}
            className="flex min-w-0 items-center rounded-full px-2 outline-none focus-visible:outline-2 focus-visible:outline-ring focus-visible:outline-solid"
          >
            <BrandLockup
              brand={siteConfig.name}
              product="Account"
              markClassName="size-7"
              textClassName="max-sm:hidden"
            />
          </Link>
        </>
      }
      search={
        <AppSearch
          groups={searchGroups}
          onNavigate={(href) => router.push(href)}
          placeholder="Search your account"
          storageKey="sl-recent-account"
        />
      }
      trailing={
        <>
          <ThemeToggle />
          <ButtonLink
            variant="ghost"
            size="icon"
            href={`mailto:${siteConfig.supportEmail}`}
            aria-label="Help"
            className="max-sm:hidden"
          >
            <HelpIcon aria-hidden="true" />
          </ButtonLink>
          {user ? (
            <Avatar size="default" className="ml-1" title={user.name}>
              {user.image ? (
                <AvatarImage src={user.image} alt={user.name} />
              ) : null}
              <AvatarFallback>{getInitials(user.name)}</AvatarFallback>
            </Avatar>
          ) : null}
        </>
      }
    />
  )
}
