"use client"

import { Separator } from "@swastholink/ui/components/separator"
import { SidebarTrigger } from "@swastholink/ui/components/sidebar"
import { ThemeToggle } from "@swastholink/ui/components/theme-toggle"
import { icons } from "@swastholink/ui/icons"
import { usePathname } from "next/navigation"
import { findActiveHrefNavigationItem } from "@swastholink/ui/lib/navigation"
import { buildWorkspaceNavigation } from "@/config/navigation"
import { appConfig } from "@/config/app"

export function ProviderHeader({ workspaceId }: { workspaceId: string }) {
  const pathname = usePathname()
  const navigation = buildWorkspaceNavigation(workspaceId)
  const activeItem = findActiveHrefNavigationItem(pathname, [
    ...navigation.main,
    ...navigation.organization,
  ])
  const ChevronRightIcon = icons["chevron-right"]

  return (
    <header className="sticky top-0 z-20 flex h-12 shrink-0 items-center justify-between gap-2 border-b bg-background/95 px-4 backdrop-blur">
      <div className="flex min-w-0 items-center gap-2">
        <SidebarTrigger />
        <Separator
          orientation="vertical"
          className="h-4 data-vertical:self-center"
        />
        {activeItem ? (
          <nav
            aria-label="Breadcrumb"
            className="flex min-w-0 items-center gap-1.5 text-xs"
          >
            <span className="truncate text-muted-foreground">
              {appConfig.productName}
            </span>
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
            {appConfig.productName}
          </span>
        )}
      </div>
      <ThemeToggle />
    </header>
  )
}
