import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Blood Services" }

export default function BloodServicesPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Blood Services"
        description="Response — Blood Services."
      />
      {/* Future implementation (SL-PG-PROVIDER-027): <BloodServicesContent /> */}
    </Container>
  )
}
