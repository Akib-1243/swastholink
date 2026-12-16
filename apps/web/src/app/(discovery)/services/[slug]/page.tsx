import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Services detail" }

export default function ServiceDetailPage() {
  return (
    <Container size="lg" className="space-y-6 py-8">
      <PageHeader
        title="Services detail"
        description="Discovery — Services detail."
      />
      {/* Future implementation (SL-PG-WEB-025): <ServiceDetailContent /> */}
    </Container>
  )
}
