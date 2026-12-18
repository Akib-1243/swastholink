"use client"

import Link from "next/link"
import { usePathname } from "next/navigation"
import {
  RouteTabs as SharedRouteTabs,
  type RouteTab,
} from "@swastholink/ui/components/route-tabs"

export type { RouteTab }

/** Links between the pages of one section, shown as Material 3 tabs. */
export function RouteTabs({
  label,
  tabs,
}: {
  readonly label: string
  readonly tabs: readonly RouteTab[]
}) {
  const pathname = usePathname()
  return (
    <SharedRouteTabs
      label={label}
      tabs={tabs}
      pathname={pathname}
      LinkComponent={Link}
    />
  )
}
