"use client"

import Link from "next/link"
import { usePathname } from "next/navigation"
import { BottomNav, BottomNavItem } from "@swastholink/ui/components/bottom-nav"
import { icons } from "@swastholink/ui/icons"
import { isHrefNavigationActive } from "@swastholink/ui/lib/navigation"
import { navigation, type NavigationItem } from "@/config/navigation"

const mobileItems: readonly NavigationItem[] = navigation.main.slice(0, 5)

export function BottomBar() {
  const pathname = usePathname()

  return (
    <BottomNav
      aria-label="Patient quick navigation"
      className="fixed inset-x-0 bottom-0 z-20 md:hidden"
    >
      {mobileItems.map((item) => {
        const Icon = item.icon
          ? icons[item.icon]
          : icons["layout-dashboard"]
        const active = isHrefNavigationActive(pathname, item.href, item.match)

        return (
          <BottomNavItem
            key={item.href}
            active={active}
            icon={<Icon aria-hidden="true" />}
            label={item.title}
            render={<Link href={item.href} />}
          />
        )
      })}
    </BottomNav>
  )
}
