"use client"

import { Badge } from "@swastholink/ui/components/badge"
import { ButtonLink } from "@swastholink/ui/components/button"
import { Separator } from "@swastholink/ui/components/separator"
import { SidebarTrigger } from "@swastholink/ui/components/sidebar"
import { ThemeToggle } from "@swastholink/ui/components/theme-toggle"
import { icons } from "@swastholink/ui/icons"
import Link from "next/link"
import { usePathname } from "next/navigation"
import { findActiveHrefNavigationItem } from "@swastholink/ui/lib/navigation"
import {
  navigation,
  type AccountUser,
} from "@/config/navigation"
import { routes } from "@/lib/routes"
import { siteConfig } from "@/config/site"

export function AccountHeader({ user }: { user?: AccountUser }) {
  const pathname = usePathname()
  const activeItem = findActiveHrefNavigationItem(pathname, navigation.main)
  const ChevronRightIcon = icons["chevron-right"]
  const ExternalLinkIcon = icons["external-link"]

  return (
    <header className="sticky top-0 z-20 flex h-12 shrink-0 items-center justify-between gap-2 border-b bg-background/95 px-4 backdrop-blur supports-[backdrop-filter]:bg-background/80">
      <div className="flex min-w-0 items-center gap-2">
        <SidebarTrigger />
        <Separator orientation="vertical" className="h-4" />
        {activeItem ? (
          <nav
            aria-label="Breadcrumb"
            className="flex min-w-0 items-center gap-1.5 text-xs"
          >
            <Link
              href={routes.home}
              className="truncate text-muted-foreground underline-offset-4 hover:text-foreground hover:underline"
            >
              Account
            </Link>
            <ChevronRightIcon
              className="size-3.5 shrink-0 text-muted-foreground"
              aria-hidden="true"
            />
            <span className="truncate font-medium text-foreground">
              {activeItem.title}
            </span>
          </nav>
        ) : (
          <span className="truncate text-xs font-medium text-muted-foreground">
            Account
          </span>
        )}
      </div>
      <div className="flex shrink-0 items-center gap-2">
        {user?.hasPatientAccess ? (
          <ButtonLink
            variant="ghost"
            size="xs"
            href={`${siteConfig.portalUrl}/dashboard`}
            rel="noopener noreferrer"
          >
            <span>Patient App</span>
            <ExternalLinkIcon className="size-3" aria-hidden="true" />
          </ButtonLink>
        ) : null}
        {user ? (
          <Badge variant="secondary" className="capitalize">
            {user.role.replaceAll("_", " ")}
          </Badge>
        ) : null}
        <ThemeToggle />
      </div>
    </header>
  )
}
