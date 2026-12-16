import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Privacy" }

export default function SettingsPrivacyPage() {
  return (
    <Container size="md" padding="none" className="space-y-6">
      <PageHeader
        title="Privacy"
        description="Account and Consent — Privacy."
      />
      {/* Future implementation (SL-PG-PORTAL-089): <SettingsPrivacyContent /> */}
    </Container>
  )
}
