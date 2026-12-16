import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Maintenance" }

export default function PlatformMaintenancePage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader title="Maintenance" description="Platform — Maintenance." />
      {/* Future implementation (SL-PG-ADMIN-067): <PlatformMaintenanceContent /> */}
    </Container>
  )
}
