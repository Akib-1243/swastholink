import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Family" }

export default function FamilyPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader title="Family" description="Manage family." />
      {/* Future implementation (SL-PG-PORTAL-022): <FamilyContent /> */}
    </Container>
  )
}
