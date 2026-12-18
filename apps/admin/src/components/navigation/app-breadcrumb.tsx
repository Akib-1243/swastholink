"use client"

import type { ReactNode } from "react"
import Link from "next/link"
import { usePathname } from "next/navigation"
import { RouteBackProvider } from "@swastholink/ui/components/route-breadcrumb"
import { navigation, type NavigationItem } from "@/config/navigation"

const labels: Record<string, string> = {
  ...Object.fromEntries(
    (Object.values(navigation).flat() as readonly NavigationItem[]).map(
      (item) => [item.href, item.title]
    )
  ),
  "/organizations": "Organizations",
  "/professionals": "Professionals",
  "/providers": "Providers",
  "/governance": "Governance",
  "/operations": "Operations",
  "/finance": "Finance",
  "/content": "Content",
  "/integrations": "Integrations",
  "/platform": "Platform",
  "/support": "Support",
  "/security": "Security",
}

export function AppBreadcrumb({ children }: { readonly children: ReactNode }) {
  const pathname = usePathname()
  return (
    <RouteBackProvider pathname={pathname} labels={labels} LinkComponent={Link}>
      {children}
    </RouteBackProvider>
  )
}
