import type { HrefNavigationItem } from "@swastholink/ui/lib/navigation"
import { routes } from "./routes"

export type NavigationItem = HrefNavigationItem

/**
 * The signed-in patient as rendered by the portal chrome.
 *
 * The portal owns this view locally so that the navigation layer does not
 * depend on a session payload shared with the API contracts.
 */
export interface PortalUser {
  readonly name: string
  readonly email: string | null
  readonly phoneNumber: string | null
  readonly image: string | null
  readonly role: string
}

/**
 * Navigation groups rendered by the patient sidebar and header breadcrumb.
 */
export const navigation = {
  main: [
    {
      title: "Dashboard",
      href: routes.dashboard,
      icon: "layout-dashboard",
    },
    {
      title: "Appointments",
      href: routes.appointments.index,
      icon: "calendar",
    },
    {
      title: "Consultations",
      href: routes.consultations.index,
      icon: "stethoscope",
    },
    {
      title: "Health",
      href: routes.health.index,
      icon: "activity",
      match: "exact",
    },
    { title: "Providers", href: routes.providers.index, icon: "users" },
    { title: "Healthcare", href: routes.healthcare.index, icon: "building" },
    {
      title: "Documents",
      href: routes.documents.index,
      icon: "file-text",
    },
    {
      title: "Prescriptions",
      href: routes.health.prescriptions,
      icon: "clipboard-list",
    },
    {
      title: "Lab Reports",
      href: routes.health.labReports,
      icon: "test-tube",
    },
    {
      title: "Health Insights",
      href: routes.intelligence.index,
      icon: "sparkles",
    },
    {
      title: "Family",
      href: routes.family.members,
      icon: "users",
    },
    {
      title: "My Records",
      href: routes.health.records,
      icon: "folder",
    },
  ],
  account: [
    {
      title: "Privacy & Consent",
      href: routes.settings.consent,
      icon: "shield-check",
    },
    {
      title: "Billing",
      href: routes.settings.access,
      icon: "credit-card",
    },
    {
      title: "Profile",
      href: routes.settings.profile,
      icon: "settings",
    },
  ],
} as const satisfies Record<string, readonly NavigationItem[]>

export type Navigation = typeof navigation
