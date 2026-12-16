import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Caregivers" }

export default function CareCaregiversPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Caregivers" description="Care — Caregivers." />
      {/* Future implementation (SL-PG-PROVIDER-031): <CareCaregiversContent /> */}
    </Container>
  )
}
