import { canPlatform } from "@swastholink/permissions"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { StatusBanner } from "@swastholink/ui/components/status-banner"
import { routes } from "@/config/routes"
import { OperationsOversight } from "@/features/operations"
import { requireAdminAccess } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Appointments" }

export default async function OperationsAppointmentsPage() {
  const session = await requireAdminAccess(routes.operations.appointments)
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Appointments"
        description="Appointments and service bookings across workspaces. Read only: providers and patients make every change."
      />
      {canPlatform(session, "operations.read") ? (
        <OperationsOversight key={session.identity.userId} />
      ) : (
        <StatusBanner
          tone="error"
          title="You need the operations read permission to see this list."
        />
      )}
    </Container>
  )
}
