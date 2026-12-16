import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Consent" }

export default function SettingsConsentPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Consent"
        description="Account and Consent — Consent."
      />
      {/* Future implementation (SL-PG-PORTAL-087): <SettingsConsentContent /> */}
    </Container>
  )
}
