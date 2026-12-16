import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Transportation" }

export default function ResponseTransportationPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Transportation"
        description="Response — Transportation."
      />
      {/* Future implementation (SL-PG-PROVIDER-163): <ResponseTransportationContent /> */}
    </Container>
  )
}
