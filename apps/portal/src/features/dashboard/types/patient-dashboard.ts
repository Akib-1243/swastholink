/** The signed-in patient's own counts, from GET /api/v1/dashboards/patient. */
export interface PatientDashboardSummary {
  readonly upcomingAppointments: number
  readonly nextAppointmentAt: string | null
  readonly openBookings: number
  readonly activePrescriptions: number
  readonly unpaidInvoices: number
  readonly outstandingMinor: readonly {
    readonly currency: string
    readonly amountMinor: number
  }[]
  readonly unreadNotifications: number
}
