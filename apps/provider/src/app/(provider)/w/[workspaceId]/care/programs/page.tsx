import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Programs" }

export default function CareProgramsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Programs" description="Care — Programs." />
      {/* Future implementation (SL-PG-PROVIDER-041): <CareProgramsContent /> */}
    </Container>
  )
}
