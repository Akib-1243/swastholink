import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Medical Transfers" }

export default function ResponseMedicalTransfersPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Medical Transfers"
        description="Response — Medical Transfers."
      />
      {/* Future implementation (SL-PG-PROVIDER-157): <ResponseMedicalTransfersContent /> */}
    </Container>
  )
}
