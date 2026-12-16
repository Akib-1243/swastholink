import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Access" }

export default function SettingsAccessPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader title="Access" description="Account and Consent — Access." />
      {/* Future implementation (SL-PG-PORTAL-085): <SettingsAccessContent /> */}
    </Container>
  )
}
