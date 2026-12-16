import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "System Health" }

export default function PlatformSystemHealthPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="System Health"
        description="Platform — System Health."
      />
      {/* Future implementation (SL-PG-ADMIN-068): <PlatformSystemHealthContent /> */}
    </Container>
  )
}
