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
    {
      title: "Reports",
      href: routes.reports,
      icon: "file-spreadsheet",
    },
    {
      title: "Notifications",
      href: routes.notifications,
      icon: "bell",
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
    {
      title: "Rejected",
      href: routes.organizations.rejected,
      icon: "alert",
    },
    {
      title: "Locations",
      href: routes.organizations.locations,
      icon: "map-pin",
    },
    {
      title: "Members",
      href: routes.organizations.members,
      icon: "users",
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
    {
      title: "Rejected",
      href: routes.professionals.rejected,
      icon: "alert",
    },
    {
      title: "Credentials",
      href: routes.professionals.credentials,
      icon: "award",
    },
  ],

  providers: [
    {
      title: "Overview",
      href: routes.providers.index,
      icon: "hospital",
      match: "exact",
    },
    {
      title: "Pending",
      href: routes.providers.pending,
      icon: "hospital",
    },
    {
      title: "Verification",
      href: routes.providers.verification,
      icon: "shield-check",
    },
    {
      title: "Verified",
      href: routes.providers.verified,
      icon: "hospital",
    },
    {
      title: "Rejected",
      href: routes.providers.rejected,
      icon: "alert",
    },
    {
      title: "Listing review",
      href: routes.providers.listings,
      icon: "shield",
    },
  ],

  governance: [
    {
      title: "Overview",
      href: routes.governance.index,
      icon: "layers",
      match: "exact",
    },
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
    {
      title: "Diagnostics",
      href: routes.governance.diagnostics,
      icon: "test-tube",
    },
    {
      title: "Medications",
      href: routes.governance.medications,
      icon: "pill",
    },
    {
      title: "Countries",
      href: routes.governance.countries,
      icon: "globe",
    },
    {
      title: "Policies",
      href: routes.governance.policies,
      icon: "book",
    },
    {
      title: "Compliance",
      href: routes.governance.compliance,
      icon: "shield-check",
    },
    {
      title: "Quality",
      href: routes.governance.quality,
      icon: "clipboard-check",
    },
    {
      title: "Assurance",
      href: routes.governance.assurance,
      icon: "check",
    },
    {
      title: "Risks",
      href: routes.governance.risks,
      icon: "alert",
    },
  ],

  operations: [
    {
      title: "Overview",
      href: routes.operations.index,
      icon: "activity",
      match: "exact",
    },
    {
      title: "Appointments",
      href: routes.operations.appointments,
      icon: "calendar",
    },
    {
      title: "Diagnostics",
      href: routes.operations.diagnostics,
      icon: "test-tube",
    },
    {
      title: "Care",
      href: routes.operations.care,
      icon: "heart",
    },
    {
      title: "Telemedicine",
      href: routes.operations.telemedicine,
      icon: "video",
    },
    {
      title: "Response",
      href: routes.operations.response,
      icon: "emergency",
    },
    {
      title: "Marketplace",
      href: routes.operations.marketplace,
      icon: "package",
    },
    {
      title: "Incidents",
      href: routes.operations.incidents,
      icon: "alert",
    },
    {
      title: "Clinical Safety",
      href: routes.clinicalSafety,
      icon: "shield",
    },
  ],

  finance: [
    {
      title: "Overview",
      href: routes.finance.index,
      icon: "wallet",
      match: "exact",
    },
    {
      title: "Invoices",
      href: routes.finance.invoices,
      icon: "file-text",
    },
    {
      title: "Payments",
      href: routes.finance.payments,
      icon: "credit-card",
    },
    {
      title: "Transactions",
      href: routes.finance.transactions,
      icon: "activity",
    },
    {
      title: "Commissions",
      href: routes.finance.commissions,
      icon: "chart",
    },
    {
      title: "Settlements",
      href: routes.finance.settlements,
      icon: "clipboard-check",
    },
    {
      title: "Refunds",
      href: routes.finance.refunds,
      icon: "refresh",
    },
  ],

  content: [
    {
      title: "Overview",
      href: routes.content.index,
      icon: "book",
      match: "exact",
    },
    {
      title: "Banners",
      href: routes.content.banners,
      icon: "image",
    },
    {
      title: "Editorial",
      href: routes.content.editorial,
      icon: "file-text",
    },
    {
      title: "Pages",
      href: routes.content.pages,
      icon: "book",
    },
    {
      title: "Job Openings",
      href: routes.content.careers,
      icon: "users",
    },
    {
      title: "Featured Providers",
      href: routes.content.featuredProviders,
      icon: "award",
    },
    {
      title: "SEO",
      href: routes.content.seo,
      icon: "globe",
    },
  ],

  integrations: [
    {
      title: "Overview",
      href: routes.integrations.index,
      icon: "plug",
      match: "exact",
    },
    {
      title: "Connections",
      href: routes.integrations.connections,
      icon: "plug",
    },
    {
      title: "Systems",
      href: routes.integrations.systems,
      icon: "server",
    },
    {
      title: "Organizations",
      href: routes.integrations.organizations,
      icon: "building",
    },
    {
      title: "FHIR",
      href: routes.integrations.fhir,
      icon: "code",
    },
    {
      title: "HL7",
      href: routes.integrations.hl7,
      icon: "code",
    },
    {
      title: "DICOM",
      href: routes.integrations.dicom,
      icon: "scan",
    },
    {
      title: "Mappings",
      href: routes.integrations.mappings,
      icon: "link",
    },
    {
      title: "Patient Matching",
      href: routes.integrations.patientMatching,
      icon: "users",
    },
    {
      title: "Synchronization",
      href: routes.integrations.synchronization,
      icon: "refresh",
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
    {
      title: "Failed Jobs",
      href: routes.integrations.failedJobs,
      icon: "alert",
    },
    {
      title: "Webhook Deliveries",
      href: routes.integrations.webhookDeliveries,
      icon: "refresh",
    },
  ],

  platform: [
    {
      title: "Overview",
      href: routes.platform.index,
      icon: "server",
      match: "exact",
    },
    {
      title: "Applications",
      href: routes.platform.applications,
      icon: "grid",
    },
    {
      title: "Configuration",
      href: routes.platform.configuration,
      icon: "sliders-horizontal",
    },
    {
      title: "Features",
      href: routes.platform.features,
      icon: "sparkles",
    },
    {
      title: "Maintenance",
      href: routes.platform.maintenance,
      icon: "clock",
    },
    {
      title: "System Health",
      href: routes.platform.systemHealth,
      icon: "health",
    },
    {
      title: "Intelligence",
      href: routes.intelligence,
      icon: "brain",
    },
    {
      title: "Privacy",
      href: routes.privacy,
      icon: "shield",
    },
    {
      title: "Settings",
      href: routes.settings,
      icon: "settings",
    },
  ],

  support: [
    {
      title: "Overview",
      href: routes.support.index,
      icon: "help",
      match: "exact",
    },
    {
      title: "Tickets",
      href: routes.support.tickets,
      icon: "inbox",
    },
    {
      title: "Complaints",
      href: routes.support.complaints,
      icon: "alert",
    },
    {
      title: "Disputes",
      href: routes.support.disputes,
      icon: "message",
    },
    {
      title: "Escalations",
      href: routes.support.escalations,
      icon: "arrow-up-right",
    },
  ],

  security: [
    {
      title: "Overview",
      href: routes.security.index,
      icon: "shield",
      match: "exact",
    },
    {
      title: "Users",
      href: routes.users.index,
      icon: "users",
      match: "exact",
    },
    {
      title: "Identities",
      href: routes.users.identities,
      icon: "user",
    },
    {
      title: "Participation",
      href: routes.users.participation,
      icon: "stethoscope",
    },
    {
      title: "User Verification",
      href: routes.users.verification,
      icon: "shield-check",
    },
    {
      title: "Admin Users",
      href: routes.security.adminUsers,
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
      icon: "key",
    },
    {
      title: "Audit Logs",
      href: routes.security.auditLogs,
      icon: "history",
    },
    {
      title: "Login Activity",
      href: routes.security.loginActivity,
      icon: "activity",
    },
    {
      title: "Data Access",
      href: routes.security.dataAccess,
      icon: "database",
    },
    {
      title: "Compliance",
      href: routes.security.compliance,
      icon: "clipboard-check",
    },
  ],
} as const satisfies Record<string, readonly NavigationItem[]>

export type Navigation = typeof navigation
