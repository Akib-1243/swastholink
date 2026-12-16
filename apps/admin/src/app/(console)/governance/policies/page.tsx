import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Policies" }

export default function GovernancePoliciesPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader title="Policies" description="Governance — Policies." />
      {/* Future implementation (SL-PG-ADMIN-025): <GovernancePoliciesContent /> */}
    </Container>
  )
}
