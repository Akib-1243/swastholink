import type { HrefNavigationItem } from "@swastholink/ui/lib/navigation"
import { routes } from "./routes"

export type NavigationItem = HrefNavigationItem

/**
 * Navigation groups rendered by the admin console sidebar.
 */
export const navigation = {
  main: [
    {
      title: "Dashboard",
      href: routes.dashboard,
      icon: "layout-dashboard",
    },
    {
      title: "Analytics",
      href: routes.analytics,
      icon: "bar-chart",
    },
  ],

  organizations: [
    {
      title: "Overview",
      href: routes.organizations.index,
      icon: "building",
      match: "exact",
    },
    {
      title: "Pending",
      href: routes.organizations.pending,
      icon: "building",
    },
    {
      title: "Verification",
      href: routes.organizations.verification,
      icon: "shield-check",
    },
    {
      title: "Verified",
      href: routes.organizations.verified,
      icon: "building",
    },
  ],

  professionals: [
    {
      title: "Overview",
      href: routes.professionals.index,
      icon: "stethoscope",
      match: "exact",
    },
    {
      title: "Pending",
      href: routes.professionals.pending,
      icon: "stethoscope",
    },
    {
      title: "Verification",
      href: routes.professionals.verification,
      icon: "shield-check",
    },
    {
      title: "Verified",
      href: routes.professionals.verified,
      icon: "stethoscope",
    },
  ],

  governance: [
    {
      title: "Organization Types",
      href: routes.governance.organizationTypes,
      icon: "layers",
    },
    {
      title: "Professions",
      href: routes.governance.professions,
      icon: "stethoscope",
    },
    {
      title: "Specialties",
      href: routes.governance.specialties,
      icon: "layers",
    },
    {
      title: "Services",
      href: routes.governance.services,
      icon: "layers",
    },
    {
      title: "Packages",
      href: routes.governance.packages,
      icon: "layers",
    },
    {
      title: "Tests",
      href: routes.governance.tests,
      icon: "activity",
    },
  ],

  operations: [
    {
      title: "Appointments",
      href: routes.operations.appointments,
      icon: "activity",
    },
    {
      title: "Diagnostics",
      href: routes.operations.diagnostics,
      icon: "activity",
    },
  ],

  integrations: [
    {
      title: "Overview",
      href: routes.integrations.index,
      icon: "plug",
    },
    {
      title: "Connections",
      href: routes.integrations.connections,
      icon: "plug",
    },
    {
      title: "Systems",
      href: routes.integrations.systems,
      icon: "plug",
    },
    {
      title: "FHIR",
      href: routes.integrations.fhir,
      icon: "plug",
    },
    {
      title: "Synchronization",
      href: routes.integrations.synchronization,
      icon: "activity",
    },
    {
      title: "Monitoring",
      href: routes.integrations.monitoring,
      icon: "activity",
    },
    {
      title: "Transactions",
      href: routes.integrations.transactions,
      icon: "activity",
    },
  ],

  security: [
    {
      title: "Users",
      href: routes.users.index,
      icon: "users",
    },
    {
      title: "Roles",
      href: routes.security.roles,
      icon: "shield-check",
    },
    {
      title: "Permissions",
      href: routes.security.permissions,
      icon: "shield-check",
    },
    {
      title: "Audit Logs",
      href: routes.security.auditLogs,
      icon: "activity",
    },
  ],
} as const satisfies Record<string, readonly NavigationItem[]>

export type Navigation = typeof navigation
