import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { routes } from "@/config/routes"
import { NotificationsInbox } from "@/features/notifications"
import { requireAuth } from "@/lib/auth/require-auth"
import { QueryProvider } from "@/providers/query-provider"

export const metadata: Metadata = { title: "Notifications" }

export default async function NotificationsPage() {
  await requireAuth(routes.notifications)
  return (
    <Container size="lg" padding="none" className="space-y-6">
      <PageHeader title="Notifications" />
      <QueryProvider>
        <NotificationsInbox />
      </QueryProvider>
    </Container>
  )
}
