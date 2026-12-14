"use client"

import {
  ACCOUNT_LOGIN_PATH,
  ACCOUNT_REGISTER_PATH,
} from "@swastholink/api-client"
import { BrandLockup } from "@swastholink/ui/components/brand"
import { ButtonLink } from "@swastholink/ui/components/button"
import { Container } from "@swastholink/ui/components/container"
import { ThemeToggle } from "@swastholink/ui/components/theme-toggle"
import { findActiveHrefNavigationItem } from "@swastholink/ui/lib/navigation"
import { icons } from "@swastholink/ui/icons"
import { usePathname } from "next/navigation"
import Link from "next/link"
import { PublicSidebar } from "@/components/navigation/sidebar"
import { navigation } from "@/config/navigation"
import { routes } from "@/lib/routes"
import { siteConfig } from "@/config/site"

export function PublicHeader() {
  const pathname = usePathname()
  const activeItem = findActiveHrefNavigationItem(pathname, navigation.public)
  const SearchIcon = icons.search

  return (
    <header className="sticky top-0 z-30 border-b border-border/70 bg-background/90 shadow-sm backdrop-blur-xl">
      <Container
        size="xl"
        className="flex min-h-16 items-center justify-between gap-2 py-2 lg:min-h-[4.5rem] lg:gap-6"
      >
        <div className="flex min-w-0 items-center gap-2 lg:gap-8">
          <PublicSidebar />
          <Link
            href={routes.home}
            className="inline-flex min-w-0 items-center rounded-lg outline-none focus-visible:ring-3 focus-visible:ring-ring/50"
          >
            <BrandLockup
              brand={siteConfig.name}
              tagline="Healthcare, connected."
            />
          </Link>

          <nav
            aria-label="Main navigation"
            className="hidden items-center gap-1 lg:flex"
          >
            {navigation.public.map((item) => {
              const isActive = activeItem?.href === item.href

              return (
                <Link
                  key={item.href}
                  href={item.href}
                  aria-current={isActive ? "page" : undefined}
                  className={
                    isActive
                      ? "rounded-full bg-accent px-3 py-2 text-sm font-semibold text-accent-foreground transition-colors"
                      : "rounded-full px-3 py-2 text-sm font-medium text-muted-foreground transition-colors hover:bg-accent hover:text-accent-foreground"
                  }
                >
                  {item.title}
                </Link>
              )
            })}
          </nav>
        </div>

        <div className="flex shrink-0 items-center gap-2">
          <ButtonLink
            variant="outline"
            size="icon"
            className="sm:w-auto sm:px-3"
            href={routes.discovery.search}
            aria-label="Find care"
          >
            <SearchIcon aria-hidden="true" />
            <span className="hidden sm:inline">Find care</span>
          </ButtonLink>
          <span className="hidden lg:inline-flex">
            <ThemeToggle />
          </span>
          <ButtonLink
            variant="outline"
            size="sm"
            href={`${siteConfig.accountUrl}${ACCOUNT_LOGIN_PATH}`}
            rel="noopener noreferrer"
          >
            Log in
          </ButtonLink>
          <ButtonLink
            size="sm"
            href={`${siteConfig.accountUrl}${ACCOUNT_REGISTER_PATH}`}
            rel="noopener noreferrer"
            className="hidden xl:inline-flex"
          >
            Get started
          </ButtonLink>
        </div>
      </Container>
    </header>
  )
}
