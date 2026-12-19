import type { HrefNavigationItem } from "@swastholink/ui/lib/navigation"
import { routes } from "./routes"

export type NavigationItem = HrefNavigationItem & {
  readonly keywords?: readonly string[]
}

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
      title: "Bookings",
      href: routes.bookings.index,
      icon: "clipboard-check",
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
    {
      title: "Health Tracking",
      href: routes.healthTracking.index,
      icon: "gauge",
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
      keywords: ["medicine", "medication", "rx", "drugs"],
    },
    {
      title: "Medications",
      href: routes.health.medications,
      icon: "pill",
      keywords: ["reminders", "doses", "medicine"],
    },
    {
      title: "Vitals",
      href: routes.health.vitals,
      icon: "heart",
      keywords: ["blood pressure", "pulse", "weight", "sugar"],
    },
    {
      title: "Lab Reports",
      href: routes.health.labReports,
      icon: "test-tube",
      keywords: ["diagnostics", "test results", "blood", "pathology"],
    },
    {
      title: "Health Insights",
      href: routes.intelligence.index,
      icon: "sparkles",
    },
    {
      title: "Messages",
      href: routes.messages.index,
      icon: "message",
    },
    {
      title: "Emergency",
      href: routes.emergency.index,
      icon: "emergency",
    },
    {
      title: "Family",
      href: routes.family.index,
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
      title: "Billing",
      href: routes.billing.index,
      icon: "credit-card",
    },
    {
      title: "Balance owed",
      href: routes.billing.receivables,
      icon: "wallet",
    },
    {
      title: "Orders",
      href: routes.orders.index,
      icon: "package",
    },
    {
      title: "Payments",
      href: routes.payments.index,
      icon: "wallet",
    },
    {
      title: "Share",
      href: routes.share.index,
      icon: "link",
    },
    {
      title: "Notifications",
      href: routes.notifications,
      icon: "bell",
    },
    {
      title: "Privacy & Consent",
      href: routes.settings.consent,
      icon: "shield-check",
    },
    {
      title: "Access Grants",
      href: routes.settings.access,
      icon: "key",
    },
    {
      title: "Support",
      href: routes.support.index,
      icon: "help",
    },
    {
      title: "Settings",
      href: routes.settings.index,
      icon: "settings",
      match: "exact",
    },
    {
      title: "Profile",
      href: routes.settings.profile,
      icon: "user",
    },
  ],
  sidebarGroups: [
    { label: "Overview", items: ["Dashboard"] },
    {
      label: "My care",
      items: ["Appointments", "Consultations", "Bookings", "Messages"],
    },
    {
      label: "My health",
      items: [
        "Health",
        "Lab Reports",
        "Prescriptions",
        "Medications",
        "Vitals",
        "My Records",
        "Documents",
        "Health Tracking",
        "Health Insights",
      ],
    },
    { label: "Find care", items: ["Healthcare", "Providers"] },
    { label: "Bills", items: ["Billing", "Payments"] },
    {
      label: "Family and privacy",
      items: ["Family", "Privacy & Consent", "Access Grants"],
    },
    { label: "Help", items: ["Notifications", "Support", "Settings"] },
  ],
} as const satisfies {
  main: readonly NavigationItem[]
  account: readonly NavigationItem[]
  sidebarGroups: readonly {
    label: string
    items: readonly string[]
  }[]
}

export type Navigation = typeof navigation
