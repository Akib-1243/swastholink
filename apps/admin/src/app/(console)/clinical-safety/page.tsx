import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Clinical Safety" }

export default function ClinicalSafetyPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Clinical Safety"
        description="Manage clinical safety."
      />
      {/* Future implementation (SL-PG-ADMIN-003): <ClinicalSafetyContent /> */}
    </Container>
  )
}
