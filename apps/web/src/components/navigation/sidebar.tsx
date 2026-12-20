"use client"

import { BrandLockup } from "@swastholink/ui/components/brand"
import { Button, ButtonLink } from "@swastholink/ui/components/button"
import {
  Sheet,
  SheetContent,
  SheetDescription,
  SheetHeader,
  SheetTitle,
} from "@swastholink/ui/components/sheet"
import { ThemeToggle } from "@swastholink/ui/components/theme-toggle"
import { findActiveHrefNavigationItem } from "@swastholink/ui/lib/navigation"
import Link from "next/link"
import { usePathname } from "next/navigation"
import { useState } from "react"
import { icons } from "@swastholink/ui/icons"
import {
  accountLoginUrl,
  accountOverviewUrl,
  accountRegisterUrl,
} from "@/components/marketing/account-links"
import { navigation } from "@/config/navigation"
import { useCurrentAccount, useSignOut } from "@/hooks/use-current-account"
import { routes } from "@/lib/routes"
import { siteConfig } from "@/config/site"

export function PublicSidebar() {
  const [open, setOpen] = useState(false)
  const pathname = usePathname()
  const activeItem = findActiveHrefNavigationItem(pathname, navigation.public)
  const MenuIcon = icons.menu
  const { data: account } = useCurrentAccount()
  const signOut = useSignOut()

  return (
    <Sheet open={open} onOpenChange={setOpen}>
      <Button
        variant="ghost"
        size="icon"
        className="lg:hidden"
        aria-label="Open navigation"
        aria-expanded={open}
        onClick={() => setOpen(true)}
      >
        <MenuIcon aria-hidden="true" />
      </Button>
      <SheetContent side="left">
        <SheetHeader>
          <SheetTitle
            render={
              <Link
                href={routes.home}
                className="inline-flex min-w-0 items-center rounded-lg outline-none focus-visible:ring-3 focus-visible:ring-ring/50"
                onClick={() => setOpen(false)}
              />
            }
          >
            <BrandLockup
              brand={siteConfig.name}
              tagline="Healthcare, connected."
              markClassName="size-7"
            />
          </SheetTitle>
          <SheetDescription>
            Find trusted care and healthcare services.
          </SheetDescription>
        </SheetHeader>
        <nav aria-label="Primary" className="grid gap-1 px-4">
          <Link
            href={routes.discovery.search}
            aria-current={
              pathname === routes.discovery.search ? "page" : undefined
            }
            className={
              pathname === routes.discovery.search
                ? "rounded-lg bg-accent px-3 py-2.5 text-sm font-semibold text-accent-foreground"
                : "rounded-lg px-3 py-2.5 text-sm font-medium text-primary hover:bg-accent"
            }
            onClick={() => setOpen(false)}
          >
            Find care
          </Link>
          {navigation.public.map((item) => {
            const isActive = activeItem?.href === item.href

            return (
              <Link
                key={item.href}
                href={item.href}
                aria-current={isActive ? "page" : undefined}
                className={
                  isActive
                    ? "rounded-lg bg-accent px-3 py-2.5 text-sm font-semibold text-accent-foreground"
                    : "rounded-lg px-3 py-2.5 text-sm text-foreground hover:bg-muted"
                }
                onClick={() => setOpen(false)}
              >
                {item.title}
              </Link>
            )
          })}
        </nav>
        <div className="mt-4 grid gap-2 px-4 pt-4">
          {account ? (
            <>
              <ButtonLink
                variant="outline"
                size="sm"
                href={accountOverviewUrl}
                onClick={() => setOpen(false)}
              >
                My account
              </ButtonLink>
              <Button
                loading={signOut.isPending}
                variant="destructive"
                size="sm"
                disabled={signOut.isPending}
                onClick={() => signOut.mutate()}
              >
                {signOut.isPending ? "Signing out..." : "Sign out"}
              </Button>
              {signOut.isError ? (
                <p role="alert" className="text-xs text-destructive">
                  Sign-out failed. Retry.
                </p>
              ) : null}
            </>
          ) : (
            <>
              <ButtonLink
                variant="outline"
                size="sm"
                href={accountLoginUrl}
                rel="noopener noreferrer"
                onClick={() => setOpen(false)}
              >
                Log in
              </ButtonLink>
              <ButtonLink
                size="sm"
                href={accountRegisterUrl}
                rel="noopener noreferrer"
                onClick={() => setOpen(false)}
              >
                Get started
              </ButtonLink>
            </>
          )}
        </div>
        <div className="mt-auto flex items-center justify-between border-t px-5 py-4">
          <span className="text-sm text-muted-foreground">Appearance</span>
          <ThemeToggle />
        </div>
      </SheetContent>
    </Sheet>
  )
}
