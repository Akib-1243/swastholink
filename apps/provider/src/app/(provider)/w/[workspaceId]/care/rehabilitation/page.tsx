import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Rehabilitation" }

export default function CareRehabilitationPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Rehabilitation" description="Care — Rehabilitation." />
      {/* Future implementation (SL-PG-PROVIDER-042): <CareRehabilitationContent /> */}
    </Container>
  )
}
