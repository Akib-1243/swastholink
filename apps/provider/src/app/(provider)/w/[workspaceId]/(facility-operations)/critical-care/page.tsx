import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Critical Care" }

export default function CriticalCarePage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Critical Care"
        description="Provider — Critical Care."
      />
      {/* Future implementation (SL-PG-PROVIDER-058): <CriticalCareContent /> */}
    </Container>
  )
}
