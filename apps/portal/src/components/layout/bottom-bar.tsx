"use client"

import Link from "next/link"
import { usePathname } from "next/navigation"
import { BottomNav, BottomNavItem } from "@swastholink/ui/components/bottom-nav"
import { icons } from "@swastholink/ui/icons"
import { isHrefNavigationActive } from "@swastholink/ui/lib/navigation"
import { navigation, type NavigationItem } from "@/config/navigation"

/** The five places a patient opens most on a phone; the sidebar holds the rest. */
const mobileTitles = ["Dashboard", "Appointments", "Medications", "Lab Reports", "Billing"]
const allItems: readonly NavigationItem[] = [...navigation.main, ...navigation.account]
const mobileItems: readonly NavigationItem[] = mobileTitles
  .map((title) => allItems.find((item) => item.title === title))
  .filter((item): item is NavigationItem => item !== undefined)

/**
 * The phone tab bar: the UI BottomNav's floating, borderless dock with a
 * springy active pill, pinned to the bottom of the viewport on small screens.
 */
export function BottomBar() {
  const pathname = usePathname()

  return (
    <BottomNav
      aria-label="Patient quick navigation"
      className="fixed inset-x-0 bottom-0 z-20 pb-[max(1rem,env(safe-area-inset-bottom))] md:hidden"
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
