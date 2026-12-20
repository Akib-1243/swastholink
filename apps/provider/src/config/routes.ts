/**
 * Canonical route table for the SwasthoLink Provider application.
 *
 * Provider screens live underneath a workspace scope, so most routes are
 * expressed as functions of a `workspaceId`. Keys are semantic names used
 * throughout the UI; values are the concrete paths served by the App Router.
 */
export const routes = {
  root: "/",
  home: "/workspaces",
  workspaces: "/workspaces",
  join: "/join",
  invitations: "/invitations",
  notifications: "/notifications",
  settings: "/settings",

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
    availability: (workspaceId: string) =>
      `/w/${encodeURIComponent(workspaceId)}/availability`,
    beds: (workspaceId: string) => `/w/${encodeURIComponent(workspaceId)}/beds`,
    bloodServices: (workspaceId: string) =>
      `/w/${encodeURIComponent(workspaceId)}/blood-services`,
    criticalCare: (workspaceId: string) =>
      `/w/${encodeURIComponent(workspaceId)}/critical-care`,
    discharge: (workspaceId: string) =>
      `/w/${encodeURIComponent(workspaceId)}/discharge`,
    documents: (workspaceId: string) =>
      `/w/${encodeURIComponent(workspaceId)}/documents`,
    document: (workspaceId: string, documentId: string) =>
      `/w/${encodeURIComponent(workspaceId)}/documents/${encodeURIComponent(documentId)}`,
    emergency: (workspaceId: string) =>
      `/w/${encodeURIComponent(workspaceId)}/emergency`,
    fulfillment: (workspaceId: string) =>
      `/w/${encodeURIComponent(workspaceId)}/fulfillment`,
    governance: (workspaceId: string) =>
      `/w/${encodeURIComponent(workspaceId)}/governance`,
    inpatient: (workspaceId: string) =>
      `/w/${encodeURIComponent(workspaceId)}/inpatient`,
    nursing: (workspaceId: string) =>
      `/w/${encodeURIComponent(workspaceId)}/nursing`,
    outpatient: (workspaceId: string) =>
      `/w/${encodeURIComponent(workspaceId)}/outpatient`,
    promotions: (workspaceId: string) =>
      `/w/${encodeURIComponent(workspaceId)}/promotions`,
    packages: (workspaceId: string) =>
      `/w/${encodeURIComponent(workspaceId)}/packages`,
    quality: (workspaceId: string) =>
      `/w/${encodeURIComponent(workspaceId)}/quality`,
    queues: (workspaceId: string) =>
      `/w/${encodeURIComponent(workspaceId)}/queues`,
    reports: (workspaceId: string) =>
      `/w/${encodeURIComponent(workspaceId)}/reports`,
    reservations: (workspaceId: string) =>
      `/w/${encodeURIComponent(workspaceId)}/reservations`,
    reviews: (workspaceId: string) =>
      `/w/${encodeURIComponent(workspaceId)}/reviews`,
    safety: (workspaceId: string) =>
      `/w/${encodeURIComponent(workspaceId)}/safety`,
    settings: (workspaceId: string) =>
      `/w/${encodeURIComponent(workspaceId)}/settings`,
    theatre: (workspaceId: string) =>
      `/w/${encodeURIComponent(workspaceId)}/theatre`,
    transfers: (workspaceId: string) =>
      `/w/${encodeURIComponent(workspaceId)}/transfers`,
    wards: (workspaceId: string) =>
      `/w/${encodeURIComponent(workspaceId)}/wards`,

    admissions: {
      index: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/admissions`,
      detail: (workspaceId: string, admissionId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/admissions/${encodeURIComponent(admissionId)}`,
    },

    appointments: {
      index: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/appointments`,
      availability: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/appointments/availability`,
      calendar: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/appointments/calendar`,
      completed: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/appointments/completed`,
      requests: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/appointments/requests`,
      upcoming: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/appointments/upcoming`,
      detail: (workspaceId: string, appointmentId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/appointments/${encodeURIComponent(appointmentId)}`,
    },

    billing: {
      index: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/billing`,
      charges: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/billing/charges`,
      estimates: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/billing/estimates`,
      invoices: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/billing/invoices`,
      invoice: (workspaceId: string, invoiceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/billing/invoices/${encodeURIComponent(invoiceId)}`,
      pricing: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/billing/pricing`,
    },

    bookings: {
      index: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/bookings`,
      detail: (workspaceId: string, bookingId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/bookings/${encodeURIComponent(bookingId)}`,
    },

    care: {
      index: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/care`,
      caregivers: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/care/caregivers`,
      enrollment: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/care/enrollment`,
      episodes: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/care/episodes`,
      episode: (workspaceId: string, episodeId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/care/episodes/${encodeURIComponent(episodeId)}`,
      escalations: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/care/escalations`,
      medicationSupport: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/care/medication-support`,
      monitoring: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/care/monitoring`,
      patients: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/care/patients`,
      plans: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/care/plans`,
      plan: (workspaceId: string, carePlanId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/care/plans/${encodeURIComponent(carePlanId)}`,
      programs: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/care/programs`,
      rehabilitation: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/care/rehabilitation`,
      tasks: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/care/tasks`,
      transitions: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/care/transitions`,
      visits: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/care/visits`,
    },

    clinical: {
      index: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/clinical`,
      allergies: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/clinical/allergies`,
      carePlans: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/clinical/care-plans`,
      collaboration: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/clinical/collaboration`,
      conditions: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/clinical/conditions`,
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
      procedures: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/clinical/procedures`,
      referrals: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/clinical/referrals`,
    },

    diagnostics: {
      index: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/diagnostics`,
      imaging: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/diagnostics/imaging`,
      laboratory: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/diagnostics/laboratory`,
      orders: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/diagnostics/orders`,
      order: (workspaceId: string, orderId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/diagnostics/orders/${encodeURIComponent(orderId)}`,
      processing: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/diagnostics/processing`,
      reports: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/diagnostics/reports`,
      results: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/diagnostics/results`,
      result: (workspaceId: string, resultId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/diagnostics/results/${encodeURIComponent(resultId)}`,
      specimens: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/diagnostics/specimens`,
    },

    finance: {
      index: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/finance`,
      accounting: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/finance/accounting`,
      claims: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/finance/claims`,
      compensation: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/finance/compensation`,
      coverage: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/finance/coverage`,
      ledgers: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/finance/ledgers`,
      payables: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/finance/payables`,
      payments: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/finance/payments`,
      receivables: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/finance/receivables`,
      reconciliation: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/finance/reconciliation`,
      refunds: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/finance/refunds`,
      settlements: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/finance/settlements`,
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
      mappings: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/integrations/mappings`,
      reconciliation: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/integrations/reconciliation`,
      synchronization: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/integrations/synchronization`,
      systems: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/integrations/systems`,
    },

    intelligence: {
      index: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/intelligence`,
      assistant: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/intelligence/assistant`,
      conversation: (workspaceId: string, conversationId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/intelligence/assistant/${encodeURIComponent(conversationId)}`,
      clinicalSummary: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/intelligence/clinical-summary`,
      history: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/intelligence/history`,
      knowledge: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/intelligence/knowledge`,
      tasks: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/intelligence/tasks`,
      workflows: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/intelligence/workflows`,
    },

    listings: {
      index: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/listings`,
      detail: (workspaceId: string, listingId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/listings/${encodeURIComponent(listingId)}`,
    },

    messages: {
      index: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/messages`,
      conversation: (workspaceId: string, conversationId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/messages/${encodeURIComponent(conversationId)}`,
    },

    offerings: {
      index: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/offerings`,
      detail: (workspaceId: string, offeringId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/offerings/${encodeURIComponent(offeringId)}`,
    },

    orders: {
      index: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/orders`,
      detail: (workspaceId: string, orderId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/orders/${encodeURIComponent(orderId)}`,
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
      detail: (workspaceId: string, patientId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/patients/${encodeURIComponent(patientId)}`,
      access: (workspaceId: string, patientId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/patients/${encodeURIComponent(patientId)}/access`,
      carePlans: (workspaceId: string, patientId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/patients/${encodeURIComponent(patientId)}/care-plans`,
      diagnostics: (workspaceId: string, patientId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/patients/${encodeURIComponent(patientId)}/diagnostics`,
      documents: (workspaceId: string, patientId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/patients/${encodeURIComponent(patientId)}/documents`,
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

    pharmacy: {
      index: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/pharmacy`,
      catalog: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/pharmacy/catalog`,
      dispensing: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/pharmacy/dispensing`,
      inventory: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/pharmacy/inventory`,
      refills: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/pharmacy/refills`,
    },

    practice: {
      index: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/practice`,
      credentials: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/practice/credentials`,
      profile: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/practice/profile`,
      schedule: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/practice/schedule`,
      specialties: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/practice/specialties`,
    },

    prescriptions: {
      index: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/prescriptions`,
      detail: (workspaceId: string, prescriptionId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/prescriptions/${encodeURIComponent(prescriptionId)}`,
    },

    response: {
      index: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/response`,
      activeResponses: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/response/active-responses`,
      assignments: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/response/assignments`,
      coverage: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/response/coverage`,
      dispatch: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/response/dispatch`,
      fleet: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/response/fleet`,
      handovers: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/response/handovers`,
      incidents: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/response/incidents`,
      medicalTransfers: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/response/medical-transfers`,
      prehospital: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/response/prehospital`,
      readiness: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/response/readiness`,
      requests: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/response/requests`,
      request: (workspaceId: string, requestId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/response/requests/${encodeURIComponent(requestId)}`,
      responders: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/response/responders`,
      transportation: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/response/transportation`,
    },

    supply: {
      index: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/supply`,
      batches: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/supply/batches`,
      catalog: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/supply/catalog`,
      distribution: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/supply/distribution`,
      inventory: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/supply/inventory`,
      procurement: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/supply/procurement`,
      purchaseOrders: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/supply/purchase-orders`,
      purchaseOrder: (workspaceId: string, purchaseOrderId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/supply/purchase-orders/${encodeURIComponent(purchaseOrderId)}`,
      recalls: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/supply/recalls`,
      receiving: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/supply/receiving`,
      requisitions: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/supply/requisitions`,
      returns: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/supply/returns`,
      suppliers: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/supply/suppliers`,
      transfers: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/supply/transfers`,
      warehouses: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/supply/warehouses`,
    },

    telemedicine: {
      index: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/telemedicine`,
      consultation: (workspaceId: string, consultationId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/telemedicine/${encodeURIComponent(consultationId)}`,
      session: (workspaceId: string, consultationId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/telemedicine/${encodeURIComponent(consultationId)}/session`,
    },

    workspace: {
      index: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/workspace`,
      departments: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/workspace/departments`,
      department: (workspaceId: string, departmentId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/workspace/departments/${encodeURIComponent(departmentId)}`,
      locations: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/workspace/locations`,
      location: (workspaceId: string, locationId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/workspace/locations/${encodeURIComponent(locationId)}`,
      members: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/workspace/members`,
      member: (workspaceId: string, memberId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/workspace/members/${encodeURIComponent(memberId)}`,
      profile: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/workspace/profile`,
      resources: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/workspace/resources`,
      roles: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/workspace/roles`,
      services: (workspaceId: string) =>
        `/w/${encodeURIComponent(workspaceId)}/workspace/services`,
    },
  },
} as const

export type Routes = typeof routes
