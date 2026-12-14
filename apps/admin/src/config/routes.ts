/**
 * Canonical route-pattern inventory for the Admin application.
 * Dynamic Next.js segments are retained as bracketed route parameters.
 */
export const routePatterns = [
  "/analytics",
  "/dashboard",
  "/governance/organization-types",
  "/governance/packages",
  "/governance/professions",
  "/governance/services",
  "/governance/specialties",
  "/governance/tests",
  "/integrations/connections",
  "/integrations/fhir",
  "/integrations/monitoring",
  "/integrations/organizations",
  "/integrations",
  "/integrations/synchronization",
  "/integrations/systems",
  "/integrations/transactions",
  "/operations/appointments",
  "/operations/diagnostics",
  "/organizations",
  "/organizations/[organizationId]",
  "/organizations/pending",
  "/organizations/verification",
  "/organizations/verified",
  "/professionals",
  "/professionals/[professionalId]",
  "/professionals/pending",
  "/professionals/verification",
  "/professionals/verified",
  "/security/audit-logs",
  "/security/permissions",
  "/security/roles",
  "/settings",
  "/users/[userId]",
  "/users",
  "/",
] as const

export type AdminRoutePattern = (typeof routePatterns)[number]

/**
 * Semantic route table for the Admin application.
 *
 * Keys are the names used throughout the console UI; values are the concrete
 * paths served by the App Router. Dynamic segments are exposed as helpers so
 * that callers never hand-build URLs.
 */
export const routes = {
  home: "/dashboard",
  dashboard: "/dashboard",
  analytics: "/analytics",
  settings: "/settings",

  governance: {
    organizationTypes: "/governance/organization-types",
    packages: "/governance/packages",
    professions: "/governance/professions",
    services: "/governance/services",
    specialties: "/governance/specialties",
    tests: "/governance/tests",
  },

  integrations: {
    index: "/integrations",
    connections: "/integrations/connections",
    fhir: "/integrations/fhir",
    monitoring: "/integrations/monitoring",
    organizations: "/integrations/organizations",
    synchronization: "/integrations/synchronization",
    systems: "/integrations/systems",
    transactions: "/integrations/transactions",
  },

  operations: {
    appointments: "/operations/appointments",
    diagnostics: "/operations/diagnostics",
  },

  organizations: {
    index: "/organizations",
    pending: "/organizations/pending",
    verification: "/organizations/verification",
    verified: "/organizations/verified",
    detail: (organizationId: string) =>
      `/organizations/${encodeURIComponent(organizationId)}` as const,
  },

  professionals: {
    index: "/professionals",
    pending: "/professionals/pending",
    verification: "/professionals/verification",
    verified: "/professionals/verified",
    detail: (professionalId: string) =>
      `/professionals/${encodeURIComponent(professionalId)}` as const,
  },

  security: {
    auditLogs: "/security/audit-logs",
    permissions: "/security/permissions",
    roles: "/security/roles",
  },

  users: {
    index: "/users",
    detail: (userId: string) => `/users/${encodeURIComponent(userId)}` as const,
  },
} as const

export type Routes = typeof routes
