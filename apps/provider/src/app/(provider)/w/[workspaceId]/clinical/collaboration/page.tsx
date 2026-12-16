import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Collaboration" }

export default function ClinicalCollaborationPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Collaboration" description="Care — Collaboration." />
      {/* Future implementation (SL-PG-PROVIDER-049): <ClinicalCollaborationContent /> */}
    </Container>
  )
}
