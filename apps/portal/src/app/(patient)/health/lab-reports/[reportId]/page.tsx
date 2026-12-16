import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Lab Reports detail" }

export default function HealthLabReportDetailPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Lab Reports detail"
        description="Health — Lab Reports detail."
      />
      {/* Future implementation (SL-PG-PORTAL-047): <HealthLabReportDetailContent /> */}
    </Container>
  )
}
