import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Profile" }

export default function SettingsProfilePage() {
  return (
    <Container size="md" padding="none" className="space-y-6">
      <PageHeader
        title="Profile"
        description="Account and Consent — Profile."
      />
      {/* Future implementation (SL-PG-PORTAL-090): <SettingsProfileContent /> */}
    </Container>
  )
}
