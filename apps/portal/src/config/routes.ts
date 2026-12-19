/**
 * Canonical route table for the SwasthoLink Patient Portal.
 *
 * Keys are semantic names used throughout the UI; values are the concrete
 * paths served by the App Router. Dynamic segments are exposed as helpers so
 * that callers never hand-build URLs.
 */
export const routes = {
  root: "/",
  home: "/dashboard",
  dashboard: "/dashboard",
  notifications: "/notifications",

  appointments: {
    index: "/appointments",
    book: "/appointments/book",
    upcoming: "/appointments/upcoming",
    past: "/appointments/past",
    detail: (appointmentId: string) =>
      `/appointments/${encodeURIComponent(appointmentId)}` as const,
  },

  billing: {
    index: "/billing",
    invoices: "/billing/invoices",
    invoice: (invoiceId: string) =>
      `/billing/invoices/${encodeURIComponent(invoiceId)}` as const,
    receivables: "/billing/receivables",
  },

  bookings: {
    index: "/bookings",
    new: "/bookings/new",
    detail: (bookingId: string) =>
      `/bookings/${encodeURIComponent(bookingId)}` as const,
  },

  consultations: {
    index: "/consultations",
    detail: (consultationId: string) =>
      `/consultations/${encodeURIComponent(consultationId)}` as const,
    session: (consultationId: string) =>
      `/consultations/${encodeURIComponent(consultationId)}/session` as const,
  },

  documents: {
    index: "/documents",
    upload: "/documents/upload",
    detail: (documentId: string) =>
      `/documents/${encodeURIComponent(documentId)}` as const,
  },

  emergency: {
    index: "/emergency",
    detail: (requestId: string) =>
      `/emergency/${encodeURIComponent(requestId)}` as const,
  },

  family: {
    index: "/family",
    invitations: "/family/invitations",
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
    carePlans: "/health/care-plans",
    carePlan: (carePlanId: string) =>
      `/health/care-plans/${encodeURIComponent(carePlanId)}` as const,
    conditions: "/health/conditions",
    diagnoses: "/health/diagnoses",
    diagnostics: "/health/diagnostics",
    diagnostic: (diagnosticId: string) =>
      `/health/diagnostics/${encodeURIComponent(diagnosticId)}` as const,
    documents: "/health/documents",
    graph: "/health/graph",
    imaging: "/health/imaging",
    immunizations: "/health/immunizations",
    labReports: "/health/lab-reports",
    labReport: (reportId: string) =>
      `/health/lab-reports/${encodeURIComponent(reportId)}` as const,
    medicalHistory: "/health/medical-history",
    medications: "/health/medications",
    medication: (medicationId: string) =>
      `/health/medications/${encodeURIComponent(medicationId)}` as const,
    passport: "/health/passport",
    prescriptions: "/health/prescriptions",
    prescription: (prescriptionId: string) =>
      `/health/prescriptions/${encodeURIComponent(prescriptionId)}` as const,
    procedures: "/health/procedures",
    records: "/health/records",
    record: (recordId: string) =>
      `/health/records/${encodeURIComponent(recordId)}` as const,
    visit: (encounterId: string) =>
      `/health/visits/${encodeURIComponent(encounterId)}` as const,
    timeline: "/health/timeline",
    vitals: "/health/vitals",
  },

  healthTracking: {
    index: "/health-tracking",
    maternal: "/health-tracking/maternal",
    maternalEpisode: (episodeId: string) =>
      `/health-tracking/maternal/${encodeURIComponent(episodeId)}` as const,
    monitoring: "/health-tracking/monitoring",
    monitoringMetric: (metricId: string) =>
      `/health-tracking/monitoring/${encodeURIComponent(metricId)}` as const,
    preventive: "/health-tracking/preventive",
  },

  healthcare: {
    index: "/healthcare",
    organizations: "/healthcare/organizations",
    packages: "/healthcare/packages",
    professionals: "/healthcare/professionals",
    services: "/healthcare/services",
    specialties: "/healthcare/specialties",
    telemedicine: "/healthcare/telemedicine",
    tests: "/healthcare/tests",
  },

  messages: {
    index: "/messages",
    conversation: (conversationId: string) =>
      `/messages/${encodeURIComponent(conversationId)}` as const,
  },

  orders: {
    index: "/orders",
    detail: (orderId: string) =>
      `/orders/${encodeURIComponent(orderId)}` as const,
  },

  payments: {
    index: "/payments",
    detail: (paymentId: string) =>
      `/payments/${encodeURIComponent(paymentId)}` as const,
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
    conversation: (conversationId: string) =>
      `/intelligence/${encodeURIComponent(conversationId)}` as const,
  },

  settings: {
    index: "/settings",
    access: "/settings/access",
    accessGrant: (grantId: string) =>
      `/settings/access/${encodeURIComponent(grantId)}` as const,
    consent: "/settings/consent",
    notifications: "/settings/notifications",
    privacy: "/settings/privacy",
    profile: "/settings/profile",
  },

  share: {
    index: "/share",
    token: (token: string) => `/share/${encodeURIComponent(token)}` as const,
  },

  support: {
    index: "/support",
    new: "/support/new",
    detail: (requestId: string) =>
      `/support/${encodeURIComponent(requestId)}` as const,
  },
} as const

export type Routes = typeof routes
