import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Professional Profile" }

export default function ProfessionalProfilePage() {
  return (
    <Container size="lg" className="space-y-6 py-8">
      <PageHeader
        title="Professional Profile"
        description="Discovery — Professional Profile."
      />
      {/* Future implementation (SL-PG-WEB-022): <ProfessionalProfileContent /> */}
    </Container>
  )
}
