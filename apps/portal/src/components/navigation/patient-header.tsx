"use client"

import { Badge } from "@swastholink/ui/components/badge"
import { Button } from "@swastholink/ui/components/button"
import { Separator } from "@swastholink/ui/components/separator"
import { SidebarTrigger } from "@swastholink/ui/components/sidebar"
import { ThemeToggle } from "@swastholink/ui/components/theme-toggle"
import { ChevronRightIcon, ExternalLinkIcon } from "lucide-react"
import { usePathname } from "next/navigation"
import { navigation, type PortalUser } from "@/components/navigation/navigation"
import { siteConfig } from "@/config/site"

function isNavItemActive(pathname: string, href: string): boolean {
  return pathname === href || pathname.startsWith(`${href}/`)
}

export function PatientHeader({ user }: { user?: PortalUser }) {
  const pathname = usePathname()
  const activeItem = [...navigation.main, ...navigation.account].find((item) =>
    isNavItemActive(pathname, item.href)
  )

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
            <span className="truncate text-muted-foreground">Patient</span>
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
            {siteConfig.name}
          </span>
        )}
      </div>

      <div className="flex shrink-0 items-center gap-2">
        <ThemeToggle />
        {user ? (
          <Badge variant="secondary" className="capitalize">
            {user.role.replace("_", " ")}
          </Badge>
        ) : null}
        <Button
          variant="ghost"
          size="xs"
          nativeButton={false}
          render={<a href={siteConfig.accountUrl} rel="noopener noreferrer" />}
        >
          Account
          <ExternalLinkIcon className="size-3" aria-hidden="true" />
        </Button>
      </div>
    </header>
  )
}
