import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Settings" }

export default function SettingsPage() {
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader title="Settings" description="Workspace Entry — Settings." />
      {/* Future implementation (SL-PG-PROVIDER-007): <SettingsContent /> */}
    </Container>
  )
}
