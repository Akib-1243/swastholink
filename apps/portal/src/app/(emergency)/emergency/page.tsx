import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Emergency" }

export default function EmergencyPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader title="Emergency" description="Manage emergency." />
      {/* Future implementation (SL-PG-PORTAL-020): <EmergencyContent /> */}
    </Container>
  )
}
