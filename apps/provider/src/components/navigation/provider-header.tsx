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
import { buildWorkspaceNavigation } from "@/config/navigation"
import { routes } from "@/lib/routes"
import { siteConfig } from "@/config/site"

export function ProviderHeader({
  workspaceId,
  capabilities,
}: {
  workspaceId: string
  capabilities: readonly string[]
}) {
  const router = useRouter()
  const HelpIcon = icons.help
  const navigation = buildWorkspaceNavigation(workspaceId, capabilities)
  const searchGroups = [
    { label: "Care", items: navigation.main },
    { label: "Operations", items: navigation.operations },
    { label: "Organization", items: navigation.organization },
  ]

  return (
    <AppBar
      leading={
        <>
          <SidebarTrigger />
          <Link
            href={routes.workspaceScoped.dashboard(workspaceId)}
            className="flex min-w-0 items-center rounded-full px-2 outline-none focus-visible:outline-2 focus-visible:outline-ring focus-visible:outline-solid"
          >
            <BrandLockup
              brand={siteConfig.name}
              product="Provider Workspace"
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
          placeholder="Search provider workspace"
          storageKey="sl-recent-provider"
        />
      }
      trailing={
        <>
          <ThemeToggle />
          <ButtonLink
            variant="ghost"
            size="icon"
            href={`mailto:${siteConfig.supportEmail}`}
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
