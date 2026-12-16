import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Tests" }

export default function GovernanceTestsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Tests" description="Governance — Tests." />
      {/* Future implementation (SL-PG-ADMIN-031): <GovernanceTestsContent /> */}
    </Container>
  )
}
