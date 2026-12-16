import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Access detail" }

export default function SettingsAccessDetailPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Access detail"
        description="Account and Consent — Access detail."
      />
      {/* Future implementation (SL-PG-PORTAL-086): <SettingsAccessDetailContent /> */}
    </Container>
  )
}
