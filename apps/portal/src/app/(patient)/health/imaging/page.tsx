import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Imaging" }

export default function HealthImagingPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader title="Imaging" description="Health — Imaging." />
      {/* Future implementation (SL-PG-PORTAL-044): <HealthImagingContent /> */}
    </Container>
  )
}
