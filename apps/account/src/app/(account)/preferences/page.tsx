import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Preferences" }

export default function PreferencesPage() {
  return (
    <Container size="md" padding="none" className="space-y-6">
      <PageHeader title="Preferences" description="Identity — Preferences." />
      {/* Future implementation (SL-PG-ACCOUNT-021): <PreferencesContent /> */}
    </Container>
  )
}
