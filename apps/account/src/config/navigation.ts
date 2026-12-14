import type { HrefNavigationItem } from "@swastholink/ui/lib/navigation"
import { routes } from "./routes"

export type NavigationItem = HrefNavigationItem & {
  readonly icon: NonNullable<HrefNavigationItem["icon"]>
}

export interface AccountUser {
  readonly name: string
  readonly email: string | null
  readonly phoneNumber: string | null
  readonly image: string | null
  readonly role: string
  readonly hasPatientAccess?: boolean
}

export const navigation = {
  main: [
    {
      title: "Overview",
      href: routes.account.overview,
      icon: "layout-dashboard",
    },
    {
      title: "Profile",
      href: routes.account.profile,
      icon: "user",
    },
    {
      title: "Identity",
      href: routes.account.identity,
      icon: "shield",
    },
    {
      title: "Participation",
      href: routes.account.participation,
      icon: "stethoscope",
    },
    {
      title: "Organizations",
      href: routes.account.organizations,
      icon: "building",
    },
    {
      title: "Memberships",
      href: routes.account.memberships,
      icon: "users",
    },
    {
      title: "Verification",
      href: routes.account.verification,
      icon: "shield-check",
    },
    {
      title: "Password",
      href: routes.security.password,
      icon: "lock",
    },
    {
      title: "Sessions",
      href: routes.security.sessions,
      icon: "monitor-smartphone",
    },
  ],
} as const satisfies Record<string, readonly NavigationItem[]>

export type Navigation = typeof navigation
