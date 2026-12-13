"use client"

import { Separator } from "@swastholink/ui/components/separator"
import { SidebarTrigger } from "@swastholink/ui/components/sidebar"
import { ThemeToggle } from "@swastholink/ui/components/theme-toggle"
import { usePathname } from "next/navigation"
import { findActiveHrefNavigationItem } from "@swastholink/ui/lib/navigation"
import { buildWorkspaceNavigation } from "@/components/navigation/navigation"
import { appConfig } from "@/config/app"

export function ProviderHeader({ workspaceId }: { workspaceId: string }) {
  const pathname = usePathname()
  const navigation = buildWorkspaceNavigation(workspaceId)
  const activeItem = findActiveHrefNavigationItem(pathname, [
    ...navigation.main,
    ...navigation.organization,
  ])

  return (
    <header className="sticky top-0 z-20 flex h-12 shrink-0 items-center justify-between gap-2 border-b bg-background/95 px-4 backdrop-blur">
      <div className="flex min-w-0 items-center gap-2">
        <SidebarTrigger />
        <Separator orientation="vertical" className="h-4" />
        <span className="truncate text-sm font-medium">
          {activeItem?.title ?? appConfig.name}
        </span>
      </div>
      <ThemeToggle />
    </header>
  )
}
