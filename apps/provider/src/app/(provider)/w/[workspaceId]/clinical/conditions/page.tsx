import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Conditions" }

export default function ClinicalConditionsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Conditions" description="Care — Conditions." />
      {/* Future implementation (SL-PG-PROVIDER-050): <ClinicalConditionsContent /> */}
    </Container>
  )
}
