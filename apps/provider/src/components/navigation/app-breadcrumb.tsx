"use client"

import type { ReactNode } from "react"
import Link from "next/link"
import { usePathname } from "next/navigation"
import { RouteBackProvider } from "@swastholink/ui/components/route-breadcrumb"
import {
  buildWorkspaceNavigation,
  type NavigationItem,
} from "@/config/navigation"

export function AppBreadcrumb({
  workspaceId,
  children,
}: {
  readonly workspaceId: string
  readonly children: ReactNode
}) {
  const pathname = usePathname()
  const nav = buildWorkspaceNavigation(workspaceId)
  const labels: Record<string, string> = Object.fromEntries(
    ([
      ...nav.main,
      ...nav.operations,
      ...nav.organization,
    ] as readonly NavigationItem[]).map((item) => [item.href, item.title])
  )

  return (
    <RouteBackProvider
      pathname={pathname}
      basePath={`/w/${encodeURIComponent(workspaceId)}`}
      labels={labels}
      LinkComponent={Link}
    >
      {children}
    </RouteBackProvider>
  )
}
