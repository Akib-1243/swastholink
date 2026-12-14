/**
 * Canonical route table for the SwasthoLink Patient Portal.
 *
 * Keys are semantic names used throughout the UI; values are the concrete
 * paths served by the App Router. Dynamic segments are exposed as helpers so
 * that callers never hand-build URLs.
 */
export const routes = {
  home: "/dashboard",
  dashboard: "/dashboard",

  appointments: {
    index: "/appointments",
    book: "/appointments/book",
    upcoming: "/appointments/upcoming",
    past: "/appointments/past",
    detail: (appointmentId: string) =>
      `/appointments/${encodeURIComponent(appointmentId)}` as const,
  },

  consultations: {
    index: "/consultations",
    detail: (consultationId: string) =>
      `/consultations/${encodeURIComponent(consultationId)}` as const,
  },

  documents: {
    index: "/documents",
    upload: "/documents/upload",
    detail: (documentId: string) =>
      `/documents/${encodeURIComponent(documentId)}` as const,
  },

  family: {
    members: "/family/members",
    member: (memberId: string) =>
      `/family/members/${encodeURIComponent(memberId)}` as const,
    add: "/family/add",
    access: "/family/access",
  },

  health: {
    index: "/health",
    overview: "/health/overview",
    allergies: "/health/allergies",
    diagnoses: "/health/diagnoses",
    diagnostics: "/health/diagnostics",
    documents: "/health/documents",
    graph: "/health/graph",
    labReports: "/health/lab-reports",
    labReport: (reportId: string) =>
      `/health/lab-reports/${encodeURIComponent(reportId)}` as const,
    medicalHistory: "/health/medical-history",
    passport: "/health/passport",
    prescriptions: "/health/prescriptions",
    prescription: (prescriptionId: string) =>
      `/health/prescriptions/${encodeURIComponent(prescriptionId)}` as const,
    records: "/health/records",
    record: (recordId: string) =>
      `/health/records/${encodeURIComponent(recordId)}` as const,
    timeline: "/health/timeline",
    vitals: "/health/vitals",
  },

  healthcare: {
    index: "/healthcare",
    organizations: "/healthcare/organizations",
    packages: "/healthcare/packages",
    professionals: "/healthcare/professionals",
    services: "/healthcare/services",
    specialties: "/healthcare/specialties",
    tests: "/healthcare/tests",
  },

  providers: {
    index: "/providers",
    connect: "/providers/connect",
    connected: "/providers/connected",
    requests: "/providers/requests",
    connection: (connectionId: string) =>
      `/providers/${encodeURIComponent(connectionId)}` as const,
  },

  intelligence: {
    index: "/intelligence",
    assistant: "/intelligence/assistant",
    reportAnalysis: "/intelligence/report-analysis",
  },

  settings: {
    access: "/settings/access",
    consent: "/settings/consent",
    privacy: "/settings/privacy",
    profile: "/settings/profile",
  },

  share: {
    token: (token: string) => `/share/${encodeURIComponent(token)}` as const,
  },
} as const

export type Routes = typeof routes
