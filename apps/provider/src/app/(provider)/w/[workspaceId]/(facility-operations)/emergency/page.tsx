import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Emergency" }

export default function EmergencyPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Emergency" description="Response — Emergency." />
      {/* Future implementation (SL-PG-PROVIDER-073): <EmergencyContent /> */}
    </Container>
  )
}
