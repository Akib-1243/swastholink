"use client"

import type { ReactNode } from "react"
import Link from "next/link"
import { usePathname } from "next/navigation"
import { RouteBackProvider } from "@swastholink/ui/components/route-breadcrumb"
import { navigation, type NavigationItem } from "@/config/navigation"
import { routes } from "@/config/routes"

const labels: Record<string, string> = Object.fromEntries(
  ([...navigation.main, ...navigation.security] as readonly NavigationItem[]).map(
    (item) => [item.href, item.title]
  )
)

const parentMap: Record<string, string> = {
  [routes.account.identity]: routes.account.profile,
  [routes.account.verification]: routes.account.profile,
  [routes.account.participation]: routes.account.organizations,
  [routes.account.memberships]: routes.account.organizations,
  [routes.account.invitations]: routes.account.organizations,
  [routes.account.access]: routes.account.organizations,
  [routes.account.connectedApps]: routes.account.organizations,
}

export function AppBreadcrumb({ children }: { readonly children: ReactNode }) {
  const pathname = usePathname()
  return (
    <RouteBackProvider
      pathname={pathname}
      labels={labels}
      parentMap={parentMap}
      LinkComponent={Link}
    >
      {children}
    </RouteBackProvider>
  )
}
