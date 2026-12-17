import { Container } from "@swastholink/ui/components/container"
import { EmptyState } from "@swastholink/ui/components/empty-state"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { routes } from "@/config/routes"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Notification settings" }

export default async function SettingsNotificationsPage() {
  await requireAuth(routes.settings.notifications)

  return (
    <Container size="md" padding="none" className="space-y-6">
      <PageHeader
        title="Notification settings"
        description="Choose how often we remind you about visits and results."
      />
      <EmptyState
        icon="bell"
        title="Reminders are sent by email"
        description="We email you about appointments and results. Changing how reminders are sent is not available yet."
      />
    </Container>
  )
}
