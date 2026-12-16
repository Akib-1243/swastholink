import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Records detail" }

export default function HealthRecordDetailPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Records detail"
        description="Health — Records detail."
      />
      {/* Future implementation (SL-PG-PORTAL-057): <HealthRecordDetailContent /> */}
    </Container>
  )
}
