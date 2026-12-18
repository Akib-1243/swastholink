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
      title: "Invitations",
      href: routes.account.invitations,
      icon: "mail",
    },
    {
      title: "Access",
      href: routes.account.access,
      icon: "key",
    },
    {
      title: "Connected Apps",
      href: routes.account.connectedApps,
      icon: "plug",
    },
    {
      title: "Verification",
      href: routes.account.verification,
      icon: "shield-check",
    },
    {
      title: "Notifications",
      href: routes.account.notifications,
      icon: "bell",
    },
    {
      title: "Preferences",
      href: routes.account.preferences,
      icon: "sliders-horizontal",
    },
    {
      title: "Privacy",
      href: routes.account.privacy,
      icon: "shield",
    },
  ],
  security: [
    {
      title: "Security",
      href: routes.security.index,
      icon: "shield-check",
      match: "exact",
    },
    {
      title: "Password",
      href: routes.security.password,
      icon: "lock",
      keywords: ["reset", "credentials", "change password"],
    },
    {
      title: "Sessions",
      href: routes.security.sessions,
      icon: "monitor-smartphone",
      keywords: ["logout", "signed in", "active sessions"],
    },
    {
      title: "MFA",
      href: routes.security.mfa,
      icon: "shield",
      keywords: ["2fa", "two factor", "otp", "totp"],
    },
    {
      title: "Authenticator",
      href: routes.security.authenticator,
      icon: "smartphone",
    },
    {
      title: "Backup Codes",
      href: routes.security.backupCodes,
      icon: "key",
    },
    {
      title: "Devices",
      href: routes.security.devices,
      icon: "monitor",
    },
    {
      title: "Activity",
      href: routes.security.activity,
      icon: "history",
    },
    {
      title: "Recovery",
      href: routes.security.recovery,
      icon: "refresh",
    },
  ],
} as const satisfies Record<string, readonly NavigationItem[]>

export type Navigation = typeof navigation
