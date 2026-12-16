/**
 * Canonical route table for the SwasthoLink Provider application.
 *
 * Provider screens live underneath a workspace scope, so most routes are
 * expressed as functions of a `workspaceId`. Keys are semantic names used
 * throughout the UI; values are the concrete paths served by the App Router.
 */
export const routes = {
  home: "/workspaces",
  workspaces: "/workspaces",
  join: "/join",

  onboarding: {
    organization: "/onboarding/organization",
    professional: "/onboarding/professional",
  },

  /**
   * Builds the root path of a workspace scope.
   */
  workspace: (workspaceId: string) => `/w/${encodeURIComponent(workspaceId)}`,

  workspaceScoped: {
    dashboard: (workspaceId: string) =>
      `/w/${encodeURIComponent(workspaceId)}/dashboard`,
    analytics: (workspaceId: string) =>
      `/w/${encodeURIComponent(workspaceId)}/analytics`,
    documents: (workspaceId: string) =>
      `/w/${encodeURIComponent(workspaceId)}/documents`,
    settings: (workspaceId: string) =>
      `/w/${encodeURIComponent(workspaceId)}/settings`,

    appointments: {
      index: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/appointments`,
      availability: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/appointments/availability`,
      calendar: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/appointments/calendar`,
      requests: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/appointments/requests`,
      upcoming: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/appointments/upcoming`,
      detail: (workspaceId: string, appointmentId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/appointments/${encodeURIComponent(appointmentId)}`,
    },

    clinical: {
      index: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/clinical`,
      allergies: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/clinical/allergies`,
      diagnoses: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/clinical/diagnoses`,
      encounters: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/clinical/encounters`,
      encounter: (workspaceId: string, encounterId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/clinical/encounters/${encodeURIComponent(encounterId)}`,
      notes: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/clinical/notes`,
      observations: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/clinical/observations`,
    },

    diagnostics: {
      index: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/diagnostics`,
      orders: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/diagnostics/orders`,
      order: (workspaceId: string, orderId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/diagnostics/orders/${encodeURIComponent(orderId)}`,
      reports: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/diagnostics/reports`,
      results: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/diagnostics/results`,
      result: (workspaceId: string, resultId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/diagnostics/results/${encodeURIComponent(resultId)}`,
    },

    integrations: {
      index: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/integrations`,
      connections: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/integrations/connections`,
      connection: (workspaceId: string, connectionId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/integrations/connections/${encodeURIComponent(connectionId)}`,
      exchanges: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/integrations/exchanges`,
      exchange: (workspaceId: string, exchangeId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/integrations/exchanges/${encodeURIComponent(exchangeId)}`,
      synchronization: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/integrations/synchronization`,
      systems: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/integrations/systems`,
    },

    intelligence: {
      index: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/intelligence`,
      clinicalSummary: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/intelligence/clinical-summary`,
    },

    patients: {
      index: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/patients`,
      connect: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/patients/connect`,
      directory: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/patients/directory`,
      registration: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/patients/registration`,
      requests: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/patients/requests`,
      search: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/patients/search`,
      access: (workspaceId: string, patientId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/patients/${encodeURIComponent(patientId)}/access`,
      diagnostics: (workspaceId: string, patientId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/patients/${encodeURIComponent(patientId)}/diagnostics`,
      encounters: (workspaceId: string, patientId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/patients/${encodeURIComponent(patientId)}/encounters`,
      healthProfile: (workspaceId: string, patientId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/patients/${encodeURIComponent(patientId)}/health-profile`,
      prescriptions: (workspaceId: string, patientId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/patients/${encodeURIComponent(patientId)}/prescriptions`,
      profile: (workspaceId: string, patientId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/patients/${encodeURIComponent(patientId)}/profile`,
      timeline: (workspaceId: string, patientId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/patients/${encodeURIComponent(patientId)}/timeline`,
    },

    practice: {
      credentials: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/practice/credentials`,
      profile: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/practice/profile`,
      schedule: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/practice/schedule`,
    },

    prescriptions: {
      index: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/prescriptions`,
      detail: (workspaceId: string, prescriptionId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/prescriptions/${encodeURIComponent(prescriptionId)}`,
    },

    workspace: {
      index: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/workspace`,
      locations: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/workspace/locations`,
      members: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/workspace/members`,
      profile: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/workspace/profile`,
    },
  },
} as const

export type Routes = typeof routes
