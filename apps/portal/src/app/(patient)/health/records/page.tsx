import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Records" }

export default function HealthRecordsPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Records" description="Health — Records." />
      {/* Future implementation (SL-PG-PORTAL-056): <HealthRecordsContent /> */}
    </Container>
  )
}
