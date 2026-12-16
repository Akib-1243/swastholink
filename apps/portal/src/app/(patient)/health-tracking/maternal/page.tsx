import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Maternal" }

export default function HealthTrackingMaternalPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Maternal" description="Health — Maternal." />
      {/* Future implementation (SL-PG-PORTAL-030): <HealthTrackingMaternalContent /> */}
    </Container>
  )
}
