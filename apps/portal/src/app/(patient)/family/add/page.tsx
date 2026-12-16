import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Add" }

export default function FamilyAddPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader title="Add" description="Family — Add." />
      {/* Future implementation (SL-PG-PORTAL-024): <FamilyAddContent /> */}
    </Container>
  )
}
