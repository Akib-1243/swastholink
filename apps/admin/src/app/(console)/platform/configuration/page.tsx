import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Configuration" }

export default function PlatformConfigurationPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Configuration"
        description="Platform — Configuration."
      />
      {/* Future implementation (SL-PG-ADMIN-065): <PlatformConfigurationContent /> */}
    </Container>
  )
}
