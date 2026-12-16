import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Care" }

export default function CarePage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Care" description="Manage care." />
      {/* Future implementation (SL-PG-PROVIDER-030): <CareContent /> */}
    </Container>
  )
}
