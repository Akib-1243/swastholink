import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Settings" }

export default function SettingsPage() {
  return (
    <Container size="xl" padding="none" className="space-y-6">
      <PageHeader title="Settings" description="Manage settings." />
      {/* Future implementation (SL-PG-ADMIN-092): <SettingsContent /> */}
    </Container>
  )
}
