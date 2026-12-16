import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Medical History" }

export default function HealthMedicalHistoryPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader
        title="Medical History"
        description="Health — Medical History."
      />
      {/* Future implementation (SL-PG-PORTAL-048): <HealthMedicalHistoryContent /> */}
    </Container>
  )
}
