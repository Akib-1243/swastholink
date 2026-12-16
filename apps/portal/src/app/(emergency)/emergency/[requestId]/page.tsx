import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Emergency detail" }

export default function EmergencyDetailPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Emergency detail"
        description="Emergency — Emergency detail."
      />
      {/* Future implementation (SL-PG-PORTAL-021): <EmergencyDetailContent /> */}
    </Container>
  )
}
