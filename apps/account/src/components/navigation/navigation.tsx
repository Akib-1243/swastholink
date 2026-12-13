import { routes } from "@/lib/routes"
import type { HrefNavigationItem } from "@swastholink/ui/lib/navigation"

export type NavigationItem = HrefNavigationItem & {
  readonly icon: NonNullable<HrefNavigationItem["icon"]>
}

/**
 * The signed-in account holder as rendered by the account chrome.
 *
 * The account application owns this view locally so that the navigation
 * layer does not depend on a session payload shared with the API contracts.
 */
export interface AccountUser {
  readonly name: string
  readonly email: string | null
  readonly phoneNumber: string | null
  readonly image: string | null
  readonly role: string
}

/**
 * Primary navigation rendered by the account sidebar.
 */
export const navigation = {
  main: [
    {
      title: "Overview",
      href: routes.account.overview,
      icon: "layout-dashboard",
    },
    {
      title: "Identity",
      href: routes.account.identity,
      icon: "user",
    },
    {
      title: "Verification",
      href: routes.account.verification,
      icon: "shield-check",
    },
    {
      title: "Memberships",
      href: routes.account.memberships,
      icon: "monitor-smartphone",
    },
    {
      title: "Organizations",
      href: routes.account.organizations,
      icon: "sliders-horizontal",
    },
    {
      title: "Security",
      href: routes.security.password,
      icon: "lock",
    },
  ],
} as const satisfies Record<string, readonly NavigationItem[]>

export type Navigation = typeof navigation
