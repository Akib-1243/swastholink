import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Quality" }

export default function GovernanceQualityPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Quality" description="Governance — Quality." />
      {/* Future implementation (SL-PG-ADMIN-027): <GovernanceQualityContent /> */}
    </Container>
  )
}
