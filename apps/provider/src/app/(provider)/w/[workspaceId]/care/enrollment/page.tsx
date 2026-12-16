import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Enrollment" }

export default function CareEnrollmentPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Enrollment" description="Care — Enrollment." />
      {/* Future implementation (SL-PG-PROVIDER-032): <CareEnrollmentContent /> */}
    </Container>
  )
}
