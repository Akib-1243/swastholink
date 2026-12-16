import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Governance" }

export default function GovernancePage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader title="Governance" description="Manage governance." />
      {/* Future implementation (SL-PG-PROVIDER-087): <GovernanceContent /> */}
    </Container>
  )
}
