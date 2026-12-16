import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Packages" }

export default function GovernancePackagesPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Packages" description="Governance — Packages." />
      {/* Future implementation (SL-PG-ADMIN-024): <GovernancePackagesContent /> */}
    </Container>
  )
}
