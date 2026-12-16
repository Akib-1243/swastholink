import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Tests" }

export default function HealthcareTestsPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Tests" description="Discovery — Tests." />
      {/* Future implementation (SL-PG-PORTAL-067): <HealthcareTestsContent /> */}
    </Container>
  )
}
