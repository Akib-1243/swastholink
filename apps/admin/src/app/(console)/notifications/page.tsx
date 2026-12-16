import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"

export const metadata: Metadata = { title: "Notifications" }

export default function NotificationsPage() {
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader title="Notifications" description="Manage notifications." />
      {/* Future implementation (SL-PG-ADMIN-046): <NotificationsContent /> */}
    </Container>
  )
}
