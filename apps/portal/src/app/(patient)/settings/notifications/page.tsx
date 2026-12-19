import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { routes } from "@/config/routes"
import { NotificationPreferences } from "@/features/settings"
import { requireAuth } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Notification settings" }

export default async function SettingsNotificationsPage() {
  await requireAuth(routes.settings.notifications)
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader
        title="Notification settings"
        description="Choose where we tell you about visits, results and bills."
      />
      <NotificationPreferences />
    </Container>
  )
}
