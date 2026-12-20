"use client"

import { AppBar, AppSearch } from "@swastholink/ui/components/app-bar"
import { BrandLockup } from "@swastholink/ui/components/brand"
import { ButtonLink } from "@swastholink/ui/components/button"
import { SidebarTrigger } from "@swastholink/ui/components/sidebar"
import { ThemeToggle } from "@swastholink/ui/components/theme-toggle"
import { icons } from "@swastholink/ui/icons"
import Link from "next/link"
// This router starts the top loading bar on push and replace.
import { useRouter } from "nextjs-toploader/app"
import { SignOutButton } from "@/components/shared/sign-out-button"
import {
  adminNavigationFor,
  type AdminNavigation,
} from "@/config/navigation-access"
import { routes } from "@/lib/routes"
import { siteConfig } from "@/config/site"

function searchGroupsFor(navigation: AdminNavigation) {
  return [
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
}

export function AdminHeader({
  capabilities,
}: {
  capabilities: readonly string[]
}) {
  const router = useRouter()
  const searchGroups = searchGroupsFor(adminNavigationFor(capabilities))
  const HelpIcon = icons.help

  return (
    <AppBar
      leading={
        <>
          <SidebarTrigger />
          <Link
            href={routes.home}
            className="flex min-w-0 items-center rounded-full px-2 outline-none focus-visible:outline-2 focus-visible:outline-ring focus-visible:outline-solid"
          >
            <BrandLockup
              brand={siteConfig.name}
              product="Admin Console"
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
          placeholder="Search admin console"
          storageKey="sl-recent-admin"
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
          <SignOutButton iconOnly />
        </>
      }
    />
  )
}
