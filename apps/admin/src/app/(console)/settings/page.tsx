import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { SettingsView } from "@/features/settings"

export const metadata: Metadata = { title: "Settings" }

export default function SettingsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Settings"
        description="Platform settings, feature master data and the probes that keep the service healthy."
      />
      <SettingsView />
    </Container>
  )
}
