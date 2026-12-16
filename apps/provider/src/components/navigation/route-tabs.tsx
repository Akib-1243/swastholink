"use client"

import { isHrefNavigationActive } from "@swastholink/ui/lib/navigation"
import { cn } from "@swastholink/ui/lib/utils"
import Link from "next/link"
import { usePathname } from "next/navigation"

export interface RouteTab {
  readonly label: string
  readonly href: string
  /** "exact" for a tab whose path begins the paths of the others. */
  readonly match?: "exact"
}

/** Links between the pages of one section, shown as tabs. */
export function RouteTabs({
  label,
  tabs,
}: {
  readonly label: string
  readonly tabs: readonly RouteTab[]
}) {
  const pathname = usePathname()

  return (
    <nav
      aria-label={label}
      className="[scrollbar-width:none] overflow-x-auto border-b"
    >
      <ul className="flex gap-1">
        {tabs.map((tab) => {
          const active = isHrefNavigationActive(pathname, tab.href, tab.match)
          return (
            <li key={tab.href}>
              <Link
                href={tab.href}
                aria-current={active ? "page" : undefined}
                className={cn(
                  "block border-b-2 px-3 py-2.5 text-sm font-medium whitespace-nowrap focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-ring",
                  active
                    ? "border-primary text-foreground"
                    : "border-transparent text-muted-foreground hover:text-foreground"
                )}
              >
                {tab.label}
              </Link>
            </li>
          )
        })}
      </ul>
    </nav>
  )
}
